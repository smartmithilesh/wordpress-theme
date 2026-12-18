/**
 * IndustryPress "Load more" pagination.
 *
 * The button is an ordinary link to the next page, so it works without
 * JavaScript. With JavaScript the next page is fetched from the same site,
 * its posts are appended to the list and focus moves to the first new post.
 * Any error falls back to following the link.
 */
( function () {
	'use strict';

	if ( ! window.fetch || ! window.DOMParser ) {
		return;
	}

	let observer;
	function observe() {
		if ( ! window.IntersectionObserver ) return;
		if ( observer ) observer.disconnect();
		const target = document.querySelector( '[data-ip-load-more][data-mode="infinite"]' );
		if ( ! target ) return;
		observer = new IntersectionObserver( entries => {
			if ( entries[0].isIntersecting && target.isConnected && ! target.hasAttribute( 'aria-busy' ) ) {
				observer.unobserve( target );
				target.dataset.auto = '1';
				target.click();
			}
		}, { rootMargin: '120px' } );
		observer.observe( target );
	}
	document.addEventListener( 'ip:listing', observe );
	observe();

	document.addEventListener( 'click', function ( event ) {
		var button = event.target.closest ? event.target.closest( '[data-ip-load-more]' ) : null;
		if ( button && button.hasAttribute( 'aria-busy' ) ) event.preventDefault();
		if ( ! button || 'true' === button.getAttribute( 'aria-busy' ) ) {
			return;
		}

		var list = document.querySelector( '[data-ip-posts]' );
		var url = button.getAttribute( 'href' );
		var link = document.createElement( 'a' );
		link.href = url;

		// Only same-origin pages, and only when there is a list to extend.
		if ( ! list || link.origin !== window.location.origin ) {
			return;
		}

		event.preventDefault();

		var automatic = button.dataset.auto === '1';
		delete button.dataset.auto;
		var label = button.textContent;
		button.setAttribute( 'aria-busy', 'true' );
		button.textContent = button.getAttribute( 'data-loading' ) || label;

		window.fetch( url, { credentials: 'same-origin', headers: { 'X-Requested-With': 'IndustryPressLoadMore' } } )
			.then( function ( response ) {
				if ( ! response.ok ) {
					throw new Error( response.status );
				}
				return response.text();
			} )
			.then( function ( html ) {
				if ( ! list.isConnected ) return;
				var doc = new window.DOMParser().parseFromString( html, 'text/html' );
				var incoming = doc.querySelector( '[data-ip-posts]' );
				if ( ! incoming ) {
					throw new Error( 'No posts' );
				}

				var first = null;
				Array.prototype.slice.call( incoming.children ).forEach( function ( item ) {
					var node = document.importNode( item, true );
					list.appendChild( node );
					if ( ! first ) {
						first = node;
					}
				} );

				var next = doc.querySelector( '[data-ip-load-more]' );
				if ( next ) {
					button.setAttribute( 'href', next.getAttribute( 'href' ) );
					button.textContent = label;
					button.removeAttribute( 'aria-busy' );
				} else {
					var wrap = button.closest( '.ip-load-more-wrap' ) || button;
					wrap.parentNode.removeChild( wrap );
				}

				if ( next ) observe();
				if ( first && ! automatic ) {
					var focusable = first.querySelector( '.ip-card-title a, a[href]' );
					if ( focusable ) {
						focusable.focus();
					}
				}
			} )
			.catch( function () {
				if ( ! button.isConnected ) return;
				if ( automatic ) {
					button.textContent = label;
					button.removeAttribute( 'aria-busy' );
					return;
				}
				window.location.href = url;
			} );
	} );
}() );
