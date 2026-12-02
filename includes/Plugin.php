<?php
/** WordPress integration for a standalone single-card editor. */
namespace CardFaro;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Plugin {
	public const OPTION = 'cardfaro_contact_v1';
	public const VERSION = '2.0.1';
	private static string $file;
	private static bool $storage_corrupt = false;

	public static function boot( string $file ): void {
		self::$file = $file;
		add_action( 'admin_notices', array( self::class, 'storage_notice' ) );
		add_action( 'init', array( self::class, 'routes' ) );
		add_filter( 'query_vars', array( self::class, 'queryVars' ) );
		add_action( 'template_redirect', array( self::class, 'dispatch' ), 0 );
		add_action( 'admin_menu', array( self::class, 'menu' ) );
		add_action( 'admin_enqueue_scripts', array( self::class, 'adminAssets' ) );
		add_action( 'admin_post_cardfaro_save', array( self::class, 'save' ) );
		add_action( 'admin_post_cardfaro_editor_language', array( self::class, 'save_language' ) );
	}

	public static function activate(): void {
		if ( class_exists( '\Digitale_Kontaktkarten' ) ) {
			wp_die( esc_html__( 'The earlier Kontaktkarten plugin is active. Use a separate test installation until its migration to CardFaro has been completed.', 'cardfaro' ) );
		}
		self::record();
		self::routes();
		flush_rewrite_rules( false );
	}

	public static function deactivate(): void {
		global $wp_rewrite;
		foreach ( $wp_rewrite->extra_rules_top as $rule => $query ) {
			if ( str_contains( $query, 'cardfaro_slug=' ) ) {
				unset( $wp_rewrite->extra_rules_top[ $rule ] );
			}
		}
		flush_rewrite_rules( false );
	}

	private static function stored_record(): array {
		$record = get_option( self::OPTION, null );
		if ( null === $record ) {
			add_option( self::OPTION, Record::defaults(), '', false );
			$record = get_option( self::OPTION );
		}
		if ( ! is_array( $record ) || ! isset( $record['id'], $record['revision'], $record['slug'] ) ) {
			throw new \RuntimeException( 'Invalid CardFaro contact storage.' );
		}
		return $record;
	}

	public static function record(): array {
		try {
			$record = array_replace( Record::defaults(), self::stored_record() );
			$scalar_fields = array_merge( Record::TEXT_FIELDS, Record::URL_FIELDS, array( 'first', 'last', 'organization', 'email' ) );
			foreach ( array_unique( $scalar_fields ) as $field ) {
				if ( isset( $record[ $field ] ) && ! is_string( $record[ $field ] ) ) {
					throw new \RuntimeException( 'Invalid CardFaro contact storage.' );
				}
			}
			if ( ! is_array( $record['links'] ?? null ) || ! is_array( $record['access'] ?? null ) || ! is_numeric( $record['revision'] ?? null ) || ! is_string( $record['slug'] ?? null ) ) {
				throw new \RuntimeException( 'Invalid CardFaro contact storage.' );
			}
			return $record;
		} catch ( \RuntimeException $e ) {
			// Corrupt or incomplete data must never produce a fatal/500. Keep the
			// stored option untouched and show a stable, unpublished fallback.
			self::$storage_corrupt = true;
			error_log( 'CardFaro Free: invalid cardfaro_contact_v1 storage; safe defaults used, stored data left unchanged.' );
			return self::fallback_record();
		}
	}

	/** Stable placeholder so repeated requests do not invent new IDs or slugs. */
	private static function fallback_record(): array {
		$record               = Record::defaults();
		$record['id']         = 'corrupt-storage';
		$record['slug']       = 'card-corrupt';
		$record['published']  = false;
		$record['visibility'] = 'noindex';
		return $record;
	}

	public static function storage_corrupt(): bool {
		return self::$storage_corrupt;
	}

	public static function storage_notice(): void {
		if ( ! self::$storage_corrupt ) {
			self::record();
		}
		if ( ! self::$storage_corrupt || ! current_user_can( 'manage_options' ) ) {
			return;
		}
		echo '<div class="notice notice-error"><p><strong>CardFaro:</strong> ' .
			esc_html__( 'Die gespeicherten CardFaro-Daten sind unvollständig oder beschädigt. Es werden sichere Standardwerte angezeigt; die gespeicherten Daten wurden nicht überschrieben. Bitte prüfen Sie ein Backup, bevor Sie speichern.', 'cardfaro' ) .
			'</p></div>';
	}

	public static function routes(): void {
		add_rewrite_rule( '^card/([a-z0-9-]+)/kontakt\.vcf$', 'index.php?cardfaro_slug=$matches[1]&cardfaro_vcf=1', 'top' );
		add_rewrite_rule( '^card/([a-z0-9-]+)/?$', 'index.php?cardfaro_slug=$matches[1]', 'top' );
	}

	public static function queryVars( array $vars ): array {
		$vars[] = 'cardfaro_slug';
		$vars[] = 'cardfaro_vcf';
		return $vars;
	}

	public static function base_url(): string {
		return untrailingslashit( home_url( '/card' ) );
	}

	public static function public_url( array $record, bool $vcard = false ): string {
		if ( ! get_option( 'permalink_structure' ) ) {
			$args = array( 'cardfaro_slug' => $record['slug'] );
			if ( $vcard ) {
				$args['cardfaro_vcf'] = '1';
			}
			return add_query_arg( $args, home_url( '/' ) );
		}
		return self::base_url() . '/' . $record['slug'] . '/' . ( $vcard ? 'kontakt.vcf' : '' );
	}

	public static function display_name( array $record ): string {
		return Record::name( $record );
	}

	public static function language(): string {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Public read-only language preference.
		$query = isset( $_GET['lang'] ) && is_string( $_GET['lang'] ) ? sanitize_text_field( wp_unslash( $_GET['lang'] ) ) : '';
		$header = isset( $_SERVER['HTTP_ACCEPT_LANGUAGE'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_ACCEPT_LANGUAGE'] ) ) : '';
		return Record::language( $query, $header );
	}

	public static function localized( array $record, string $lang ): array {
		foreach ( array( 'role', 'note', 'slogan1', 'slogan2' ) as $key ) {
			$record[ $key ] = 'en' === $lang ? ( $record[ $key . '_en' ] ?? '' ) : ( $record[ $key ] ?? '' );
		}
		foreach ( array( 'website', 'privacy', 'legal' ) as $key ) {
			if ( 'en' === $lang && '' !== ( $record[ $key . '_en' ] ?? '' ) ) {
				$record[ $key ] = $record[ $key . '_en' ];
			}
		}
		$links = array();
		foreach ( $record['links'] ?? array() as $link ) {
			$label = 'en' === $lang ? ( $link['label_en'] ?? '' ) : ( $link['label'] ?? '' );
			if ( '' === $label ) {
				continue;
			}
			$links[] = array( 'label' => $label, 'url' => ( 'en' === $lang && '' !== ( $link['url_en'] ?? '' ) ) ? $link['url_en'] : $link['url'] );
		}
		$record['links'] = $links;
		return $record;
	}

	public static function menu(): void {
		add_menu_page( 'CardFaro', 'CardFaro', 'manage_options', 'cardfaro', array( self::class, 'editor' ), plugins_url( 'assets/cardfaro-mark.svg', self::$file ), 58 );
	}

	public static function adminAssets( string $hook ): void {
		if ( 'toplevel_page_cardfaro' !== $hook ) {
			return;
		}
		wp_enqueue_media();
		wp_enqueue_style( 'cardfaro-card', plugins_url( 'assets/card.css', self::$file ), array(), self::VERSION );
		wp_enqueue_style( 'cardfaro-editor', plugins_url( 'assets/editor.css', self::$file ), array(), self::VERSION );
		wp_enqueue_script( 'cardfaro-core', plugins_url( 'assets/core.js', self::$file ), array(), self::VERSION, true );
		wp_enqueue_script( 'cardfaro-qr', plugins_url( 'assets/qrcodegen.js', self::$file ), array(), self::VERSION, true );
		wp_enqueue_script( 'cardfaro-editor', plugins_url( 'assets/editor.js', self::$file ), array( 'cardfaro-core', 'cardfaro-qr' ), self::VERSION, true );
		$record = self::record();
		wp_localize_script( 'cardfaro-editor', 'CardFaroEditor', array( 'language' => Language::editor(), 'texts' => Language::all(), 'record' => Access::editor_record( $record ), 'base' => self::base_url(), 'photo' => Media::url( $record['photo_id'] ?? 0, (string) ( $record['photo_url'] ?? '' ) ), 'logo' => Media::url( $record['logo_id'] ?? 0, (string) ( $record['logo_url'] ?? '' ) ), 'photoUrl' => (string) ( $record['photo_url'] ?? '' ), 'logoUrl' => (string) ( $record['logo_url'] ?? '' ) ) );
	}

	public static function editor(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You are not allowed to edit this contact.', 'cardfaro' ), '', array( 'response' => 403 ) );
		}
		$record = self::record();
		$lang = Language::editor();
		$t = static fn( string $key ): string => Language::text( $key, $lang );
		include __DIR__ . '/../views/editor.php';
	}

	public static function save_language(): void {
		if ( 'POST' !== sanitize_text_field( wp_unslash( $_SERVER['REQUEST_METHOD'] ?? '' ) ) || ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html( Language::text( 'error.permission' ) ), '', array( 'response' => 403 ) );
		}
		check_admin_referer( 'cardfaro_editor_language' );
		$language = Language::normalize( isset( $_POST['language'] ) && is_string( $_POST['language'] ) ? sanitize_text_field( wp_unslash( $_POST['language'] ) ) : '' );
		if ( '' === $language ) {
			wp_die( esc_html( Language::text( 'error.text' ) ), '', array( 'response' => 400 ) );
		}
		update_user_meta( get_current_user_id(), Language::USER_META, $language );
		wp_safe_redirect( admin_url( 'admin.php?page=cardfaro' ), 303 );
		exit;
	}

	public static function save(): void {
		if ( 'POST' !== sanitize_text_field( wp_unslash( $_SERVER['REQUEST_METHOD'] ?? '' ) ) || ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html( Language::text( 'error.permission' ) ), '', array( 'response' => 403 ) );
		}
		check_admin_referer( 'cardfaro_save' );
		// Fields are checked for scalar types and sanitized in Record::clean after unslashing.
		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Dedicated field validator below.
		$input = wp_unslash( $_POST );
		try {
			$stored = self::stored_record();
		} catch ( \RuntimeException $error ) {
			// Never overwrite corrupt storage implicitly; ask for a backup first.
			wp_die( esc_html__( 'Die gespeicherten CardFaro-Daten sind unvollständig oder beschädigt. Es wurde nichts überschrieben. Bitte prüfen Sie ein Backup, bevor Sie erneut speichern.', 'cardfaro' ), '', array( 'response' => 409, 'back_link' => true ) );
		}
		$old = array_replace( Record::defaults(), $stored );
		if ( ! isset( $input['revision'] ) || ! is_string( $input['revision'] ) || $input['revision'] !== (string) $old['revision'] ) {
			wp_die( esc_html( Language::text( 'error.conflict' ) ), '', array( 'response' => 409, 'back_link' => true ) );
		}
		try {
			$new = Record::clean( $input, $old );
		} catch ( \InvalidArgumentException $error ) {
			wp_die( esc_html( $error->getMessage() ), '', array( 'response' => 400, 'back_link' => true ) );
		}
		global $wpdb;
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery -- Atomic compare-and-swap prevents lost updates.
		$affected = $wpdb->query( $wpdb->prepare( "UPDATE {$wpdb->options} SET option_value = %s WHERE option_name = %s AND BINARY option_value = %s", maybe_serialize( $new ), self::OPTION, maybe_serialize( $stored ) ) );
		if ( false === $affected ) {
			wp_die( esc_html( Language::text( 'error.save' ) ), '', array( 'response' => 503, 'back_link' => true ) );
		}
		if ( 1 !== $affected ) {
			wp_die( esc_html( Language::text( 'error.conflict' ) ), '', array( 'response' => 409, 'back_link' => true ) );
		}
		wp_cache_delete( self::OPTION, 'options' );
		wp_cache_delete( 'alloptions', 'options' );
		wp_cache_delete( 'notoptions', 'options' );
		$requested_deletes = isset( $input['delete_media'] ) && is_array( $input['delete_media'] ) ? $input['delete_media'] : array();
		$media_warnings    = Media::delete_requested( $requested_deletes, $old, $new );
		$redirect          = add_query_arg( 'saved', '1', admin_url( 'admin.php?page=cardfaro' ) );
		if ( $media_warnings ) {
			$redirect = add_query_arg( 'media_warning', implode( ' ', $media_warnings ), $redirect );
		}
		wp_safe_redirect( $redirect, 303 );
		exit;
	}

	public static function dispatch(): void {
		$slug = get_query_var( 'cardfaro_slug' );
		if ( ! $slug ) {
			return;
		}
		$record = self::record();
		$lang = self::language();
		$visibility = Access::visibility( $record['visibility'] ?? 'noindex' );
		nocache_headers();
		header( 'Content-Language: ' . $lang );
		header( 'Vary: Accept-Language' );
		header( 'X-Content-Type-Options: nosniff' );
		header( 'Referrer-Policy: same-origin' );
		if ( $slug !== $record['slug'] || ! $record['published'] ) {
			status_header( 404 );
			wp_die( esc_html__( 'This contact is not available.', 'cardfaro' ), '', array( 'response' => 404 ) );
		}
		$clean_url = self::public_url( $record, (bool) get_query_var( 'cardfaro_vcf' ) );
		if ( 'protected' === $visibility ) {
			Access::protected_headers();
			$access_error = Access::authorize_request( $record, $clean_url );
			if ( ! Access::has_grant( $record ) || 'limited' === $access_error ) {
				// Keep the cooldown 429 that Access::authorize_request set.
				if ( 'limited' !== $access_error ) {
					status_header( 200 );
				}
				include __DIR__ . '/../views/access.php';
				exit;
			}
		} elseif ( 'noindex' === $visibility ) {
			header( 'X-Robots-Tag: noindex, nofollow' );
		}
		$p = self::localized( $record, $lang );
		if ( get_query_var( 'cardfaro_vcf' ) ) {
			header( 'Content-Type: text/vcard; charset=UTF-8' );
			header( 'Content-Disposition: attachment; filename="' . $record['slug'] . '-contact.vcf"' );
			// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped vCard stream, not HTML.
			echo Record::vcard( $p );
			exit;
		}
		// Media is shown after authorization, but WordPress attachment URLs remain public independently of CardFaro access control.
		$p['photo'] = Media::url( $p['photo_id'] ?? 0, (string) ( $p['photo_url'] ?? '' ) );
		$s = array( 'brand' => $p['brand'], 'logo' => Media::url( $p['logo_id'] ?? 0, (string) ( $p['logo_url'] ?? '' ) ), 'accent' => $p['accent'], 'ink' => $p['ink'], 'privacy' => $p['privacy'], 'legal' => $p['legal'] );
		wp_enqueue_style( 'cardfaro-card', plugins_url( 'assets/card.css', self::$file ), array(), self::VERSION );
		wp_enqueue_style( 'cardfaro-public', plugins_url( 'assets/public.css', self::$file ), array( 'cardfaro-card' ), self::VERSION );
		wp_enqueue_script( 'cardfaro-qr', plugins_url( 'assets/qrcodegen.js', self::$file ), array(), self::VERSION, true );
		wp_enqueue_script( 'cardfaro-public', plugins_url( 'assets/public.js', self::$file ), array( 'cardfaro-qr' ), self::VERSION, true );
		status_header( 200 );
		include __DIR__ . '/../views/public.php';
		exit;
	}
}
