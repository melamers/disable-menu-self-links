<?php
/**
 * Standalone test for the id detection in modify_menu_item_html().
 *
 * Reproduces the wrong anchor: the id search covered the whole item HTML
 * and matched any attribute ending in "id", so an icon's id or a data-id
 * became the link target and the link itself got no id.
 *
 * Run with: php tests/test-anchor-id-source.php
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

/**
 * Render one disabled current item whose page slug is $slug.
 */
function dmsl_test_render( $slug, $html ) {
	$item = (object) array(
		'ID'               => 5,
		'menu_item_parent' => '0',
		'title'            => 'About',
		'url'              => 'https://example.com/' . $slug . '/',
		'type'             => 'custom',
		'object_id'        => 5,
		'classes'          => array( 'current-menu-item' ),
		'enable_self_link' => '0',
	);
	$plugin = Disable_Menu_Self_Links::get_instance();
	$plugin->modify_menu_items( array( $item ), null );
	return $plugin->modify_menu_item_html( $html, $item, 0, null );
}

$icon    = dmsl_test_render( 'icon', '<a href="https://example.com/icon/"><svg id="glyph"></svg>About</a>' );
$data_id = dmsl_test_render( 'data', '<a data-id="77" href="https://example.com/data/">About</a>' );
$own_id  = dmsl_test_render( 'own', '<a id="mine" href="https://example.com/own/">About</a>' );
$before  = dmsl_test_render( 'before', '<span id="wrap"></span><a href="https://example.com/before/">About</a>' );
$no_link = dmsl_test_render( 'none', '<span>About</span>' );

$assertions = array(
	'an icon id inside the link is ignored'  => false !== strpos( $icon, '<a href="#dmsl-icon" id="dmsl-icon"' ),
	'the icon keeps its own id'              => false !== strpos( $icon, '<svg id="glyph">' ),
	'a data-id attribute is ignored'         => false !== strpos( $data_id, '<a data-id="77" href="#dmsl-data" id="dmsl-data"' ),
	'an id before the link is ignored'       => false !== strpos( $before, '<a href="#dmsl-before" id="dmsl-before"' ),
	'the id of the link itself is preserved' => false !== strpos( $own_id, '<a id="mine" href="#mine"' ) && 1 === substr_count( $own_id, ' id=' ),
	'output without a link stays unchanged'  => '<span>About</span>' === $no_link,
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
