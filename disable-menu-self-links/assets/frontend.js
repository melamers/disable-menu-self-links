/**
 * Frontend JavaScript for Disable Menu Self Links
 *
 * Provides JavaScript-based preventDefault as backup protection
 *
 * @package Disable_Menu_Self_Links
 * @since   1.0
 */

(function() {
	'use strict';

	/**
	 * Prevent default behavior on self-referencing menu links.
	 *
	 * This is a backup protection layer in addition to:
	 * - Self-referencing hrefs (#slug)
	 * - CSS pointer-events: none
	 *
	 * The plugin's PHP marks the links it changed with data-dmsl-self-link.
	 * One listener on document also covers menus added after page load. Enter
	 * on a focused link fires a click, so the keyboard needs no listener.
	 */
	document.addEventListener('click', function(e) {
		if (e.target.closest && e.target.closest('a[data-dmsl-self-link]')) {
			e.preventDefault();
		}
	}, true);
})();
