/**
 * Explain mode: badges beside each planted mistake, a pop-up for each one,
 * and a panel that lists them all. Not part of the mistakes.
 *
 * In the fixed build every entry in explain/mistakes.json also says what the
 * merchant sees now and links to the fix commit, and explain mode turns into
 * a "what changed" view: green numbers on each fix, the before and the now
 * side by side.
 *
 * Every string is set with textContent, and every link comes from
 * explain/mistakes.json, so nothing here writes raw HTML.
 */
( function () {
	'use strict';

	var data = window.shoutboxExplain;
	if ( ! data || ! data.mistakes || ! data.mistakes.length ) {
		return;
	}

	var mistakes = data.mistakes;
	var ctx = data.context || {};
	var fixedBuild = mistakes.every( function ( m ) {
		return !! m.now;
	} );
	var word = fixedBuild ? 'Fix' : 'Mistake';
	var byN = {};
	mistakes.forEach( function ( m ) {
		byN[ m.n ] = m;
	} );

	var STORE_KEY = 'shoutbox-explain-badges';
	var popover = null;
	var panel = null;
	var lastFocus = null;
	var currentN = 0;
	var dragged = false;
	var lit = [];

	function el( tag, className, text ) {
		var node = document.createElement( tag );
		if ( className ) {
			node.className = className;
		}
		if ( text ) {
			node.textContent = text;
		}
		return node;
	}

	function safeUrl( url ) {
		return /^https?:\/\//.test( url ) ? url : '#';
	}

	function badgesOn() {
		try {
			return window.localStorage.getItem( STORE_KEY ) !== '0';
		} catch ( e ) {
			return true;
		}
	}

	function setBadges( on ) {
		document.documentElement.classList.toggle( 'sbx-off', ! on );
		try {
			window.localStorage.setItem( STORE_KEY, on ? '1' : '0' );
		} catch ( e ) {}
	}

	/* ---------- Badges ---------- */

	function badge( n, label ) {
		var m = byN[ n ];
		var b = el( 'button', 'sbx-badge' );
		b.type = 'button';
		b.dataset.sbx = n;
		b.setAttribute( 'aria-label', word + ' ' + n + ': ' + ( fixedBuild ? m.fixedShort + '. What changed.' : m.title + '. Explain.' ) );
		b.appendChild( el( 'span', 'sbx-badge-num', String( n ) ) );
		if ( label ) {
			b.appendChild( el( 'span', 'sbx-badge-label', label ) );
		}
		b.addEventListener( 'click', function ( e ) {
			e.preventDefault();
			e.stopPropagation();
			openPopover( n, b );
		} );
		return b;
	}

	function place( target, node, where ) {
		if ( where === 'before' ) {
			target.parentNode.insertBefore( node, target );
		} else if ( where === 'after' ) {
			target.parentNode.insertBefore( node, target.nextSibling );
		} else if ( where === 'prepend' ) {
			target.insertBefore( node, target.firstChild );
		} else {
			target.appendChild( node );
		}
	}

	// closest: outline that ancestor instead of the match. inside: put the
	// badge in that descendant of the outlined element.
	function mark( n, selector, where, closest, inside ) {
		document.querySelectorAll( selector ).forEach( function ( found ) {
			var target = closest ? found.closest( closest ) : found;
			var spot = target && inside ? target.querySelector( inside ) : target;
			if ( spot && ! spot.querySelector( ':scope > .sbx-badge[data-sbx="' + n + '"]' ) ) {
				var b = badge( n, fixedBuild ? byN[ n ].fixedShort : byN[ n ].short );
				b.sbxTarget = target;
				place( spot, b, where );
			}
		} );
	}

	// A boxed note for a mistake that has nothing on screen to point at.
	function callout( n, text, target, where ) {
		if ( ! target ) {
			return;
		}
		var box = el( 'div', 'sbx-callout' );
		var b = badge( n );
		b.sbxTarget = box;
		box.appendChild( b );
		box.appendChild( el( 'span', 'sbx-callout-text', text ) );
		place( target, box, where || 'prepend' );
	}

	function markAdmin() {
		var params = new URLSearchParams( window.location.search );
		var screen = ctx.screen || '';

		// 1: the Plugins row has no "Requires: WooCommerce" line.
		mark( 1, 'tr[data-plugin$="/shoutbox-for-woo.php"] .plugin-version-author-uri', 'after' );

		// 2: WooCommerce's Features screen doesn't list Shoutbox at all.
		if ( screen === 'woocommerce_page_wc-settings' && params.get( 'tab' ) === 'advanced' && params.get( 'section' ) === 'features' ) {
			callout( 2, 'Shoutbox is not listed on this screen. It never told WooCommerce whether it works with HPOS.', document.querySelector( '#wpbody-content .wrap' ) || document.getElementById( 'wpbody-content' ) );
		}

		// 3: the top-level menu.
		mark( 3, '#toplevel_page_shoutbox > a .wp-menu-name', 'append' );

		// 4: settings on the plugin's own page.
		mark( 4, '.sb-admin form[action="options.php"]', 'before' );

		// 5: the redirect target and the notice that won't close.
		if ( screen.indexOf( 'shoutbox-welcome' ) !== -1 ) {
			mark( 5, '#wpbody-content .wrap > h1', 'append' );
		}
		mark( 5, '.notice a.button[href*="page=shoutbox-welcome"]', 'prepend', 'p' );

		// 6: licensing and upsells.
		mark( 6, '.notice a[href*="page=shoutbox-licence"]', 'prepend', 'p' );
		mark( 6, 'a[href^="https://example.com/shoutbox-pro"]', 'after' );
		if ( screen.indexOf( 'shoutbox-licence' ) !== -1 ) {
			mark( 6, '#wpbody-content .wrap > h1', 'append' );
		}

		// 12: the rating request on activation.
		mark( 12, '.shoutbox-rating a.button', 'prepend', 'p' );

		// 13: the guilt-trip decline link under the upgrade button.
		mark( 13, '.shoutbox-guilt', 'after' );

		// 7: the branded header.
		mark( 7, '.sb-heading h1', 'append' );

		// 10: the Plugins row with no Settings or Docs link.
		mark( 10, 'tr[data-plugin$="/shoutbox-for-woo.php"] .row-actions', 'append' );

		// 14: the settings section with a third name.
		mark( 14, '.sb-admin form[action="options.php"] h2', 'append' );

		// 15: the setting with no guidance.
		mark( 15, '.sb-admin input[name="shoutbox_show_on"]', 'append', 'tr', 'th' );

		// 9: the setting that does nothing.
		mark( 9, '.sb-admin input[name="shoutbox_dismissible"]', 'append', 'tr', 'th' );
	}

	function markFirst( n, selector, where ) {
		var found = document.querySelector( selector );
		if ( found && ! found.querySelector( ':scope > .sbx-badge[data-sbx="' + n + '"]' ) ) {
			var b = badge( n, byN[ n ].fixedShort );
			b.sbxTarget = found;
			place( found, b, where );
		}
	}

	// The fixed build: mark where each fix shows. Fixes that removed something
	// get a boxed note where it used to be.
	function markFixedAdmin() {
		var params = new URLSearchParams( window.location.search );
		var screen = ctx.screen || '';
		var row = 'tr[data-plugin$="/shoutbox-for-woo.php"]';
		var shoutboxTab = screen === 'woocommerce_page_wc-settings' && params.get( 'tab' ) === 'shoutbox';

		mark( 1, row + ' .requires', 'append' );
		mark( 10, row + ' .row-actions', 'append' );
		if ( screen === 'plugins' ) {
			callout( 5, 'Activating Shoutbox leaves you here: no redirect, no welcome page, no setup notice.', document.querySelector( '#wpbody-content .wrap' ) );
		}

		if ( screen === 'woocommerce_page_wc-settings' && params.get( 'tab' ) === 'advanced' && params.get( 'section' ) === 'features' ) {
			callout( 2, 'Shoutbox declares that it works with HPOS, so WooCommerce has no warning about it on this screen.', document.querySelector( '#wpbody-content .wrap' ) || document.getElementById( 'wpbody-content' ) );
		}

		mark( 3, '#toplevel_page_woocommerce > a .wp-menu-name', 'append' );
		mark( 4, 'a.nav-tab[href*="tab=shoutbox"]', 'append' );

		if ( shoutboxTab ) {
			markFirst( 14, '#mainform h2', 'append' );
			mark( 9, '#shoutbox_dismissible', 'append', 'tr', 'th' );
			mark( 15, '#shoutbox_show_on_home', 'append', 'tr', 'th' );
			mark( 7, '#mainform p.submit .woocommerce-save-button', 'after' );
			var submit = document.querySelector( '#mainform p.submit' );
			if ( document.querySelector( '.shoutbox-review-request' ) ) {
				mark( 12, '.shoutbox-review-request a.button-primary', 'prepend', 'p' );
			} else {
				callout( 12, 'No rating prompt yet. The review request waits until the banner has been live for two weeks, then appears on this tab once.', submit, 'before' );
			}
			callout( 6, 'No upgrade box, licence notice or "Get Pro" link under the settings.', submit, 'before' );
			callout( 13, 'The guilt-trip decline link became a plain "Dismiss" first; then fix 6 removed the whole box.', submit, 'before' );
		}
	}

	function markFixedFront() {
		mark( 8, '.shoutbox-banner', 'append' );
		mark( 11, '.shoutbox-banner', 'append' );
		mark( 9, '.shoutbox-close', 'before' );
	}

	function markFront() {
		var blockPage = ( ctx.isCart && ctx.cartBlock ) || ( ctx.isCheckout && ctx.checkoutBlock );
		if ( blockPage ) {
			var block = document.querySelector( '.wp-block-woocommerce-cart, .wp-block-woocommerce-checkout' );
			var target = block || document.querySelector( 'main' ) || document.body;
			var box = el( 'div', 'sbx-missing' );
			var b8 = badge( 8 );
			b8.sbxTarget = box;
			box.appendChild( b8 );
			box.appendChild( el( 'span', 'sbx-callout-text', 'The Shoutbox banner should be here. The block ' + ( ctx.isCart ? 'cart' : 'checkout' ) + ' never runs the hook it uses.' ) );
			place( target, box, block ? 'before' : 'prepend' );
			return;
		}
		mark( 11, '.shoutbox-credit', 'after' );
		mark( 8, '.shoutbox-banner', 'append' );
	}

	/* ---------- Pop-up ---------- */

	function section( parent, heading, text ) {
		parent.appendChild( el( 'h3', 'sbx-pop-h', heading ) );
		parent.appendChild( el( 'p', 'sbx-pop-p', text ) );
	}

	function onThisPage( m ) {
		var url = m.showUrl.split( '#' )[ 0 ];
		return url === window.location.href.split( '#' )[ 0 ];
	}

	function buildPopover() {
		popover = el( 'div', 'sbx-pop' );
		popover.setAttribute( 'role', 'dialog' );
		popover.setAttribute( 'aria-modal', 'false' );
		popover.setAttribute( 'aria-labelledby', 'sbx-pop-title' );
		popover.hidden = true;
		// Clicks inside rebuild the pop-up, so they must not count as outside clicks.
		popover.addEventListener( 'click', function ( e ) {
			e.stopPropagation();
		} );
		document.body.appendChild( popover );

		document.addEventListener( 'keydown', function ( e ) {
			if ( e.key === 'Escape' ) {
				if ( popover && ! popover.hidden ) {
					closePopover();
				} else if ( panel && ! panel.hidden ) {
					togglePanel( false );
				}
			}
		} );
		// Only a click that starts outside closes the pop-up, so selecting text
		// or dragging it and letting go elsewhere leaves it open.
		var downInside = false;
		document.addEventListener( 'pointerdown', function ( e ) {
			downInside = !! ( popover && popover.contains( e.target ) );
		}, true );
		document.addEventListener( 'click', function ( e ) {
			if ( downInside ) {
				downInside = false;
				return;
			}
			if ( popover && ! popover.hidden && ! popover.contains( e.target ) && ! e.target.closest( '.sbx-badge, .sbx-panel' ) ) {
				closePopover();
			}
		} );
		// Follow the thing being explained when the page scrolls or resizes,
		// unless the pop-up has been dragged somewhere else.
		function follow() {
			if ( popover && ! popover.hidden && ! dragged ) {
				position( findAnchor( currentN ) );
			}
		}
		window.addEventListener( 'resize', follow );
		window.addEventListener( 'scroll', follow, { passive: true, capture: true } );
		// wp-admin settles its layout after load (the menu folds on narrow
		// screens, notices move), so follow layout changes too.
		window.addEventListener( 'load', follow );
		if ( window.ResizeObserver ) {
			new window.ResizeObserver( follow ).observe( document.body );
		}
	}

	function findAnchor( n ) {
		return document.querySelector( '.sbx-badge[data-sbx="' + n + '"]:not(.sbx-panel .sbx-badge)' );
	}

	function openPopover( n, anchor ) {
		var m = byN[ n ];
		if ( ! m ) {
			return;
		}
		if ( ! popover ) {
			buildPopover();
		}
		if ( popover.hidden ) {
			lastFocus = document.activeElement;
		}
		currentN = n;
		popover.textContent = '';

		var head = el( 'div', 'sbx-pop-head' );
		head.appendChild( el( 'span', 'sbx-pop-kicker', word + ' ' + n + ' of ' + mistakes.length + ( m.group === 'blocker' ? ' · blocker' : ' · plugin UX' ) ) );
		var close = el( 'button', 'sbx-pop-close', '×' );
		close.type = 'button';
		close.setAttribute( 'aria-label', 'Close' );
		close.addEventListener( 'click', closePopover );
		head.appendChild( close );
		head.title = 'Drag to move';
		makeDraggable( head );
		popover.appendChild( head );

		var title = el( 'h2', 'sbx-pop-title', m.title );
		title.id = 'sbx-pop-title';
		title.classList.add( 'sbx-drag' );
		makeDraggable( title );
		popover.appendChild( title );

		var body = el( 'div', 'sbx-pop-body' );
		if ( fixedBuild ) {
			section( body, 'Before', m.sees );
			section( body, 'Now', m.now );
			section( body, 'Why it matters', m.why );
		} else {
			section( body, 'What the merchant sees', m.sees );
			section( body, 'Why it is a problem', m.why );
			section( body, 'What a good extension does', m.good );
		}

		var ruleHeading = fixedBuild ? 'The guideline' : 'The rule it breaks';
		if ( m.rules.length > 1 ) {
			ruleHeading = fixedBuild ? 'The guidelines' : 'The rules it breaks';
		}
		if ( ! m.rules.length ) {
			section( body, ruleHeading, 'No public guideline page covers this yet. Marketplace reviewers flag it as review practice.' );
		} else {
			body.appendChild( el( 'h3', 'sbx-pop-h', ruleHeading ) );
		}
		var list = el( 'ul', 'sbx-pop-rules' );
		m.rules.forEach( function ( r ) {
			var li = el( 'li' );
			var a = el( 'a', '', r.label );
			a.href = safeUrl( r.url );
			a.target = '_blank';
			a.rel = 'noopener';
			a.appendChild( el( 'span', 'screen-reader-text', ' (opens in a new tab)' ) );
			li.appendChild( a );
			list.appendChild( li );
		} );
		if ( m.rules.length ) {
			body.appendChild( list );
		}
		body.appendChild( el( 'p', 'sbx-pop-code', 'In the code: ' + m.code ) );
		if ( fixedBuild && m.commit ) {
			var commit = el( 'p', 'sbx-pop-code' );
			var ca = el( 'a', '', 'See the fix commit' );
			ca.href = safeUrl( m.commit );
			ca.target = '_blank';
			ca.rel = 'noopener';
			ca.appendChild( el( 'span', 'screen-reader-text', ' (opens in a new tab)' ) );
			commit.appendChild( ca );
			body.appendChild( commit );
		}
		popover.appendChild( body );

		var foot = el( 'div', 'sbx-pop-foot' );
		var prev = el( 'button', 'button', 'Previous' );
		prev.type = 'button';
		prev.disabled = n <= 1;
		prev.addEventListener( 'click', function () {
			go( n - 1 );
		} );
		var next = el( 'button', 'button button-primary', fixedBuild ? 'Next fix' : 'Next mistake' );
		next.type = 'button';
		next.disabled = n >= mistakes.length;
		next.addEventListener( 'click', function () {
			go( n + 1 );
		} );
		foot.appendChild( prev );
		if ( ! onThisPage( m ) ) {
			var show = el( 'a', 'button', 'Show me' );
			show.href = m.showUrl;
			foot.appendChild( show );
		}
		foot.appendChild( next );
		popover.appendChild( foot );

		popover.hidden = false;
		highlight( n );
		if ( ! dragged ) {
			position( anchor );
		}
		close.focus( { preventScroll: true } );
	}

	// Next and Previous stay on this page when the mistake is here, and
	// otherwise go to the page where it shows.
	function go( n ) {
		var m = byN[ n ];
		if ( ! m ) {
			return;
		}
		var anchor = findAnchor( n );
		if ( anchor ) {
			anchor.scrollIntoView( { block: 'center' } );
			openPopover( n, anchor );
		} else if ( onThisPage( m ) ) {
			openPopover( n, null );
		} else {
			window.location.href = m.showUrl;
		}
	}

	// Put the pop-up beside the thing it explains, never on top of it: try the
	// right and left, then below and above (shortening the pop-up to fit if
	// needed), and only then fall back to the far side of the screen.
	function position( anchor ) {
		popover.classList.remove( 'sbx-pop-center' );
		popover.style.top = '';
		popover.style.left = '';
		popover.style.maxHeight = '';
		if ( ! anchor || window.innerWidth < 600 ) {
			popover.classList.add( 'sbx-pop-center' );
			return;
		}
		var vw = document.documentElement.clientWidth;
		var vh = window.innerHeight;
		var w = popover.offsetWidth;
		var h = popover.offsetHeight;
		var m = 8;
		var gap = 14;
		var minH = Math.min( h, 280 );

		// The area to keep clear: the badge plus the element it marks.
		var k = anchor.getBoundingClientRect();
		var target = anchor.sbxTarget;
		if ( target ) {
			var t = target.getBoundingClientRect();
			if ( t.height < vh * 0.6 ) {
				k = {
					left: Math.min( k.left, t.left ),
					top: Math.min( k.top, t.top ),
					right: Math.max( k.right, t.right ),
					bottom: Math.max( k.bottom, t.bottom ),
				};
			}
		}

		function clampTop( top ) {
			return Math.max( m, Math.min( top, vh - h - m ) );
		}
		function clampLeft( left ) {
			return Math.max( m, Math.min( left, vw - w - m ) );
		}

		var spot = null;
		var below = vh - k.bottom - gap - m;
		var above = k.top - gap - m;
		if ( k.right + gap + w <= vw - m ) {
			spot = { left: k.right + gap, top: clampTop( k.top - 20 ) };
		} else if ( k.left - gap - w >= m ) {
			spot = { left: k.left - gap - w, top: clampTop( k.top - 20 ) };
		} else if ( below >= minH ) {
			spot = { left: clampLeft( k.right - w ), top: k.bottom + gap, maxH: below };
		} else if ( above >= minH ) {
			var ah = Math.min( h, above );
			spot = { left: clampLeft( k.right - w ), top: k.top - gap - ah, maxH: above };
		} else {
			var mid = ( k.left + k.right ) / 2;
			spot = { left: mid < vw / 2 ? vw - w - m : m, top: clampTop( k.top - 20 ) };
		}
		if ( spot.maxH && spot.maxH < h ) {
			popover.style.maxHeight = spot.maxH + 'px';
		}
		popover.style.top = spot.top + 'px';
		popover.style.left = spot.left + 'px';
	}

	// While a pop-up is open, light up every place that mistake shows and dim
	// the badges of the others, so one mistake has the page's attention.
	function highlight( n ) {
		lit.forEach( function ( node ) {
			node.classList.remove( 'sbx-lit', 'sbx-current' );
		} );
		lit = [];
		document.documentElement.classList.toggle( 'sbx-focus', !! n );
		if ( ! n ) {
			return;
		}
		document.querySelectorAll( '.sbx-badge[data-sbx="' + n + '"]' ).forEach( function ( b ) {
			if ( b.closest( '.sbx-panel' ) ) {
				return;
			}
			b.classList.add( 'sbx-current' );
			lit.push( b );
			var box = b.closest( '.sbx-callout, .sbx-missing' );
			if ( box ) {
				box.classList.add( 'sbx-current' );
				lit.push( box );
			}
			var target = b.sbxTarget;
			if ( target && target !== box ) {
				target = target.closest( '#adminmenu li.menu-top' ) || target;
				target.classList.add( 'sbx-lit' );
				lit.push( target );
			}
		} );
	}

	// Drag the pop-up by its top strip. It stays where it is dropped until it
	// is closed, including while you step through the mistakes.
	function makeDraggable( handle ) {
		handle.addEventListener( 'pointerdown', function ( e ) {
			if ( e.button !== 0 || e.target.closest( 'button' ) ) {
				return;
			}
			e.preventDefault();
			var r = popover.getBoundingClientRect();
			var dx = e.clientX - r.left;
			var dy = e.clientY - r.top;
			popover.classList.remove( 'sbx-pop-center' );
			popover.style.left = r.left + 'px';
			popover.style.top = r.top + 'px';
			popover.classList.add( 'sbx-dragging' );
			handle.setPointerCapture( e.pointerId );

			function move( ev ) {
				dragged = true;
				var vw = document.documentElement.clientWidth;
				var left = Math.max( 0, Math.min( ev.clientX - dx, vw - 60 ) );
				var top = Math.max( 0, Math.min( ev.clientY - dy, window.innerHeight - 40 ) );
				popover.style.left = left + 'px';
				popover.style.top = top + 'px';
			}
			function up() {
				popover.classList.remove( 'sbx-dragging' );
				handle.removeEventListener( 'pointermove', move );
				handle.removeEventListener( 'pointerup', up );
				handle.removeEventListener( 'pointercancel', up );
			}
			handle.addEventListener( 'pointermove', move );
			handle.addEventListener( 'pointerup', up );
			handle.addEventListener( 'pointercancel', up );
		} );
	}

	function closePopover() {
		if ( ! popover || popover.hidden ) {
			return;
		}
		popover.hidden = true;
		currentN = 0;
		dragged = false;
		highlight( 0 );
		if ( lastFocus && lastFocus.focus ) {
			lastFocus.focus( { preventScroll: true } );
		}
	}

	/* ---------- Panel ---------- */

	function buildPanel() {
		panel = el( 'aside', 'sbx-panel' );
		panel.setAttribute( 'aria-label', 'Explain mode' );
		panel.hidden = true;

		var head = el( 'div', 'sbx-panel-head' );
		head.appendChild( el( 'h2', 'sbx-panel-title', fixedBuild ? 'What changed in Shoutbox' : 'What is wrong with Shoutbox' ) );
		var close = el( 'button', 'sbx-pop-close', '×' );
		close.type = 'button';
		close.setAttribute( 'aria-label', 'Close' );
		close.addEventListener( 'click', function () {
			togglePanel( false );
		} );
		head.appendChild( close );
		panel.appendChild( head );

		var blockers = mistakes.filter( function ( m ) {
			return m.group === 'blocker';
		} ).length;
		panel.appendChild( el( 'p', 'sbx-panel-intro', fixedBuild ?
			'This is the fixed build. Each of the ' + mistakes.length + ' mistakes in the bad build is fixed in its own commit: ' + blockers + ' that stopped a Woo Marketplace review, and ' + ( mistakes.length - blockers ) + ' plugin UX problems. Green numbers mark where each fix shows. Click a number to see what changed and why.' :
			'This plugin makes ' + mistakes.length + ' mistakes on purpose: ' + blockers + ' that stop a Woo Marketplace review, and ' + ( mistakes.length - blockers ) + ' plugin UX problems reviewers flag too. Red numbers mark each one on the page. Click a number to see why it is a problem and which guideline it breaks.' ) );

		var toggleWrap = el( 'label', 'sbx-panel-toggle' );
		var toggle = el( 'input' );
		toggle.type = 'checkbox';
		toggle.checked = badgesOn();
		toggle.addEventListener( 'change', function () {
			setBadges( toggle.checked );
		} );
		toggleWrap.appendChild( toggle );
		toggleWrap.appendChild( document.createTextNode( fixedBuild ? ' Show the green numbers on the page' : ' Show the red numbers on the page' ) );
		panel.appendChild( toggleWrap );

		var list = el( 'ol', 'sbx-panel-list' );
		var lastGroup = '';
		mistakes.forEach( function ( m ) {
			if ( m.group !== lastGroup ) {
				lastGroup = m.group;
				if ( fixedBuild ) {
					list.appendChild( el( 'li', 'sbx-panel-group', m.group === 'blocker' ? 'Blockers: fixed, so they no longer stop approval' : 'Plugin UX: fixed too' ) );
				} else {
					list.appendChild( el( 'li', 'sbx-panel-group', m.group === 'blocker' ? 'Blockers: these stop approval' : 'Plugin UX: reviewers flag these too' ) );
				}
			}
			var li = el( 'li', 'sbx-panel-item' );
			var b = badge( m.n );
			b.addEventListener( 'click', function () {
				togglePanel( false );
			} );
			li.appendChild( b );
			var text = el( 'div', 'sbx-panel-text' );
			text.appendChild( el( 'strong', '', m.title ) );
			if ( fixedBuild ) {
				text.appendChild( el( 'span', 'sbx-panel-now', m.fixedShort ) );
			}
			var actions = el( 'div', 'sbx-panel-actions' );
			var explain = el( 'button', 'button-link', 'Explain' );
			explain.type = 'button';
			explain.addEventListener( 'click', function () {
				togglePanel( false );
				go( m.n );
			} );
			actions.appendChild( explain );
			if ( ! onThisPage( m ) ) {
				var show = el( 'a', '', 'Show me' );
				show.href = m.showUrl;
				actions.appendChild( show );
			}
			text.appendChild( actions );
			li.appendChild( text );
			list.appendChild( li );
		} );
		panel.appendChild( list );

		panel.appendChild( el( 'p', 'sbx-panel-note', fixedBuild ?
			'Explain mode is a teaching layer, not part of the plugin. It lives in the explain/ folder. To see the mistakes themselves, open the bad build, tagged v1.2.0-bad.' :
			'Explain mode is a teaching layer, not one of the mistakes. It lives in the explain/ folder.' ) );
		document.body.appendChild( panel );
	}

	function togglePanel( open ) {
		if ( ! panel ) {
			buildPanel();
		}
		panel.hidden = ! open;
		if ( open ) {
			closePopover();
			panel.querySelector( '.sbx-pop-close' ).focus();
		}
	}

	/* ---------- Start ---------- */

	function start() {
		setBadges( badgesOn() );
		document.documentElement.classList.toggle( 'sbx-fixed-build', fixedBuild );
		if ( ctx.area === 'front' ) {
			( fixedBuild ? markFixedFront : markFront )();
		} else {
			( fixedBuild ? markFixedAdmin : markAdmin )();
		}

		var barLink = document.querySelector( '#wp-admin-bar-shoutbox-explain > a' );
		if ( barLink ) {
			barLink.addEventListener( 'click', function ( e ) {
				e.preventDefault();
				togglePanel( ! panel || panel.hidden );
			} );
		}

		openFromHash();
		window.addEventListener( 'hashchange', openFromHash );
	}

	// #shoutbox-explain opens the list; #shoutbox-explain-4 opens mistake 4.
	function openFromHash() {
		var match = /^#shoutbox-explain(?:-(\d+))?$/.exec( window.location.hash );
		if ( match ) {
			if ( match[ 1 ] ) {
				var n = parseInt( match[ 1 ], 10 );
				var anchor = findAnchor( n );
				if ( anchor ) {
					anchor.scrollIntoView( { block: 'center' } );
				}
				openPopover( n, anchor );
			} else {
				togglePanel( true );
			}
		}
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', start );
	} else {
		start();
	}
}() );
