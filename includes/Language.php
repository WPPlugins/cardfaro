<?php
/** Editor language selection and stable bilingual system texts. */
namespace CardFaro;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Language {
	public const USER_META = 'cardfaro_editor_language';
	public const SUPPORTED = array( 'de' => 'Deutsch', 'en' => 'English' );

	private const TEXT = array(
		'editor.title' => array( 'de' => 'Deine digitale Visitenkarte', 'en' => 'Your digital business card' ),
		'editor.intro' => array( 'de' => 'Pflege hier deine Kontaktseite. Teile ihre dauerhafte Adresse per NFC oder QR-Code.', 'en' => 'Update your contact page here. Share its permanent address using NFC or a QR code.' ),
		'editor.language' => array( 'de' => 'Editor-Sprache', 'en' => 'Editor language' ),
		'editor.apply_language' => array( 'de' => 'Sprache anwenden', 'en' => 'Apply language' ),
		'editor.language_help' => array( 'de' => 'Diese Auswahl ändert weder WordPress noch die Sprache deiner öffentlichen Karte.', 'en' => 'This choice changes neither WordPress nor the language of your public card.' ),
		'editor.open' => array( 'de' => 'Kontaktseite öffnen', 'en' => 'Open contact page' ),
		'editor.support' => array( 'de' => 'Anleitung / Support', 'en' => 'Guide / Support' ),
		'editor.public_url' => array( 'de' => 'Öffentliche Kartenadresse', 'en' => 'Public card URL' ),
		'editor.copy_url' => array( 'de' => 'URL kopieren', 'en' => 'Copy URL' ),
		'editor.public_url_help' => array( 'de' => 'Diese Adresse für NFC-Tags, QR-Codes und zum Teilen verwenden.', 'en' => 'Use this address for NFC tags, QR codes and sharing.' ),
		'editor.url_copied' => array( 'de' => 'URL kopiert.', 'en' => 'URL copied.' ),
		'editor.contact' => array( 'de' => 'Kontaktdaten', 'en' => 'Contact details' ),
		'editor.content_de' => array( 'de' => 'Inhalte auf Deutsch', 'en' => 'Content in German' ),
		'editor.content_en' => array( 'de' => 'Inhalte auf Englisch', 'en' => 'Content in English' ),
		'editor.appearance' => array( 'de' => 'Gestaltung', 'en' => 'Appearance' ),
		'editor.links' => array( 'de' => 'Veröffentlichung und Links', 'en' => 'Publication and links' ),
		'editor.extra_links' => array( 'de' => 'Zusatzlinks', 'en' => 'Additional links' ),
		'editor.add_link' => array( 'de' => 'Link hinzufügen', 'en' => 'Add link' ),
		'help.extra_links' => array( 'de' => 'Leere Linkzeilen werden beim Speichern entfernt. Mit „Link entfernen“ löschst du eine Zeile sofort.', 'en' => 'Empty link rows are removed when saving. Use “Remove link” to delete a row immediately.' ),
		'editor.preview' => array( 'de' => 'Live-Vorschau', 'en' => 'Live preview' ),
		'editor.preview_help' => array( 'de' => 'Die Vorschau zeigt ungespeicherte Änderungen. Ihre Sprache ist unabhängig von der Editor-Sprache.', 'en' => 'The preview shows unsaved changes. Its language is independent of the editor language.' ),
		'editor.export_vcard' => array( 'de' => 'vCard in Vorschau-Sprache herunterladen', 'en' => 'Download vCard in preview language' ),
		'editor.save' => array( 'de' => 'Kontakt speichern', 'en' => 'Save contact' ),
		'editor.saved' => array( 'de' => 'Kontakt gespeichert.', 'en' => 'Contact saved.' ),
		'editor.validation_summary' => array( 'de' => 'Nicht gespeichert. Bitte korrigiere die markierten Felder.', 'en' => 'Not saved. Please correct the marked fields.' ),
		'editor.vcard_saved' => array( 'de' => 'vCard heruntergeladen.', 'en' => 'vCard downloaded.' ),
		'editor.publish' => array( 'de' => 'Kontaktseite öffentlich anzeigen', 'en' => 'Make this contact page public' ),
		'editor.public_warning' => array( 'de' => 'Veröffentlichte Daten sind für alle Personen mit der Adresse erreichbar. Die Bitte an Suchmaschinen, die Seite nicht aufzunehmen, ist kein Zugriffsschutz.', 'en' => 'Published details are accessible to anyone who knows the address. Asking search engines not to index the page is not access protection.' ),
		'editor.visibility' => array( 'de' => 'Sichtbarkeit', 'en' => 'Visibility' ),
		'visibility.public' => array( 'de' => 'Öffentlich', 'en' => 'Public' ),
		'visibility.noindex' => array( 'de' => 'Nicht indexieren (Standard)', 'en' => 'Do not index (default)' ),
		'visibility.protected' => array( 'de' => 'Eingeschränkter Zugriff', 'en' => 'Restricted access' ),
		'access.title' => array( 'de' => 'Geschützter Zugriff', 'en' => 'Protected access' ),
		'access.code' => array( 'de' => 'Manueller Freigabecode', 'en' => 'Manual access code' ),
		'access.link' => array( 'de' => 'Geschützter NFC-/QR-Link', 'en' => 'Protected NFC/QR link' ),
		'access.generate' => array( 'de' => 'Zugang erzeugen', 'en' => 'Generate access' ),
		'access.rotate' => array( 'de' => 'Schlüssel und Code zurücksetzen', 'en' => 'Reset key and code' ),
		'access.copy' => array( 'de' => 'Link kopieren', 'en' => 'Copy link' ),
		'access.restored' => array( 'de' => 'Zugang aus dieser Browser-Sitzung geladen. Code und Link sicher aufbewahren.', 'en' => 'Access restored from this browser session. Store the code and link securely.' ),
		'access.qr' => array( 'de' => 'QR-Code herunterladen', 'en' => 'Download QR code' ),
		'access.configured' => array( 'de' => 'Der Zugang ist eingerichtet. Der Schlüssel wird nicht im Klartext gespeichert; für einen neuen Link muss er zurückgesetzt werden.', 'en' => 'Access is configured. The key is not stored in plain text; reset it to obtain a new link.' ),
		'access.rotation_warning' => array( 'de' => 'Beim Zurücksetzen verlieren bisherige Browser-Freischaltungen, NFC-Tags und gedruckte QR-Codes ihre Gültigkeit.', 'en' => 'Resetting invalidates existing browser grants, NFC tags and printed QR codes.' ),
		'access.media_warning' => array( 'de' => 'Porträt und Logo werden nach der Freischaltung auf der geschützten Karte angezeigt. Dateien in der WordPress-Mediathek bleiben jedoch unabhängig vom Kartenschutz über ihre direkte URL öffentlich erreichbar. Entferne sie aus der Mediathek, wenn sie nicht öffentlich auffindbar sein sollen.', 'en' => 'Portrait and logo are displayed after the protected card is unlocked. Files in the WordPress Media Library remain publicly accessible through their direct URL independently of card protection. Remove them from the Media Library if they must not be publicly discoverable.' ),
		'field.first' => array( 'de' => 'Vorname', 'en' => 'First name' ),
		'field.last' => array( 'de' => 'Nachname', 'en' => 'Last name' ),
		'field.organization' => array( 'de' => 'Unternehmen', 'en' => 'Organization' ),
		'field.role' => array( 'de' => 'Position / Tätigkeit', 'en' => 'Role / job title' ),
		'field.note' => array( 'de' => 'Persönlicher Text', 'en' => 'Personal text' ),
		'field.email' => array( 'de' => 'E-Mail', 'en' => 'Email' ),
		'field.mobile' => array( 'de' => 'Mobilnummer', 'en' => 'Mobile' ),
		'field.phone' => array( 'de' => 'Telefon', 'en' => 'Phone' ),
		'field.website' => array( 'de' => 'Website', 'en' => 'Website' ),
		'field.website_en' => array( 'de' => 'Optionale englische Website-URL', 'en' => 'Optional English website URL' ),
		'field.street' => array( 'de' => 'Straße', 'en' => 'Street' ),
		'field.postal' => array( 'de' => 'Postleitzahl', 'en' => 'Postal code' ),
		'field.city' => array( 'de' => 'Ort', 'en' => 'City' ),
		'field.region' => array( 'de' => 'Region', 'en' => 'Region' ),
		'field.country' => array( 'de' => 'Land', 'en' => 'Country' ),
		'field.brand' => array( 'de' => 'Markenname', 'en' => 'Brand name' ),
		'field.slogan1' => array( 'de' => 'Slogan, Zeile 1', 'en' => 'Slogan, line 1' ),
		'field.slogan2' => array( 'de' => 'Slogan, Zeile 2', 'en' => 'Slogan, line 2' ),
		'field.accent' => array( 'de' => 'Akzentfarbe', 'en' => 'Accent color' ),
		'field.ink' => array( 'de' => 'Textfarbe', 'en' => 'Text color' ),
		'field.portrait' => array( 'de' => 'Porträt', 'en' => 'Portrait' ),
		'field.logo' => array( 'de' => 'Logo', 'en' => 'Logo' ),
		'field.slug' => array( 'de' => 'Seitenname', 'en' => 'Page name' ),
		'field.privacy' => array( 'de' => 'Datenschutz-URL', 'en' => 'Privacy policy URL' ),
		'field.privacy_en' => array( 'de' => 'Optionale englische Datenschutz-URL', 'en' => 'Optional English privacy URL' ),
		'field.legal' => array( 'de' => 'Impressum-URL', 'en' => 'Legal notice URL' ),
		'field.legal_en' => array( 'de' => 'Optionale englische Impressum-URL', 'en' => 'Optional English legal notice URL' ),
		'field.link_label_de' => array( 'de' => 'Deutsche Beschriftung', 'en' => 'German label' ),
		'field.link_label_en' => array( 'de' => 'Englische Beschriftung', 'en' => 'English label' ),
		'field.link_url' => array( 'de' => 'Gemeinsame URL', 'en' => 'Shared URL' ),
		'field.link_url_en' => array( 'de' => 'Optionale englische URL', 'en' => 'Optional English URL' ),
		'media.selected' => array( 'de' => 'Bild ausgewählt', 'en' => 'Image selected' ),
		'media.none' => array( 'de' => 'Kein Bild ausgewählt', 'en' => 'No image selected' ),
		'media.choose' => array( 'de' => 'Bild auswählen', 'en' => 'Choose image' ),
		'media.remove' => array( 'de' => 'Bild entfernen', 'en' => 'Remove image' ),
		'media.choose_portrait' => array( 'de' => 'Porträt auswählen oder hochladen', 'en' => 'Select or upload portrait' ),
		'media.remove_portrait' => array( 'de' => 'Porträt entfernen', 'en' => 'Remove portrait' ),
		'media.choose_logo' => array( 'de' => 'Logo auswählen oder hochladen', 'en' => 'Select or upload logo' ),
		'media.remove_logo' => array( 'de' => 'Logo entfernen', 'en' => 'Remove logo' ),
		'media.url_label' => array( 'de' => 'Alternative Bild-URL', 'en' => 'Alternative image URL' ),
		'media.url_help' => array( 'de' => 'Optional: Verwende eine externe Bild-URL. Externe URLs werden niemals aus der WordPress-Mediathek gelöscht.', 'en' => 'Optional: use an external image URL. External URLs are never deleted from the WordPress Media Library.' ),
		'media.delete_option' => array( 'de' => 'Datei dauerhaft löschen', 'en' => 'Delete file permanently' ),
		'media.remove_only' => array( 'de' => 'Nur von dieser Karte entfernen', 'en' => 'Remove from this card only' ),
		'media.remove_note' => array( 'de' => 'Ohne die Löschoption wird nur die Zuordnung zur Karte entfernt. Die Datei bleibt in der WordPress-Mediathek.', 'en' => 'Without the deletion option, only the card assignment is removed. The file remains in the WordPress Media Library.' ),
		'media.delete_warning' => array( 'de' => 'Die Bilddatei und alle von WordPress erzeugten Bildgrößen werden dauerhaft aus der Mediathek gelöscht. Das Bild kann dadurch auch aus anderen Seiten, Beiträgen oder Plugins verschwinden. Diese Aktion kann nicht rückgängig gemacht werden.', 'en' => 'The image file and all image sizes generated by WordPress will be permanently deleted from the Media Library. The image may consequently disappear from other pages, posts or plugins. This action cannot be undone.' ),
		'media.in_use' => array( 'de' => 'Diese Datei wird noch von einer anderen CardFaro-Karte oder als globale Vorgabe verwendet und kann deshalb nicht aus der Mediathek gelöscht werden.', 'en' => 'This file is still used by another CardFaro card or as a global setting and therefore cannot be deleted from the Media Library.' ),
		'media.delete_permission' => array( 'de' => 'Du hast keine Berechtigung, diese Datei aus der WordPress-Mediathek zu löschen.', 'en' => 'You do not have permission to delete this file from the WordPress Media Library.' ),
		'media.delete_failed' => array( 'de' => 'Die Datei konnte nicht aus der WordPress-Mediathek gelöscht werden. Die Kartenzuordnung wurde trotzdem entfernt.', 'en' => 'The file could not be deleted from the WordPress Media Library. The card assignment was removed nevertheless.' ),
		'media.global_managed' => array( 'de' => 'Das globale Logo wird vom Administrator verwaltet.', 'en' => 'The global logo is managed by an administrator.' ),
		'editor.pro_notice_title' => array( 'de' => 'Du benötigst mehrere digitale Visitenkarten?', 'en' => 'Need multiple digital business cards?' ),
		'editor.pro_notice_body' => array( 'de' => 'CardFaro Pro unterstützt je nach Paket bis zu 20, 50 oder 100 veröffentlichte Karten auf deiner WordPress-Website.', 'en' => 'Depending on the selected plan, CardFaro Pro supports up to 20, 50 or 100 published cards on your WordPress website.' ),
		'editor.pro_notice_compare' => array( 'de' => 'Free und Pro vergleichen', 'en' => 'Compare Free and Pro' ),
		'editor.pro_notice_pricing' => array( 'de' => 'Pakete und Preise', 'en' => 'Plans and pricing' ),
		'action.remove_link' => array( 'de' => 'Link entfernen', 'en' => 'Remove link' ),
		'help.slug' => array( 'de' => 'Der Seitenname wird mit der ersten Veröffentlichung dauerhaft, damit QR-Codes und NFC-Tags gültig bleiben.', 'en' => 'The page name becomes permanent on first publication so QR codes and NFC tags keep working.' ),
		'help.empty_translation' => array( 'de' => 'Leere Übersetzungen werden in dieser Sprache ausgeblendet; es wird kein deutscher Inhalt eingesetzt.', 'en' => 'Empty translations are hidden in that language; German content is not substituted.' ),
		'error.text' => array( 'de' => 'Ein Textfeld ist ungültig oder zu lang.', 'en' => 'A text field is invalid or too long.' ),
		'error.url' => array( 'de' => 'Gib eine gültige öffentliche HTTP- oder HTTPS-Adresse ein.', 'en' => 'Enter a valid public HTTP or HTTPS URL.' ),
		'error.email' => array( 'de' => 'Gib eine gültige E-Mail-Adresse ein.', 'en' => 'Enter a valid email address.' ),
		'error.color' => array( 'de' => 'Gib eine sechsstellige hexadezimale Farbe ein.', 'en' => 'Enter a six-digit hexadecimal color.' ),
		'error.media' => array( 'de' => 'Ungültige Medienauswahl.', 'en' => 'Invalid media selection.' ),
		'error.media_permission' => array( 'de' => 'Wähle ein Bild aus, das du bearbeiten darfst.', 'en' => 'Select an image you are allowed to edit.' ),
		'error.slug' => array( 'de' => 'Der Seitenname darf nur Kleinbuchstaben, Zahlen und einzelne Bindestriche enthalten.', 'en' => 'The page name may contain only lowercase letters, numbers and single hyphens.' ),
		'error.publish_name' => array( 'de' => 'Gib vor der Veröffentlichung einen Namen oder ein Unternehmen ein.', 'en' => 'Enter a name or organization before publishing.' ),
		'error.links_limit' => array( 'de' => 'Maximal 20 Zusatzlinks pro Karte.', 'en' => 'A card can have at most 20 additional links.' ),
		'error.link' => array( 'de' => 'Ein Zusatzlink benötigt eine gemeinsame URL und mindestens eine Sprachbeschriftung. Leere die Zeile vollständig oder nutze „Link entfernen“.', 'en' => 'An additional link requires a shared URL and at least one language label. Clear the entire row or use “Remove link”.' ),
		'error.permission' => array( 'de' => 'Du darfst diesen Kontakt nicht bearbeiten.', 'en' => 'You are not allowed to edit this contact.' ),
		'error.conflict' => array( 'de' => 'Der Kontakt wurde in einem anderen Tab geändert. Lade die Seite vor dem Speichern neu.', 'en' => 'The contact changed in another tab. Reload before saving.' ),
		'error.save' => array( 'de' => 'Der Kontakt konnte nicht gespeichert werden. Bitte versuche es erneut.', 'en' => 'Could not save the contact. Please try again.' ),
		'error.access_secret' => array( 'de' => 'Ungültiger Zugangsschlüssel oder Freigabecode. Bitte neu erzeugen.', 'en' => 'Invalid access key or access code. Generate new credentials.' ),
	);

	public static function normalize( $locale ): string {
		$locale = strtolower( str_replace( '_', '-', is_string( $locale ) ? trim( $locale ) : '' ) );
		$base = explode( '-', $locale )[0] ?? '';
		return isset( self::SUPPORTED[ $base ] ) ? $base : '';
	}

	public static function editor(): string {
		$user_id = get_current_user_id();
		$manual = $user_id ? self::normalize( get_user_meta( $user_id, self::USER_META, true ) ) : '';
		if ( '' !== $manual ) {
			return $manual;
		}
		$explicit = $user_id ? self::normalize( get_user_meta( $user_id, 'locale', true ) ) : '';
		if ( '' !== $explicit ) {
			return $explicit;
		}
		$site = self::normalize( get_locale() );
		return '' !== $site ? $site : 'en';
	}

	public static function text( string $key, ?string $language = null ): string {
		$language = self::normalize( $language ?? self::editor() ) ?: 'en';
		return self::TEXT[ $key ][ $language ] ?? self::TEXT[ $key ]['en'] ?? $key;
	}

	public static function all( ?string $language = null ): array {
		$out = array();
		foreach ( array_keys( self::TEXT ) as $key ) {
			$out[ $key ] = self::text( $key, $language );
		}
		return $out;
	}
}
