<?php
/**
 * Plugin Name: CardFaro – Digital Business Cards · NFC & QR
 * Plugin URI: https://cardfaro.de/
 * Description: Create your own digital business card with a contact page, QR code and vCard download. Share its URL via NFC or a printed QR code.
 * Version: 1.1.0
 * Requires at least: 6.4
 * Requires PHP: 8.0
 * Author: Daniel Bonanno
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: cardfaro
 */

namespace CardFaro;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/includes/Language.php';
require_once __DIR__ . '/includes/Record.php';
require_once __DIR__ . '/includes/Plugin.php';
Plugin::boot( __FILE__ );
register_activation_hook( __FILE__, array( Plugin::class, 'activate' ) );
register_deactivation_hook( __FILE__, array( Plugin::class, 'deactivate' ) );
