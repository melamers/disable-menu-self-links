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
