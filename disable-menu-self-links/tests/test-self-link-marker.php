<?php
/**
 * Standalone test for the data-dmsl-self-link marker.
 *
 * Reproduces the over-broad selector: the stylesheet made every "#" link
 * inside a current menu item inert, including real in-page links in its
 * submenu. Only links the plugin changed may be inert, so the plugin marks
 * them and the stylesheet requires that mark.
 *
 * Run with: php tests/test-self-link-marker.php
 */

define( 'ABSPATH', __DIR__ . '/' );

function add_filter( ...$args ) {}
function add_action( ...$args ) {}
function plugin_dir_path( ...$args ) { return __DIR__ . '/'; }
function plugin_dir_url( ...$args ) { return ''; }
function esc_attr( $text ) { return htmlspecialchars( (string) $text, ENT_QUOTES, 'UTF-8', false ); }
function sanitize_html_class( $name ) { return preg_replace( '/[^A-Za-z0-9_-]/', '', $name ); }
function wp_parse_url( $url, $component = -1 ) { return parse_url( $url, $component ); }

require __DIR__ . '/../disable-menu-self-links.php';

$item = (object) array(
	'ID'               => 5,
	'menu_item_parent' => '0',
	'title'            => 'About',
	'url'              => 'https://example.com/about/',
	'type'             => 'custom',
	'object_id'        => 5,
	'classes'          => array( 'current-menu-item' ),
	'enable_self_link' => '0',
);

$plugin = Disable_Menu_Self_Links::get_instance();
$plugin->modify_menu_items( array( $item ), null );
$html = $plugin->modify_menu_item_html( '<a href="https://example.com/about/">About</a>', $item, 0, null );

$css = preg_replace( '#/\*.*?\*/#s', '', file_get_contents( __DIR__ . '/../assets/frontend.css' ) );
preg_match_all( '/([^{}]+)\{([^{}]*)\}/', $css, $rules, PREG_SET_ORDER );

$inert    = 0;
$unmarked = 0;
foreach ( $rules as $rule ) {
	if ( ! preg_match( '/pointer-events\s*:\s*none/i', $rule[2] ) ) {
		continue;
	}
	foreach ( explode( ',', $rule[1] ) as $selector ) {
		$inert++;
		if ( false === strpos( $selector, 'a[data-dmsl-self-link]' ) ) {
			$unmarked++;
		}
	}
}

$assertions = array(
	'a link the plugin changed carries the marker'   => false !== strpos( $html, ' data-dmsl-self-link="1"' ),
	'the stylesheet still makes links inert'         => $inert > 0,
	'every inert selector requires the marker'       => 0 === $unmarked,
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
