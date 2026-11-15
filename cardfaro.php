<?php
/**
 * Plugin Name: CardFaro – Digital Business Cards · NFC & QR
 * Plugin URI: https://cardfaro.de/
 * Description: Create and self-host digital business cards on your WordPress site. Keep control of your contact data. Share via NFC, QR code or vCard.
 * Version: 1.2.4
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
require_once __DIR__ . '/includes/Media.php';
require_once __DIR__ . '/includes/Access.php';
require_once __DIR__ . '/includes/Record.php';
require_once __DIR__ . '/includes/Plugin.php';
Plugin::boot( __FILE__ );
register_activation_hook( __FILE__, array( Plugin::class, 'activate' ) );
register_deactivation_hook( __FILE__, array( Plugin::class, 'deactivate' ) );
