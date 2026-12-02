<?php
/** Single contact record and vCard serialization. */
namespace CardFaro;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Record {
	public const TEXT_FIELDS = array( 'first', 'last', 'organization', 'role', 'role_en', 'mobile', 'phone', 'street', 'postal', 'city', 'region', 'country', 'note', 'note_en', 'brand', 'slogan1', 'slogan2', 'slogan1_en', 'slogan2_en' );
	public const URL_FIELDS = array( 'website', 'website_en', 'privacy', 'privacy_en', 'legal', 'legal_en', 'photo_url', 'logo_url' );

	public static function defaults(): array {
		$id     = wp_generate_uuid4();
		$record = array_fill_keys( array_merge( self::TEXT_FIELDS, self::URL_FIELDS ), '' );
		// New installations use an anonymous ID-based URL rather than a person's name.
		return array_merge( $record, array( 'id' => $id, 'slug' => 'card-' . substr( str_replace( '-', '', $id ), 0, 10 ), 'slug_locked' => false, 'published' => false, 'visibility' => 'noindex', 'access' => Access::defaults(), 'email' => '', 'photo_id' => 0, 'photo_url' => '', 'logo_id' => 0, 'logo_url' => '', 'accent' => '#c3f3d7', 'ink' => '#142a35', 'links' => array(), 'revision' => 0, 'updated' => gmdate( 'c' ) ) );
	}

	public static function clean( array $input, array $old ): array {
		$new = $old;
		foreach ( self::TEXT_FIELDS as $key ) {
			$value = $input[ $key ] ?? '';
			if ( ! is_string( $value ) || strlen( $value ) > 4000 ) {
				throw new \InvalidArgumentException( Language::text( 'error.text' ) );
			}
			$new[ $key ] = sanitize_textarea_field( $value );
		}
		// An explicit removal flag wins over a partial or older payload: the client
		// cleared the media reference, so the ID and the fallback URL both clear.
		// It only clears this card's reference and never deletes a Media Library file.
		foreach ( array( 'photo_id' => array( 'photo_remove', 'photo_url' ), 'logo_id' => array( 'logo_remove', 'logo_url' ) ) as $id_key => $remove ) {
			if ( isset( $input[ $remove[0] ] ) && is_string( $input[ $remove[0] ] ) && '1' === $input[ $remove[0] ] ) {
				$input[ $id_key ]    = '0';
				$input[ $remove[1] ] = '';
			}
		}
		foreach ( self::URL_FIELDS as $key ) {
			// Older forms and integrations may not submit the optional media URL. Keep it in that case.
			if ( in_array( $key, array( 'photo_url', 'logo_url' ), true ) && ! array_key_exists( $key, $input ) ) {
				$input[ $key ] = $old[ $key ] ?? '';
			}
			$value = $input[ $key ] ?? '';
			if ( ! is_string( $value ) || strlen( $value ) > 2000 || ( '' !== $value && ( ! preg_match( '#^https?://#i', $value ) || ! wp_http_validate_url( $value ) ) ) ) {
				throw new \InvalidArgumentException( Language::text( 'error.url' ) );
			}
			$new[ $key ] = esc_url_raw( $value, array( 'http', 'https' ) );
		}
		$email = $input['email'] ?? '';
		if ( ! is_string( $email ) || strlen( $email ) > 254 || ( '' !== $email && ! is_email( $email ) ) ) {
			throw new \InvalidArgumentException( Language::text( 'error.email' ) );
		}
		$new['email'] = sanitize_email( $email );
		foreach ( array( 'accent', 'ink' ) as $key ) {
			$value = $input[ $key ] ?? '';
			if ( ! is_string( $value ) || ! preg_match( '/^#[0-9a-fA-F]{6}$/D', $value ) ) {
				throw new \InvalidArgumentException( Language::text( 'error.color' ) );
			}
			$new[ $key ] = strtolower( $value );
		}
		foreach ( array( 'photo_id', 'logo_id' ) as $key ) {
			$value = array_key_exists( $key, $input ) ? $input[ $key ] : (string) ( $old[ $key ] ?? 0 );
			if ( ! is_string( $value ) || ! ctype_digit( $value ) ) {
				throw new \InvalidArgumentException( Language::text( 'error.media' ) );
			}
			$new[ $key ] = (int) $value;
			if ( $new[ $key ] && ( ! wp_attachment_is_image( $new[ $key ] ) || ! current_user_can( 'edit_post', $new[ $key ] ) ) ) {
				throw new \InvalidArgumentException( Language::text( 'error.media_permission' ) );
			}
		}
		if ( ! $old['slug_locked'] ) {
			$slug = $input['slug'] ?? '';
			if ( ! is_string( $slug ) || ! preg_match( '/^[a-z0-9]+(?:-[a-z0-9]+)*$/D', $slug ) || strlen( $slug ) > 80 ) {
				throw new \InvalidArgumentException( Language::text( 'error.slug' ) );
			}
			$new['slug'] = $slug;
		}
		$new['published'] = ( $input['published'] ?? '' ) === '1';
		if ( $new['published'] && '' === trim( $new['first'] . $new['last'] . $new['organization'] ) ) {
			throw new \InvalidArgumentException( Language::text( 'error.publish_name' ) );
		}
		$raw_links = $input['links'] ?? array();
		if ( ! is_array( $raw_links ) || count( $raw_links ) > 20 ) {
			throw new \InvalidArgumentException( Language::text( 'error.links_limit' ) );
		}
		$new['links'] = array();
		foreach ( $raw_links as $link ) {
			if ( ! is_array( $link ) ) {
				throw new \InvalidArgumentException( Language::text( 'error.link' ) );
			}
			$label = sanitize_text_field( is_string( $link['label'] ?? null ) ? $link['label'] : '' );
			$label_en = sanitize_text_field( is_string( $link['label_en'] ?? null ) ? $link['label_en'] : '' );
			$url = is_string( $link['url'] ?? null ) ? $link['url'] : '';
			$url_en = is_string( $link['url_en'] ?? null ) ? $link['url_en'] : '';
			if ( '' === trim( $label . $label_en . $url . $url_en ) ) {
				continue;
			}
			if ( strlen( $label ) > 80 || strlen( $label_en ) > 80 || '' === $url || ( '' === $label && '' === $label_en ) || ! preg_match( '#^https?://#i', $url ) || ! wp_http_validate_url( $url ) || ( '' !== $url_en && ( ! preg_match( '#^https?://#i', $url_en ) || ! wp_http_validate_url( $url_en ) ) ) ) {
				throw new \InvalidArgumentException( Language::text( 'error.link' ) );
			}
			$new['links'][] = array( 'label' => $label, 'label_en' => $label_en, 'url' => esc_url_raw( $url, array( 'http', 'https' ) ), 'url_en' => esc_url_raw( $url_en, array( 'http', 'https' ) ) );
		}
		$protection        = Access::clean( $input, $old );
		$new['visibility'] = $protection['visibility'];
		$new['access']     = $protection['access'];
		$new['slug_locked'] = $old['slug_locked'] || $new['published'];
		$new['revision']   = $old['revision'] + 1;
		$new['updated']    = gmdate( 'c' );
		return $new;
	}

	public static function name( array $record ): string {
		$name = trim( $record['first'] . ' ' . $record['last'] );
		return '' !== $name ? $name : ( $record['organization'] ?: __( 'Contact', 'cardfaro' ) );
	}

	public static function language( string $query, string $header ): string {
		if ( in_array( $query, array( 'de', 'en' ), true ) ) {
			return $query;
		}
		$best = 'en';
		$score = -1;
		foreach ( explode( ',', strtolower( $header ) ) as $part ) {
			if ( preg_match( '/^\s*(de|en)(?:-[a-z0-9-]+)?\s*(?:;\s*q=(0(?:\.\d+)?|1(?:\.0+)?))?\s*$/', $part, $match ) ) {
				$q = isset( $match[2] ) ? (float) $match[2] : 1;
				if ( $q > 0 && $q > $score ) {
					$best = $match[1];
					$score = $q;
				}
			}
		}
		return $best;
	}

	private static function vescape( string $value ): string {
		return str_replace( array( '\\', "\r\n", "\r", "\n", ';', ',' ), array( '\\\\', '\\n', '\\n', '\\n', '\\;', '\\,' ), $value );
	}

	private static function fold( string $line ): string {
		$output = '';
		$part = '';
		$length = 0;
		foreach ( preg_split( '//u', $line, -1, PREG_SPLIT_NO_EMPTY ) as $char ) {
			$bytes = strlen( $char );
			if ( $length + $bytes > 75 ) {
				$output .= $part . "\r\n";
				$part = ' ';
				$length = 1;
			}
			$part .= $char;
			$length += $bytes;
		}
		return $output . $part;
	}

	public static function vcard( array $record ): string {
		$escape = array( self::class, 'vescape' );
		$lines = array( 'BEGIN:VCARD', 'VERSION:3.0', 'N:' . implode( ';', array_map( $escape, array( $record['last'], $record['first'], '', '', '' ) ) ), 'FN:' . self::vescape( self::name( $record ) ), 'UID:urn:uuid:' . $record['id'] );
		foreach ( array( 'organization' => 'ORG', 'role' => 'TITLE', 'email' => 'EMAIL;TYPE=INTERNET', 'mobile' => 'TEL;TYPE=CELL', 'phone' => 'TEL;TYPE=WORK,VOICE', 'website' => 'URL' ) as $key => $property ) {
			if ( '' !== $record[ $key ] ) {
				$lines[] = $property . ':' . self::vescape( $record[ $key ] );
			}
		}
		if ( implode( '', array_intersect_key( $record, array_flip( array( 'street', 'city', 'region', 'postal', 'country' ) ) ) ) !== '' ) {
			$lines[] = 'ADR;TYPE=WORK:' . implode( ';', array_map( $escape, array( '', '', $record['street'], $record['city'], $record['region'], $record['postal'], $record['country'] ) ) );
		}
		$notes = array();
		if ( '' !== $record['note'] ) {
			$notes[] = $record['note'];
		}
		foreach ( $record['links'] ?? array() as $link ) {
			$notes[] = $link['label'] . ': ' . $link['url'];
		}
		if ( $notes ) {
			$lines[] = 'NOTE:' . self::vescape( implode( "\n", $notes ) );
		}
		$lines[] = 'REV:' . gmdate( 'Ymd\THis\Z', strtotime( $record['updated'] ) );
		$lines[] = 'END:VCARD';
		return implode( "\r\n", array_map( array( self::class, 'fold' ), $lines ) ) . "\r\n";
	}
}
