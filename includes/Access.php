<?php
/** Protected-card access decisions shared by every public Free output path. */
namespace CardFaro;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Access {
	public const COOKIE_DAYS = 30;
	private const COOLDOWN_SECONDS = 15;
	public const QUERY_KEY   = 'cf_access';

	public static function defaults(): array {
		return array(
			'url_key_hash'    => '',
			'manual_code_hash'=> '',
			'manual_code_digest' => '',
			'grant_version'   => 1,
			'rotated_at'      => '',
		);
	}

	public static function visibility( $value ): string {
		return in_array( $value, array( 'public', 'noindex', 'protected' ), true ) ? $value : 'noindex';
	}

	private static function code_digest( string $code ): string {
		return hash_hmac( 'sha256', $code, wp_salt( 'auth' ) );
	}

	public static function clean( array $input, array $old ): array {
		$old_visibility = self::visibility( $old['visibility'] ?? 'noindex' );
		$visibility     = self::visibility( $input['visibility'] ?? $old_visibility );
		$access         = array_replace( self::defaults(), is_array( $old['access'] ?? null ) ? $old['access'] : array() );
		$rotate         = ( $input['access_rotate'] ?? '' ) === '1' || true === ( $input['access_rotate'] ?? false );
		$needs_secrets  = 'protected' === $visibility && ( 'protected' !== $old_visibility || '' === $access['url_key_hash'] || '' === $access['manual_code_hash'] );

		if ( 'protected' === $visibility && ( $rotate || $needs_secrets ) ) {
			$key  = is_string( $input['access_key'] ?? null ) ? trim( $input['access_key'] ) : '';
			$code = self::normalize_code( $input['access_code'] ?? '' );
			if ( ! preg_match( '/^[A-Za-z0-9_-]{40,128}$/D', $key ) || strlen( $code ) < 10 || strlen( $code ) > 32 ) {
				throw new \InvalidArgumentException( Language::text( 'error.access_secret' ) );
			}
			$access['url_key_hash']     = hash( 'sha256', $key );
			$access['manual_code_hash'] = password_hash( $code, PASSWORD_DEFAULT );
			$access['manual_code_digest'] = self::code_digest( $code );
			$access['grant_version']    = max( 1, (int) $access['grant_version'] + 1 );
			$access['rotated_at']       = gmdate( 'c' );
		} elseif ( 'protected' === $old_visibility && 'protected' !== $visibility ) {
			// A later return to protected mode must not revive browser grants silently.
			$access['grant_version'] = max( 1, (int) $access['grant_version'] + 1 );
		}

		return array( 'visibility' => $visibility, 'access' => $access );
	}

	public static function editor_record( array $record ): array {
		$access = array_replace( self::defaults(), is_array( $record['access'] ?? null ) ? $record['access'] : array() );
		$record['visibility'] = self::visibility( $record['visibility'] ?? 'noindex' );
		$record['access'] = array(
			'configured' => '' !== $access['url_key_hash'] && ( '' !== $access['manual_code_hash'] || '' !== $access['manual_code_digest'] ),
			'version'    => (int) $access['grant_version'],
		);
		return $record;
	}

	public static function normalize_code( $value ): string {
		$value = is_string( $value ) ? strtoupper( $value ) : '';
		return preg_replace( '/[^A-Z0-9]/', '', $value ) ?: '';
	}

	private static function cookie_name( array $card ): string {
		return 'cardfaro_access_' . substr( hash( 'sha256', (string) $card['id'] ), 0, 16 );
	}

	private static function encode( string $value ): string {
		return rtrim( strtr( base64_encode( $value ), '+/', '-_' ), '=' );
	}

	private static function decode( string $value ): string {
		$decoded = base64_decode( strtr( $value, '-_', '+/' ), true );
		return false === $decoded ? '' : $decoded;
	}

	private static function signature( string $payload ): string {
		return hash_hmac( 'sha256', $payload, wp_salt( 'auth' ) );
	}

	public static function has_grant( array $card, ?int $now = null ): bool {
		$name = self::cookie_name( $card );
		if ( ! isset( $_COOKIE[ $name ] ) || ! is_string( $_COOKIE[ $name ] ) ) {
			return false;
		}
		$parts = explode( '.', wp_unslash( $_COOKIE[ $name ] ), 2 );
		if ( 2 !== count( $parts ) || ! hash_equals( self::signature( $parts[0] ), $parts[1] ) ) {
			return false;
		}
		$data = json_decode( self::decode( $parts[0] ), true );
		$now  = $now ?? time();
		return is_array( $data )
			&& hash_equals( (string) $card['id'], (string) ( $data['card'] ?? '' ) )
			&& (int) ( $data['version'] ?? 0 ) === (int) ( $card['access']['grant_version'] ?? 1 )
			&& (int) ( $data['expires'] ?? 0 ) >= $now;
	}

	private static function grant( array $card ): void {
		$expires = time() + self::COOKIE_DAYS * DAY_IN_SECONDS;
		$payload = self::encode( wp_json_encode( array(
			'card'    => (string) $card['id'],
			'version' => (int) ( $card['access']['grant_version'] ?? 1 ),
			'expires' => $expires,
		) ) );
		$value = $payload . '.' . self::signature( $payload );
		setcookie( self::cookie_name( $card ), $value, array(
			'expires'  => $expires,
			'path'     => '/',
			'secure'   => is_ssl(),
			'httponly' => true,
			'samesite' => 'Lax',
		) );
		$_COOKIE[ self::cookie_name( $card ) ] = $value;
	}

	private static function rate_key( array $card ): string {
		$remote = isset( $_SERVER['REMOTE_ADDR'] ) && is_string( $_SERVER['REMOTE_ADDR'] ) ? $_SERVER['REMOTE_ADDR'] : 'unknown';
		$ip     = hash_hmac( 'sha256', $remote, wp_salt( 'nonce' ) );
		$id     = hash( 'sha256', (string) $card['id'] );
		return 'cardfaro_rate_' . substr( hash( 'sha256', $id . $ip ), 0, 40 );
	}

	private static function limited( array $card ): bool {
		return (bool) get_transient( self::rate_key( $card ) );
	}

	private static function failed( array $card ): void {
		set_transient( self::rate_key( $card ), 1, self::COOLDOWN_SECONDS );
	}

	private static function clear_rate( array $card ): void {
		delete_transient( self::rate_key( $card ) );
	}

	private static function manual_matches( array $card, string $code ): bool {
		$hash   = (string) ( $card['access']['manual_code_hash'] ?? '' );
		$digest = (string) ( $card['access']['manual_code_digest'] ?? '' );
		return ( '' !== $hash && password_verify( $code, $hash ) ) || ( '' !== $digest && hash_equals( $digest, self::code_digest( $code ) ) );
	}

	private static function redirect_url( string $clean_url ): string {
		$lang = isset( $_GET['lang'] ) && is_string( $_GET['lang'] ) ? sanitize_key( wp_unslash( $_GET['lang'] ) ) : '';
		return in_array( $lang, array( 'de', 'en' ), true ) ? add_query_arg( 'lang', $lang, $clean_url ) : $clean_url;
	}

	public static function authorize_request( array $card, string $clean_url ): string {
		// The high-entropy URL key is the credential and is accepted only in a POST body.
		$key = isset( $_POST['cardfaro_url_key'] ) && is_string( $_POST['cardfaro_url_key'] ) ? trim( wp_unslash( $_POST['cardfaro_url_key'] ) ) : '';
		if ( '' !== $key ) {
			if ( preg_match( '/^[A-Za-z0-9_-]{40,128}$/D', $key ) && hash_equals( (string) ( $card['access']['url_key_hash'] ?? '' ), hash( 'sha256', $key ) ) ) {
				self::clear_rate( $card );
				self::grant( $card );
				wp_safe_redirect( self::redirect_url( $clean_url ), 303 );
				exit;
			}
			return 'invalid';
		}

		if ( 'POST' === strtoupper( (string) ( $_SERVER['REQUEST_METHOD'] ?? '' ) ) && isset( $_POST['cardfaro_unlock'] ) ) {
			$nonce = isset( $_POST['_wpnonce'] ) && is_string( $_POST['_wpnonce'] ) ? sanitize_text_field( wp_unslash( $_POST['_wpnonce'] ) ) : '';
			if ( ! wp_verify_nonce( $nonce, 'cardfaro_unlock_' . $card['id'] ) ) {
				return 'invalid';
			}
			if ( self::limited( $card ) ) {
				header( 'Retry-After: ' . self::COOLDOWN_SECONDS );
				status_header( 429 );
				return 'limited';
			}
			$code = self::normalize_code( isset( $_POST['cardfaro_code'] ) ? wp_unslash( $_POST['cardfaro_code'] ) : '' );
			if ( '' !== $code && self::manual_matches( $card, $code ) ) {
				self::clear_rate( $card );
				self::grant( $card );
				wp_safe_redirect( self::redirect_url( $clean_url ), 303 );
				exit;
			}
			self::failed( $card );
			return 'invalid';
		}
		return '';
	}

	public static function protected_headers(): void {
		if ( ! defined( 'DONOTCACHEPAGE' ) ) {
			define( 'DONOTCACHEPAGE', true );
		}
		nocache_headers();
		header( 'Cache-Control: private, no-store, no-cache, must-revalidate, max-age=0' );
		header( 'Pragma: no-cache' );
		header( 'Vary: Cookie, Accept-Language' );
		header( 'X-Robots-Tag: noindex, nofollow' );
		header( 'Referrer-Policy: no-referrer' );
		header( 'X-Content-Type-Options: nosniff' );
	}
}
