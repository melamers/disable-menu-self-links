<?php
/**
 * Standalone test for the plugin header.
 *
 * Run with: php tests/test-plugin-header.php
 */

$source = file_get_contents( __DIR__ . '/../disable-menu-self-links.php' );

/**
 * Read one plugin header value.
 */
function dmsl_test_header( $source, $name ) {
	return preg_match( '/^ \* ' . preg_quote( $name, '/' ) . ':[ \t]*(.+)$/m', $source, $match ) ? trim( $match[1] ) : '';
}

$assertions = array(
	// Without it, WordPress.org can offer an unrelated plugin with this slug as an update.
	'Update URI is false' => 'false' === dmsl_test_header( $source, 'Update URI' ),
	// wp_nav_menu_item_custom_fields, which prints the checkbox, exists since 5.4.0.
	'Requires at least covers the checkbox hook' => version_compare( dmsl_test_header( $source, 'Requires at least' ), '5.4', '>=' ),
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
