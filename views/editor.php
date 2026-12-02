<?php
/** Single-contact bilingual editor, included only after a capability check. */
namespace CardFaro;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$e = static fn( string $key ): string => esc_html( $t( $key ) );
?>
<div class="wrap cardfaro-editor" lang="<?php echo esc_attr( $lang ); ?>">
	<div class="cardfaro-editor-head">
		<div><h1><?php echo $e( 'editor.title' ); ?></h1><p><?php echo $e( 'editor.intro' ); ?></p></div>
		<form class="cardfaro-language" id="cardfaro-language-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<?php wp_nonce_field( 'cardfaro_editor_language' ); ?><input type="hidden" name="action" value="cardfaro_editor_language">
			<label><?php echo $e( 'editor.language' ); ?><select name="language" aria-describedby="cardfaro-language-help"><?php foreach ( Language::SUPPORTED as $code => $label ) : ?><option value="<?php echo esc_attr( $code ); ?>" <?php selected( $lang, $code ); ?>><?php echo esc_html( $label ); ?></option><?php endforeach; ?></select></label>
			<button class="button" type="submit"><?php echo $e( 'editor.apply_language' ); ?></button><p id="cardfaro-language-help"><?php echo $e( 'editor.language_help' ); ?></p>
		</form>
	</div>
	<?php if ( isset( $_GET['saved'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Display-only redirect flag. ?><div class="notice notice-success"><p><?php echo $e( 'editor.saved' ); ?></p></div><?php endif; ?>
	<?php if ( isset( $_GET['media_warning'] ) && is_string( $_GET['media_warning'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Display-only redirect message. ?><div class="notice notice-warning"><p><?php echo esc_html( sanitize_text_field( wp_unslash( $_GET['media_warning'] ) ) ); ?></p></div><?php endif; ?>
	<p class="cardfaro-editor-actions"><?php if ( $record['published'] ) : ?><a class="button" href="<?php echo esc_url( Plugin::public_url( $record ) ); ?>" target="_blank" rel="noopener"><?php echo $e( 'editor.open' ); ?></a><?php endif; ?><a class="button" href="<?php echo esc_url( 'https://cardfaro.de/support/' ); ?>" target="_blank" rel="noopener noreferrer"><?php echo $e( 'editor.support' ); ?></a></p>
	<div class="cardfaro-editor-layout">
	<form id="cardfaro-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" novalidate>
		<?php wp_nonce_field( 'cardfaro_save' ); ?><input type="hidden" name="action" value="cardfaro_save"><input type="hidden" name="revision" value="<?php echo esc_attr( (string) $record['revision'] ); ?>">
		<div class="cardfaro-panel"><h2><?php echo $e( 'editor.contact' ); ?></h2><div class="cardfaro-grid">
		<?php foreach ( array( 'first', 'last', 'organization', 'email', 'mobile', 'phone', 'street', 'postal', 'city', 'region', 'country' ) as $key ) : $type = 'email' === $key ? 'email' : 'text'; ?><label><?php echo $e( 'field.' . $key ); ?><input type="<?php echo esc_attr( $type ); ?>" name="<?php echo esc_attr( $key ); ?>" maxlength="1000" value="<?php echo esc_attr( $record[ $key ] ); ?>"></label><?php endforeach; ?>
		</div></div>
		<div class="cardfaro-panel cardfaro-language-content"><h2><?php echo $e( 'editor.content_de' ); ?></h2><div class="cardfaro-grid"><label><?php echo $e( 'field.role' ); ?><input name="role" value="<?php echo esc_attr( $record['role'] ); ?>"></label><label><?php echo $e( 'field.slogan1' ); ?><input name="slogan1" maxlength="80" value="<?php echo esc_attr( $record['slogan1'] ); ?>"></label><label><?php echo $e( 'field.slogan2' ); ?><input name="slogan2" maxlength="80" value="<?php echo esc_attr( $record['slogan2'] ); ?>"></label></div><label><?php echo $e( 'field.note' ); ?><textarea name="note" rows="3" maxlength="4000"><?php echo esc_textarea( $record['note'] ); ?></textarea></label></div>
		<div class="cardfaro-panel cardfaro-language-content" lang="en"><h2><?php echo $e( 'editor.content_en' ); ?></h2><p><?php echo $e( 'help.empty_translation' ); ?></p><div class="cardfaro-grid"><label><?php echo $e( 'field.role' ); ?><input name="role_en" value="<?php echo esc_attr( $record['role_en'] ); ?>"></label><label><?php echo $e( 'field.slogan1' ); ?><input name="slogan1_en" maxlength="80" value="<?php echo esc_attr( $record['slogan1_en'] ); ?>"></label><label><?php echo $e( 'field.slogan2' ); ?><input name="slogan2_en" maxlength="80" value="<?php echo esc_attr( $record['slogan2_en'] ); ?>"></label></div><label><?php echo $e( 'field.note' ); ?><textarea name="note_en" rows="3" maxlength="4000"><?php echo esc_textarea( $record['note_en'] ); ?></textarea></label></div>
		<div class="cardfaro-panel"><h2><?php echo $e( 'editor.appearance' ); ?></h2><div class="cardfaro-grid cardfaro-appearance-grid"><label class="cardfaro-field-wide"><?php echo $e( 'field.brand' ); ?><input name="brand" value="<?php echo esc_attr( $record['brand'] ); ?>"></label><label><?php echo $e( 'field.accent' ); ?><input type="color" name="accent" value="<?php echo esc_attr( $record['accent'] ); ?>"></label><label><?php echo $e( 'field.ink' ); ?><input type="color" name="ink" value="<?php echo esc_attr( $record['ink'] ); ?>"></label></div>
		<?php
		$media_fields = array(
			'photo' => array(
				'id_key'   => 'photo_id',
				'url_key'  => 'photo_url',
				'label'    => 'field.portrait',
				'choose'   => 'media.choose_portrait',
				'remove'   => 'media.remove_portrait',
			),
			'logo'  => array(
				'id_key'   => 'logo_id',
				'url_key'  => 'logo_url',
				'label'    => 'field.logo',
				'choose'   => 'media.choose_logo',
				'remove'   => 'media.remove_logo',
			),
		);
		foreach ( $media_fields as $kind => $field ) :
			$attachment_id = (int) ( $record[ $field['id_key'] ] ?? 0 );
			$image_url     = Media::url( $attachment_id, (string) ( $record[ $field['url_key'] ] ?? '' ) );
			?>
		<div class="cardfaro-media" data-cardfaro-media="<?php echo esc_attr( $kind ); ?>">
			<div class="cardfaro-media-preview" data-cardfaro-media-preview="<?php echo esc_attr( $kind ); ?>"><?php if ( $image_url ) : ?><img src="<?php echo esc_url( $image_url ); ?>" alt=""><?php endif; ?></div>
			<div class="cardfaro-media-main">
				<strong><?php echo $e( $field['label'] ); ?></strong>
				<p class="cardfaro-media-status" data-cardfaro-media-status="<?php echo esc_attr( $kind ); ?>"><?php echo $e( $image_url ? 'media.selected' : 'media.none' ); ?></p>
				<input type="hidden" id="cardfaro-<?php echo esc_attr( $field['id_key'] ); ?>" name="<?php echo esc_attr( $field['id_key'] ); ?>" value="<?php echo esc_attr( (string) $attachment_id ); ?>" data-cardfaro-media-id="<?php echo esc_attr( $kind ); ?>">
				<p class="cardfaro-media-actions"><button type="button" class="button cardfaro-media-choose" data-field="<?php echo esc_attr( $field['id_key'] ); ?>" data-media-kind="<?php echo esc_attr( $kind ); ?>"><?php echo $e( $field['choose'] ); ?></button> <button type="button" class="button cardfaro-media-clear" data-field="<?php echo esc_attr( $field['id_key'] ); ?>" data-media-kind="<?php echo esc_attr( $kind ); ?>"><?php echo $e( $field['remove'] ); ?></button> <label class="cardfaro-media-delete" data-cardfaro-delete-wrap="<?php echo esc_attr( $kind ); ?>" <?php if ( ! $attachment_id ) echo 'hidden'; ?>><input type="checkbox" data-cardfaro-delete="<?php echo esc_attr( $kind ); ?>"> <?php echo $e( 'media.delete_option' ); ?></label></p>
				<label class="cardfaro-media-url"><?php echo $e( 'media.url_label' ); ?><input type="url" id="cardfaro-<?php echo esc_attr( $field['url_key'] ); ?>" name="<?php echo esc_attr( $field['url_key'] ); ?>" value="<?php echo esc_attr( (string) ( $record[ $field['url_key'] ] ?? '' ) ); ?>" data-cardfaro-media-url="<?php echo esc_attr( $kind ); ?>" placeholder="https://example.org/bild.jpg"></label>
				<p class="description"><?php echo $e( 'media.url_help' ); ?></p>
				<p class="description"><strong><?php echo $e( 'media.remove_only' ); ?>:</strong> <?php echo $e( 'media.remove_note' ); ?></p>
				<input type="hidden" name="delete_media[<?php echo esc_attr( $kind ); ?>]" id="cardfaro-delete-<?php echo esc_attr( $kind ); ?>" value="" data-cardfaro-delete-id="<?php echo esc_attr( $kind ); ?>">
				<input type="hidden" name="<?php echo esc_attr( $kind ); ?>_remove" id="cardfaro-<?php echo esc_attr( $kind ); ?>_remove" value="0" data-cardfaro-remove="<?php echo esc_attr( $kind ); ?>">
			</div>
		</div>
		<?php endforeach; ?></div>
		<div class="cardfaro-panel"><h2><?php echo $e( 'editor.links' ); ?></h2><p><?php echo $e( 'help.slug' ); ?></p><label><?php echo $e( 'field.slug' ); ?><input name="slug" value="<?php echo esc_attr( $record['slug'] ); ?>" pattern="[a-z0-9]+(-[a-z0-9]+)*" maxlength="80" required <?php wp_readonly( $record['slug_locked'] ); ?>></label>
		<div class="cardfaro-grid"><label><?php echo $e( 'field.website' ); ?><input type="url" name="website" value="<?php echo esc_attr( $record['website'] ); ?>"></label><label><?php echo $e( 'field.website_en' ); ?><input type="url" name="website_en" value="<?php echo esc_attr( $record['website_en'] ); ?>"></label><label><?php echo $e( 'field.privacy' ); ?><input type="url" name="privacy" value="<?php echo esc_attr( $record['privacy'] ); ?>"></label><label><?php echo $e( 'field.privacy_en' ); ?><input type="url" name="privacy_en" value="<?php echo esc_attr( $record['privacy_en'] ); ?>"></label><label><?php echo $e( 'field.legal' ); ?><input type="url" name="legal" value="<?php echo esc_attr( $record['legal'] ); ?>"></label><label><?php echo $e( 'field.legal_en' ); ?><input type="url" name="legal_en" value="<?php echo esc_attr( $record['legal_en'] ); ?>"></label></div>
		<div class="cardfaro-links-head"><h3><?php echo $e( 'editor.extra_links' ); ?></h3><button type="button" class="button" id="cardfaro-add-link"><?php echo $e( 'editor.add_link' ); ?></button></div><p><?php echo $e( 'help.extra_links' ); ?></p><div id="cardfaro-links"><?php foreach ( $record['links'] as $i => $link ) : ?><div class="cardfaro-link-row" data-link-row><input name="links[<?php echo esc_attr( (string) $i ); ?>][label]" value="<?php echo esc_attr( $link['label'] ); ?>" placeholder="<?php echo $e( 'field.link_label_de' ); ?>"><input name="links[<?php echo esc_attr( (string) $i ); ?>][label_en]" value="<?php echo esc_attr( $link['label_en'] ); ?>" placeholder="<?php echo $e( 'field.link_label_en' ); ?>"><input type="url" name="links[<?php echo esc_attr( (string) $i ); ?>][url]" value="<?php echo esc_attr( $link['url'] ); ?>" placeholder="<?php echo $e( 'field.link_url' ); ?>"><input type="url" name="links[<?php echo esc_attr( (string) $i ); ?>][url_en]" value="<?php echo esc_attr( $link['url_en'] ?? '' ); ?>" placeholder="<?php echo $e( 'field.link_url_en' ); ?>"><button type="button" class="button button-link-delete" data-remove-link><?php echo $e( 'action.remove_link' ); ?></button></div><?php endforeach; ?></div>
		<div class="cardfaro-panel" id="cardfaro-access-panel"><h3><?php echo $e( 'access.title' ); ?></h3><label><?php echo $e( 'editor.visibility' ); ?><select name="visibility" id="cardfaro-visibility"><option value="public" <?php selected( $record['visibility'] ?? 'noindex', 'public' ); ?>><?php echo $e( 'visibility.public' ); ?></option><option value="noindex" <?php selected( $record['visibility'] ?? 'noindex', 'noindex' ); ?>><?php echo $e( 'visibility.noindex' ); ?></option><option value="protected" <?php selected( $record['visibility'] ?? 'noindex', 'protected' ); ?>><?php echo $e( 'visibility.protected' ); ?></option></select></label><?php if ( $record['published'] ) : ?><div class="cardfaro-public-link"><label for="cardfaro-public-url"><?php echo $e( 'editor.public_url' ); ?></label><div class="cardfaro-public-link-row"><input id="cardfaro-public-url" type="url" readonly value="<?php echo esc_attr( Plugin::public_url( $record ) ); ?>"><button type="button" class="button" id="cardfaro-copy-public-url"><?php echo $e( 'editor.copy_url' ); ?></button></div><p class="description"><?php echo $e( 'editor.public_url_help' ); ?></p></div><?php endif; ?><div id="cardfaro-protection" <?php if ( ( $record['visibility'] ?? 'noindex' ) !== 'protected' ) echo 'hidden'; ?>><input type="hidden" name="access_key" id="cardfaro-access-key"><input type="hidden" name="access_rotate" id="cardfaro-access-rotate" value="0"><label><?php echo $e( 'access.code' ); ?><input name="access_code" id="cardfaro-access-code" autocomplete="new-password" maxlength="40" readonly></label><label><?php echo $e( 'access.link' ); ?><input id="cardfaro-access-link" type="url" readonly></label><p id="cardfaro-access-status"><?php if ( ! empty( $record['access']['url_key_hash'] ) ) echo $e( 'access.configured' ); ?></p><button type="button" class="button" id="cardfaro-generate-access"><?php echo $e( 'access.generate' ); ?></button> <button type="button" class="button" id="cardfaro-rotate-access"><?php echo $e( 'access.rotate' ); ?></button> <button type="button" class="button" id="cardfaro-copy-access"><?php echo $e( 'access.copy' ); ?></button> <button type="button" class="button" id="cardfaro-download-access-qr"><?php echo $e( 'access.qr' ); ?></button><p><strong><?php echo $e( 'access.rotation_warning' ); ?></strong></p><p><?php echo $e( 'access.media_warning' ); ?></p></div></div>
		<p><label><input type="checkbox" name="published" value="1" <?php checked( $record['published'] ); ?>> <?php echo $e( 'editor.publish' ); ?></label></p><p><?php echo $e( 'editor.public_warning' ); ?></p></div>
		<div class="cardfaro-form-error" id="cardfaro-form-error" role="alert" hidden></div>
		<?php submit_button( $t( 'editor.save' ) ); ?>
	</form>
	<aside class="cardfaro-preview"><div class="cardfaro-preview-head"><h2><?php echo $e( 'editor.preview' ); ?></h2><div role="group" aria-label="DE / EN"><button type="button" class="button active" data-preview-language="de">DE</button><button type="button" class="button" data-preview-language="en">EN</button></div></div><p><?php echo $e( 'editor.preview_help' ); ?></p><button type="button" class="button" id="cardfaro-export-vcard"><?php echo $e( 'editor.export_vcard' ); ?></button><span id="cardfaro-preview-status" role="status" aria-live="polite"></span><div id="cardfaro-preview"></div></aside>
	</div>
	<?php if ( ! class_exists( 'CardFaro_Pro' ) ) : ?>
	<section class="cardfaro-pro-notice" aria-labelledby="cardfaro-pro-notice-title">
		<h2 id="cardfaro-pro-notice-title"><?php echo $e( 'editor.pro_notice_title' ); ?></h2>
		<p><?php echo $e( 'editor.pro_notice_body' ); ?></p>
		<p><a href="<?php echo esc_url( 'https://cardfaro.de/versionen/' ); ?>" target="_blank" rel="noopener noreferrer"><?php echo $e( 'editor.pro_notice_compare' ); ?></a> <span aria-hidden="true">·</span> <a href="<?php echo esc_url( 'https://cardfaro.de/cardfaro/' ); ?>" target="_blank" rel="noopener noreferrer"><?php echo $e( 'editor.pro_notice_pricing' ); ?></a></p>
	</section>
	<?php endif; ?>
</div>
