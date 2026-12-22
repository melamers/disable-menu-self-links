/**
 * Standalone test for assets/frontend.js.
 *
 * Reproduces three defects: a console message for visitors on every blocked
 * click, a blocked space bar (page scroll) on a focused link, and a "load"
 * listener on document, an event that never reaches it.
 *
 * Runs the script against a minimal fake document, so it needs only node.
 *
 * Run with: node tests/test-frontend-js.js
 */

'use strict';

const fs = require( 'fs' );
const path = require( 'path' );
const vm = require( 'vm' );

const source = fs.readFileSync( path.join( __dirname, '..', 'assets', 'frontend.js' ), 'utf8' );

function makeTarget( attributes ) {
	const listeners = {};
	return {
		listeners,
		textContent: 'About',
		getAttribute: ( name ) => ( name in attributes ? attributes[ name ] : null ),
		addEventListener: ( type, fn ) => ( listeners[ type ] = listeners[ type ] || [] ).push( fn ),
		closest( selector ) {
			return 'a[data-dmsl-self-link]' === selector && 'data-dmsl-self-link' in attributes ? this : null;
		},
	};
}

const selfLink = makeTarget( { href: '#dmsl-about', id: 'dmsl-about', 'data-dmsl-self-link': '1' } );
const pageLink = makeTarget( { href: '#contact', id: 'contact' } );
const doc = makeTarget( {} );
doc.readyState = 'complete';
doc.querySelectorAll = () => [ selfLink, pageLink ];

let logged = 0;
const fakeConsole = { log: () => logged++ };
vm.runInNewContext( source, { document: doc, console: fakeConsole, window: { console: fakeConsole } } );

function fire( type, target, props ) {
	const event = Object.assign( { target, prevented: false, preventDefault() { this.prevented = true; } }, props );
	[].concat( doc.listeners[ type ] || [], target.listeners[ type ] || [] ).forEach( ( fn ) => fn( event ) );
	return event.prevented;
}

const assertions = {
	'a click on a changed link is blocked': fire( 'click', selfLink ),
	'a click on a real in-page link goes through': ! fire( 'click', pageLink ),
	'the space bar still scrolls the page': ! fire( 'keydown', selfLink, { key: ' ' } ),
	'nothing is written to the console': 0 === logged,
	'no dead "load" listener on document': ! doc.listeners.load,
};

let failures = 0;
Object.keys( assertions ).forEach( ( label ) => {
	console.log( ( assertions[ label ] ? 'PASS: ' : 'FAIL: ' ) + label );
	failures += assertions[ label ] ? 0 : 1;
} );

if ( failures ) {
	console.log( '\n' + failures + ' assertion(s) failed.' );
	process.exit( 1 );
}
console.log( '\nAll assertions passed.' );
