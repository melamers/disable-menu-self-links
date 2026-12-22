<?php
/**
 * Standalone test for Disable_Menu_Self_Links::save_menu_item_custom_fields().
 *
 * Reproduces the settings loss: wp_update_nav_menu_item also fires for the
 * Customizer, the REST API and WP-CLI, which never send the checkbox. The
 * plugin read that as "unchecked" and switched the self link back on.
 *
 * Run with: php tests/test-save-menu-item.php
 */

define( 'ABSPATH', __DIR__ . '/' );

function add_filter( ...$args ) {}
function add_action( ...$args ) {}
function plugin_dir_path( ...$args ) { return __DIR__ . '/'; }
function plugin_dir_url( ...$args ) { return ''; }

$dmsl_test_meta    = array();
$dmsl_test_can     = true;

function update_post_meta( $id, $key, $value ) { $GLOBALS['dmsl_test_meta'][ $id ] = $value; }
function wp_unslash( $value ) { return $value; }
function sanitize_text_field( $value ) { return $value; }
function wp_verify_nonce( $nonce, $action ) { return ( 'good' === $nonce && 'update-nav_menu' === $action ) ? 1 : false; }
function current_user_can( $capability ) { return 'edit_theme_options' === $capability && $GLOBALS['dmsl_test_can']; }

require __DIR__ . '/../disable-menu-self-links.php';

/**
 * Save item 5 from the given stored value and request, return the new value.
 */
function dmsl_test_save( $stored, $post, $can = true ) {
	$GLOBALS['dmsl_test_meta'] = array( 5 => $stored );
	$GLOBALS['dmsl_test_can']  = $can;
	$_POST                     = $post;
	Disable_Menu_Self_Links::get_instance()->save_menu_item_custom_fields( 6, 5 );
	return $GLOBALS['dmsl_test_meta'][5];
}

$checked = array( 'dmsl_enable_self_link' => array( 5 => '1' ) );
$screen  = array( 'update-nav-menu-nonce' => 'good' );

$assertions = array(
	'Menus screen, box checked: stores 0'                  => '0' === dmsl_test_save( '1', $screen + $checked ),
	'Menus screen, box unchecked: stores 1'                => '1' === dmsl_test_save( '0', $screen ),
	'save without the Menus screen form keeps the setting' => '0' === dmsl_test_save( '0', array() ),
	'invalid nonce keeps the setting'                      => '1' === dmsl_test_save( '1', array( 'update-nav-menu-nonce' => 'bad' ) + $checked ),
	'user without edit_theme_options keeps the setting'    => '1' === dmsl_test_save( '1', $screen + $checked, false ),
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
