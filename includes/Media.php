<?php
/** Media Library references, safe URL resolution and guarded attachment deletion. */
namespace CardFaro;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Media {
	private const ATTACHMENT_KEYS = array( 'photo_id', 'logo_id', 'attachment_id', 'image_id', 'media_id' );

	/** Resolve a local attachment first and fall back to a stored URL-only value. */
	public static function url( $attachment_id, string $fallback = '' ): string {
		$attachment_id = (int) $attachment_id;
		if ( $attachment_id > 0 && wp_attachment_is_image( $attachment_id ) ) {
			$url = wp_get_attachment_image_url( $attachment_id, 'medium' );
			if ( ! $url ) {
				$url = wp_get_attachment_url( $attachment_id );
			}
			if ( $url ) {
				return (string) $url;
			}
		}
		return $fallback;
	}

	/**
	 * Remove only the requested local files after the card has been saved.
	 * External URLs never reach this method because they have no attachment ID.
	 *
	 * @return string[] Human-readable warnings; an empty array means success or nothing to do.
	 */
	public static function delete_requested( array $requested, array $old, array $new ): array {
		$warnings = array();
		foreach ( array( 'photo' => 'photo_id', 'logo' => 'logo_id' ) as $request_key => $record_key ) {
			if ( ! isset( $requested[ $request_key ] ) || ! is_scalar( $requested[ $request_key ] ) ) {
				continue;
			}
			$attachment_id = (int) $requested[ $request_key ];
			$old_id        = (int) ( $old[ $record_key ] ?? 0 );
			$new_id        = (int) ( $new[ $record_key ] ?? 0 );
			// The request may only delete the file that really was assigned to this field before saving.
			if ( $attachment_id < 1 || $attachment_id !== $old_id || $new_id === $old_id ) {
				continue;
			}
			$result = self::delete_attachment( $attachment_id );
			if ( is_wp_error( $result ) ) {
				$warnings[] = $result->get_error_message();
			}
		}
		return $warnings;
	}

	/** Delete one local image only when WordPress allows it and CardFaro no longer references it. */
	public static function delete_attachment( int $attachment_id ) {
		if ( $attachment_id < 1 || ! wp_attachment_is_image( $attachment_id ) ) {
			return new \WP_Error( 'cardfaro_media_invalid', Language::text( 'error.media' ) );
		}
		if ( ! current_user_can( 'delete_post', $attachment_id ) ) {
			return new \WP_Error( 'cardfaro_media_permission', Language::text( 'media.delete_permission' ) );
		}
		if ( self::referenced( $attachment_id ) ) {
			return new \WP_Error( 'cardfaro_media_in_use', Language::text( 'media.in_use' ) );
		}
		$deleted = wp_delete_attachment( $attachment_id, true );
		if ( ! $deleted ) {
			return new \WP_Error( 'cardfaro_media_delete', Language::text( 'media.delete_failed' ) );
		}
		return true;
	}

	/**
	 * Check all CardFaro media references (Free, Pro and the legacy private project).
	 * This intentionally does not claim to detect posts, themes or third-party plugins.
	 */
	public static function referenced( int $attachment_id ): bool {
		if ( $attachment_id < 1 ) {
			return false;
		}
		$urls = array_filter(
			array(
				wp_get_attachment_url( $attachment_id ),
				wp_get_attachment_image_url( $attachment_id, 'medium' ),
				wp_get_attachment_image_url( $attachment_id, 'large' ),
				wp_get_attachment_image_url( $attachment_id, 'full' ),
			)
		);
		$urls = array_values( array_unique( array_map( 'strval', $urls ) ) );
		$sources = array(
			get_option( 'cardfaro_contact_v1', null ),
			get_option( 'cardfaro_pro_project_v1', null ),
			get_option( 'digitale_kontaktkarten_project_v1', null ),
		);
		foreach ( $sources as $source ) {
			if ( is_array( $source ) && self::scan( $source, $attachment_id, $urls ) ) {
				return true;
			}
		}
		return false;
	}

	private static function scan( $value, int $attachment_id, array $urls, int $depth = 0 ): bool {
		if ( $depth > 10 || ! is_array( $value ) ) {
			return false;
		}
		foreach ( $value as $key => $item ) {
			if ( is_string( $key ) && in_array( $key, self::ATTACHMENT_KEYS, true ) && is_scalar( $item ) && (int) $item === $attachment_id ) {
				return true;
			}
			if ( is_string( $item ) && self::matches_url( $item, $urls ) ) {
				return true;
			}
			if ( is_array( $item ) && self::scan( $item, $attachment_id, $urls, $depth + 1 ) ) {
				return true;
			}
		}
		return false;
	}

	private static function matches_url( string $candidate, array $urls ): bool {
		if ( '' === $candidate || ! preg_match( '~^https?://~i', $candidate ) ) {
			return false;
		}
		$candidate_path = self::path( $candidate );
		$candidate_base = self::base_path( $candidate_path );
		foreach ( $urls as $url ) {
			$path = self::path( $url );
			if ( '' !== $path && $path === $candidate_path ) {
				return true;
			}
			if ( '' !== $candidate_base && $candidate_base === self::base_path( $path ) ) {
				return true;
			}
		}
		return false;
	}

	private static function path( string $url ): string {
		$parts = wp_parse_url( $url );
		if ( ! is_array( $parts ) ) {
			return '';
		}
		$host = strtolower( (string) ( $parts['host'] ?? '' ) );
		$path = rawurldecode( (string) ( $parts['path'] ?? '' ) );
		return '' === $path ? '' : $host . $path;
	}

	private static function base_path( string $path ): string {
		return (string) preg_replace( '/(?:-\d+x\d+|-scaled|-rotated|-\d+)(?=\.[a-z0-9]+$)/i', '', $path );
	}
}
