/**
 * IndustryPress front-end navigation.
 *
 * - Toggle buttons ([data-ip-toggle]) open and close the element whose id they
 *   name: the primary menu on small screens, the mobile menu panel and the
 *   search panels. Escape closes the open panel and returns focus.
 * - Back-to-top link visibility.
 * - Breaking-news ticker loop (only when motion is allowed).
 *
 * No dependencies.
 */
( function () {
	'use strict';

	var toggles = Array.prototype.slice.call( document.querySelectorAll( '[data-ip-toggle]' ) );

	function targetOf( button ) {
		return document.getElementById( button.getAttribute( 'data-ip-toggle' ) );
	}

	function setOpen( button, open, restoreFocus ) {
		var target = targetOf( button );
		if ( ! target ) {
			return;
		}
		button.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
		target.classList.toggle( 'is-open', open );

		if ( open && target.hasAttribute( 'data-ip-focus-first' ) ) {
			var field = target.querySelector( 'input:not([type="hidden"]), button, a[href]' );
			if ( field ) {
				field.focus();
			}
		}
		if ( ! open && restoreFocus ) {
			button.focus();
		}
	}

	function closeOthers( current ) {
		toggles.forEach( function ( button ) {
			if ( button !== current && 'true' === button.getAttribute( 'aria-expanded' ) ) {
				setOpen( button, false, false );
			}
		} );
	}

	toggles.forEach( function ( button ) {
		button.addEventListener( 'click', function () {
			var open = 'true' !== button.getAttribute( 'aria-expanded' );
			if ( open ) {
				closeOthers( button );
			}
			setOpen( button, open, false );
		} );
	} );

	document.addEventListener( 'keydown', function ( event ) {
		if ( 'Escape' !== event.key ) {
			return;
		}
		// Close every open panel. Focus returns to the panel's button when it
		// was inside the panel, on the button, or nowhere in particular.
		var active = document.activeElement;
		toggles.forEach( function ( button ) {
			var target = targetOf( button );
			if ( 'true' !== button.getAttribute( 'aria-expanded' ) || ! target ) {
				return;
			}
			setOpen( button, false, ! active || active === document.body || active === button || target.contains( active ) );
		} );
	} );

	// Clicking outside a search panel closes it.
	document.addEventListener( 'click', function ( event ) {
		toggles.forEach( function ( button ) {
			var target = targetOf( button );
			if ( ! target || ! target.classList.contains( 'ip-search-panel' ) || 'true' !== button.getAttribute( 'aria-expanded' ) ) {
				return;
			}
			if ( ! target.contains( event.target ) && ! button.contains( event.target ) ) {
				setOpen( button, false, false );
			}
		} );
	} );

	// Back to top.
	var backToTop = document.querySelector( '[data-ip-back-to-top]' );
	if ( backToTop ) {
		var ticking = false;
		var update = function () {
			backToTop.classList.toggle( 'is-visible', window.pageYOffset > 600 );
			ticking = false;
		};
		window.addEventListener( 'scroll', function () {
			if ( ! ticking ) {
				ticking = true;
				window.requestAnimationFrame( update );
			}
		}, { passive: true } );
		update();

		backToTop.addEventListener( 'click', function () {
			// Move keyboard focus to the top of the page with the scroll.
			var skip = document.querySelector( '.skip-link' );
			if ( skip ) {
				window.setTimeout( function () {
					skip.focus( { preventScroll: true } );
				}, 0 );
			}
		} );
	}

	// Ticker: duplicate the headlines so the scroll loops without a gap.
	var reduceMotion = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	var noAnimations = document.body.classList.contains( 'ip-no-animations' );

	if ( ! reduceMotion && ! noAnimations ) {
		Array.prototype.forEach.call( document.querySelectorAll( '.ip-ticker' ), function ( ticker ) {
			var list = ticker.querySelector( '.ip-ticker-list' );
			var track = ticker.querySelector( '.ip-ticker-track' );
			if ( ticker.dataset.speed === 'still' || ! list || ! track || list.children.length < 2 || list.scrollWidth <= track.clientWidth * 0.8 ) {
				return;
			}
			var width = list.scrollWidth;
			Array.prototype.slice.call( list.children ).forEach( function ( item ) {
				var copy = item.cloneNode( true );
				copy.setAttribute( 'aria-hidden', 'true' );
				Array.prototype.forEach.call( copy.querySelectorAll( 'a' ), function ( link ) {
					link.setAttribute( 'tabindex', '-1' );
				} );
				list.appendChild( copy );
			} );
			// About 70 pixels per second.
			ticker.style.setProperty( '--ip-ticker-duration', Math.max( 15, Math.round( width / ( { slow: 40, fast: 105 }[ ticker.dataset.speed ] || 70 ) ) ) + 's' );
			ticker.classList.add( 'is-animated' );
		} );
	}
}() );
