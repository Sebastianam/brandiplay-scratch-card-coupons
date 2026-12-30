<?php
/**
 * Plugin Name:       Brandiplay Scratch Card Coupons
 * Plugin URI:        https://brandiplay.com/wordpress
 * Description:       Add digital scratch cards with your logo, prizes and coupon codes to any page. Set the odds, watch the results.
 * Version:           1.0.0
 * Requires at least: 6.3
 * Requires PHP:      7.4
 * Author:            Brandiplay
 * Author URI:        https://brandiplay.com
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       brandiplay-scratch-card-coupons
 *
 * @package Brandiplay_Scratch_Card
 */

defined( 'ABSPATH' ) || exit;

define( 'BPSC_VERSION', '1.0.0' );
define( 'BPSC_FILE', __FILE__ );
define( 'BPSC_URL', plugin_dir_url( __FILE__ ) );
define( 'BPSC_TYPE', 'bpsc_card' );

require_once __DIR__ . '/includes/card.php';
require_once __DIR__ . '/includes/front.php';
if ( is_admin() ) {
	require_once __DIR__ . '/includes/admin.php';
}
