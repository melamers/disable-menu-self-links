<?php
/**
 * Standalone test for PHP notices while rendering a menu.
 *
 * Reproduces two notices: a home link without a trailing slash has no URL
 * path (deprecated null argument since PHP 8.1), and a menu item added by
 * other code has no enable_self_link property.
 *
 * Run with: php tests/test-php-notices.php
 */

error_reporting( E_ALL );

define( 'ABSPATH', __DIR__ . '/' );

function add_filter( ...$args ) {}
function add_action( ...$args ) {}
function plugin_dir_path( ...$args ) { return __DIR__ . '/'; }
function plugin_dir_url( ...$args ) { return ''; }
function esc_attr( $text ) { return htmlspecialchars( (string) $text, ENT_QUOTES, 'UTF-8', false ); }
function sanitize_html_class( $name ) { return preg_replace( '/[^A-Za-z0-9_-]/', '', $name ); }
function wp_parse_url( $url, $component = -1 ) { return parse_url( $url, $component ); }

require __DIR__ . '/../disable-menu-self-links.php';

$notices = array();
set_error_handler(
	function ( $type, $message ) use ( &$notices ) {
		$notices[] = $message;
		return true;
	}
);

/**
 * Render an item and return the HTML.
 */
function dmsl_test_render( $item ) {
	$plugin = Disable_Menu_Self_Links::get_instance();
	$plugin->modify_menu_items( array( $item ), null );
	return $plugin->modify_menu_item_html( '<a href="' . $item->url . '">Item</a>', $item, 0, null );
}

$base = array(
	'ID'               => 5,
	'menu_item_parent' => '0',
	'title'            => 'Item',
	'url'              => 'https://example.com',
	'type'             => 'custom',
	'object_id'        => 5,
	'classes'          => array( 'current-menu-item' ),
);

$home         = dmsl_test_render( (object) ( $base + array( 'enable_self_link' => '0' ) ) );
$home_notices = $notices;
$notices      = array();

$added         = dmsl_test_render( (object) $base );
$added_notices = $notices;
restore_error_handler();

$assertions = array(
	'home link without a slash gets the home anchor'      => false !== strpos( $home, 'href="#dmsl-home"' ),
	'home link without a slash raises no notice'          => array() === $home_notices,
	'an item without the setting keeps its normal link'   => '<a href="https://example.com">Item</a>' === $added,
	'an item without the setting raises no notice'        => array() === $added_notices,
);

$failures = 0;

foreach ( $assertions as $label => $passed ) {
	if ( $passed ) {
		echo "PASS: $label\n";
	} else {
		echo "FAIL: $label\n";
		$failures++;
	}
}

if ( $failures > 0 ) {
	echo "\n$failures assertion(s) failed.\n";
	exit( 1 );
}

echo "\nAll assertions passed.\n";
exit( 0 );
