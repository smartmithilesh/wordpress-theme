/**
 * IndustryPress sticky header.
 *
 * Loaded only when Header Builder › Sticky header is on. Mode "header" pins
 * the whole header; mode "nav" pins the navigation row (or the mobile bar on
 * phones). A spacer keeps the page from jumping when the element is pinned.
 * With "Hide while scrolling down" the pinned element slides away on the way
 * down and returns on the way up.
 *
 * Exposes the pinned height as the --ip-sticky-offset custom property, used
 * by the sticky sidebar and heading anchors.
 */
( function () {
	'use strict';

	var header = document.getElementById( 'masthead' );
	if ( ! header || ! header.hasAttribute( 'data-sticky' ) ) {
		return;
	}

	var mode = header.getAttribute( 'data-sticky' );
	var hideOnScroll = 'scroll_up' === header.getAttribute( 'data-sticky-behavior' );
	var root = document.documentElement;
	var target = null;
	var spacer = null;
	var start = 0;
	var height = 0;
	var stuck = false;
	var hidden = false;
	var lastY = window.pageYOffset;
	var ticking = false;

	function isVisible( el ) {
		return !! el && el.getClientRects().length > 0;
	}

	function pickTarget() {
		if ( 'nav' !== mode ) {
			return header;
		}
		var candidates = [ header.querySelector( '.ip-header-row--bottom' ), header.querySelector( '.ip-mobile-header' ) ];
		for ( var i = 0; i < candidates.length; i++ ) {
			if ( isVisible( candidates[ i ] ) ) {
				return candidates[ i ];
			}
		}
		return null;
	}

	function adminOffset() {
		var value = parseFloat( window.getComputedStyle( document.body ).getPropertyValue( '--ip-admin-offset' ) );
		return isNaN( value ) ? 0 : value;
	}

	function stuckClass() {
		return target === header ? 'is-stuck' : 'is-stuck-row';
	}

	function updateOffset() {
		var offset = stuck && ! hidden && target ? target.offsetHeight : 0;
		root.style.setProperty( '--ip-sticky-offset', offset + 'px' );
	}

	function setHidden( on ) {
		if ( on === hidden ) {
			return;
		}
		hidden = on;
		target.classList.toggle( 'is-hidden', on );
		updateOffset();
	}

	function setStuck( on ) {
		if ( on === stuck ) {
			return;
		}
		stuck = on;
		spacer.style.height = on ? height + 'px' : '';
		target.classList.toggle( stuckClass(), on );
		if ( ! on ) {
			setHidden( false );
		}
		updateOffset();
	}

	function measure() {
		if ( target ) {
			setStuck( false );
		}
		var next = pickTarget();
		if ( next !== target ) {
			if ( spacer && spacer.parentNode ) {
				spacer.parentNode.removeChild( spacer );
			}
			spacer = null;
			target = next;
		}
		if ( ! target ) {
			return;
		}
		if ( ! spacer ) {
			spacer = document.createElement( 'div' );
			spacer.className = 'ip-sticky-spacer';
			spacer.setAttribute( 'aria-hidden', 'true' );
			target.parentNode.insertBefore( spacer, target );
		}
		height = target.offsetHeight;
		start = target.getBoundingClientRect().top + window.pageYOffset - adminOffset();
	}

	function update() {
		ticking = false;
		if ( ! target ) {
			return;
		}
		var y = window.pageYOffset;
		setStuck( y > Math.max( 0, start ) );

		if ( stuck && hideOnScroll ) {
			if ( y > lastY + 4 && y > start + height * 2 ) {
				// Keep it visible while focus is inside (keyboard users).
				if ( ! target.contains( document.activeElement ) ) {
					setHidden( true );
				}
			} else if ( y < lastY - 4 ) {
				setHidden( false );
			}
		}
		lastY = y;
	}

	function requestUpdate() {
		if ( ! ticking ) {
			ticking = true;
			window.requestAnimationFrame( update );
		}
	}

	var resizeTimer;
	window.addEventListener( 'scroll', requestUpdate, { passive: true } );
	window.addEventListener( 'resize', function () {
		window.clearTimeout( resizeTimer );
		resizeTimer = window.setTimeout( function () {
			measure();
			update();
		}, 150 );
	} );

	header.addEventListener( 'focusin', function () {
		if ( hidden ) {
			setHidden( false );
		}
	} );

	root.classList.add( 'ip-sticky-js' );
	measure();
	update();
}() );
