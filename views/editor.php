<?php
/** Single-contact editor, included only after a capability check. */
namespace CardFaro;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="wrap cardfaro-editor">
	<h1><?php esc_html_e( 'Your digital business card', 'cardfaro' ); ?></h1>
	<p><?php esc_html_e( 'Update your contact page here. Share its URL using an NFC tag or a printed QR code.', 'cardfaro' ); ?></p>
	<?php if ( $record['published'] ) : ?>
	<p><a class="button" href="<?php echo esc_url( Plugin::public_url( $record ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Open contact page', 'cardfaro' ); ?></a></p>
	<?php endif; ?>
	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<?php wp_nonce_field( 'cardfaro_save' ); ?>
		<input type="hidden" name="action" value="cardfaro_save">
		<input type="hidden" name="revision" value="<?php echo esc_attr( (string) $record['revision'] ); ?>">
		<div class="cardfaro-panel">
			<h2><?php esc_html_e( 'Contact details', 'cardfaro' ); ?></h2>
			<div class="cardfaro-grid">
			<?php
			$cardfaro_labels = array(
				'first' => __( 'First name', 'cardfaro' ), 'last' => __( 'Last name', 'cardfaro' ), 'organization' => __( 'Organization', 'cardfaro' ),
				'role' => __( 'Role / job title', 'cardfaro' ), 'role_en' => __( 'Role / job title in English', 'cardfaro' ), 'email' => __( 'Email', 'cardfaro' ),
				'mobile' => __( 'Mobile', 'cardfaro' ), 'phone' => __( 'Phone', 'cardfaro' ), 'website' => __( 'Website', 'cardfaro' ),
				'street' => __( 'Street', 'cardfaro' ), 'postal' => __( 'Postal code', 'cardfaro' ), 'city' => __( 'City', 'cardfaro' ),
				'region' => __( 'Region', 'cardfaro' ), 'country' => __( 'Country', 'cardfaro' ),
			);
			foreach ( $cardfaro_labels as $cardfaro_key => $cardfaro_label ) :
				$type = 'email' === $cardfaro_key ? 'email' : ( 'website' === $cardfaro_key ? 'url' : 'text' );
				?>
				<label><?php echo esc_html( $cardfaro_label ); ?><input type="<?php echo esc_attr( $type ); ?>" name="<?php echo esc_attr( $cardfaro_key ); ?>" maxlength="1000" value="<?php echo esc_attr( $record[ $cardfaro_key ] ); ?>"></label>
			<?php endforeach; ?>
			</div>
			<?php foreach ( array( 'note' => __( 'Short introduction', 'cardfaro' ), 'note_en' => __( 'Short introduction in English', 'cardfaro' ) ) as $cardfaro_key => $cardfaro_label ) : ?>
			<label><?php echo esc_html( $cardfaro_label ); ?><textarea name="<?php echo esc_attr( $cardfaro_key ); ?>" rows="3" maxlength="1000"><?php echo esc_textarea( $record[ $cardfaro_key ] ); ?></textarea></label>
			<?php endforeach; ?>
		</div>
		<div class="cardfaro-panel">
			<h2><?php esc_html_e( 'Appearance', 'cardfaro' ); ?></h2>
			<div class="cardfaro-grid">
			<?php foreach ( array( 'brand' => __( 'Brand text', 'cardfaro' ), 'slogan1' => __( 'Slogan, first line', 'cardfaro' ), 'slogan2' => __( 'Slogan, second line', 'cardfaro' ), 'slogan1_en' => __( 'English slogan, first line', 'cardfaro' ), 'slogan2_en' => __( 'English slogan, second line', 'cardfaro' ) ) as $cardfaro_key => $cardfaro_label ) : ?>
			<label><?php echo esc_html( $cardfaro_label ); ?><input name="<?php echo esc_attr( $cardfaro_key ); ?>" value="<?php echo esc_attr( $record[ $cardfaro_key ] ); ?>" maxlength="1000"></label>
			<?php endforeach; ?>
			<?php foreach ( array( 'accent' => __( 'Accent color', 'cardfaro' ), 'ink' => __( 'Text color', 'cardfaro' ) ) as $cardfaro_key => $cardfaro_label ) : ?>
			<label><?php echo esc_html( $cardfaro_label ); ?><input type="color" name="<?php echo esc_attr( $cardfaro_key ); ?>" value="<?php echo esc_attr( $record[ $cardfaro_key ] ); ?>"></label>
			<?php endforeach; ?>
			</div>
			<?php foreach ( array( 'photo_id' => __( 'Portrait image', 'cardfaro' ), 'logo_id' => __( 'Logo image', 'cardfaro' ) ) as $cardfaro_key => $cardfaro_label ) : ?>
			<div class="cardfaro-media"><strong><?php echo esc_html( $cardfaro_label ); ?></strong>
			<input type="hidden" id="<?php echo esc_attr( 'cardfaro-' . $cardfaro_key ); ?>" name="<?php echo esc_attr( $cardfaro_key ); ?>" value="<?php echo esc_attr( (string) $record[ $cardfaro_key ] ); ?>">
			<span data-cardfaro-media-status="<?php echo esc_attr( $cardfaro_key ); ?>"><?php echo $record[ $cardfaro_key ] ? esc_html__( 'Image selected', 'cardfaro' ) : esc_html__( 'No image selected', 'cardfaro' ); ?></span>
			<button type="button" class="button cardfaro-media-choose" data-field="<?php echo esc_attr( $cardfaro_key ); ?>"><?php esc_html_e( 'Choose image', 'cardfaro' ); ?></button>
			<button type="button" class="button cardfaro-media-clear" data-field="<?php echo esc_attr( $cardfaro_key ); ?>"><?php esc_html_e( 'Remove image', 'cardfaro' ); ?></button></div>
			<?php endforeach; ?>
		</div>
		<div class="cardfaro-panel">
			<h2><?php esc_html_e( 'Publication and links', 'cardfaro' ); ?></h2>
			<p><?php esc_html_e( 'The URL name becomes permanent when you first publish, so printed QR codes and NFC tags keep working. You can continue changing all contact details.', 'cardfaro' ); ?></p>
			<label><?php esc_html_e( 'URL name', 'cardfaro' ); ?><input name="slug" value="<?php echo esc_attr( $record['slug'] ); ?>" pattern="[a-z0-9]+(-[a-z0-9]+)*" maxlength="80" required <?php wp_readonly( $record['slug_locked'] ); ?>></label>
			<div class="cardfaro-grid">
			<?php foreach ( array( 'privacy' => __( 'Privacy policy URL', 'cardfaro' ), 'legal' => __( 'Legal notice URL', 'cardfaro' ) ) as $cardfaro_key => $cardfaro_label ) : ?>
			<label><?php echo esc_html( $cardfaro_label ); ?><input type="url" name="<?php echo esc_attr( $cardfaro_key ); ?>" value="<?php echo esc_attr( $record[ $cardfaro_key ] ); ?>" maxlength="2000"></label>
			<?php endforeach; ?>
			</div>
			<p><label><input type="checkbox" name="published" value="1" <?php checked( $record['published'] ); ?>> <?php esc_html_e( 'Make this contact page public', 'cardfaro' ); ?></label></p>
			<p><?php esc_html_e( 'Published contact details are accessible to anyone who knows the URL. The page requests no indexing, but this is not access protection.', 'cardfaro' ); ?></p>
		</div>
		<?php submit_button( __( 'Save contact', 'cardfaro' ) ); ?>
	</form>
</div>
