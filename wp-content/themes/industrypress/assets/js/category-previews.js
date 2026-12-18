/* global industrypressPreviews */
( function ( settings ) {
	'use strict';

	const desktop = window.matchMedia( '(min-width: 1025px)' );
	const cache = new Map();
	let active;
	let timer;

	function load( category ) {
		if ( ! cache.has( category ) ) {
			const url = new URL( settings.url, document.baseURI );
			url.searchParams.set( 'action', 'industrypress_category_preview' );
			url.searchParams.set( 'category', category );
			const request = fetch( url )
				.then( response => response.json() )
				.then( result => {
					if ( ! result.success || typeof result.data !== 'string' ) {
						throw new Error( 'Invalid category preview' );
					}
					return result.data;
				} )
				.catch( error => {
					cache.delete( category );
					throw error;
				} );
			cache.set( category, request );
		}
		return cache.get( category );
	}

	function close() {
		clearTimeout( timer );
		if ( active ) {
			active.panel.hidden = true;
			active.button.setAttribute( 'aria-expanded', 'false' );
			active = null;
		}
	}

	function position( entry ) {
		const box = entry.item.getBoundingClientRect();
		const width = entry.panel.offsetWidth;
		const viewport = document.documentElement.clientWidth;
		const x = document.body.classList.contains( 'ip-wide-previews' ) ? ( viewport - width ) / 2 :
			Math.max( 12, Math.min( box.left, viewport - width - 12 ) );
		entry.panel.style.left = ( x - box.left ) + 'px';
		entry.panel.style.maxHeight = Math.max( 120, window.innerHeight - box.bottom - 12 ) + 'px';
	}

	async function open( entry ) {
		close();
		if ( ! desktop.matches ) {
			return;
		}
		active = entry;
		const { button, panel, link } = entry;
		button.setAttribute( 'aria-expanded', 'true' );
		panel.hidden = false;
		panel.textContent = settings.loading;
		position( entry );
		try {
			const html = await load( link.dataset.ipCategory );
			if ( active === entry ) {
				// Only the theme's escaped, server-rendered preview markup.
				panel.innerHTML = html;
				position( entry );
			}
		} catch ( error ) {
			if ( active === entry ) {
				panel.textContent = settings.error;
			}
		}
	}

	document.querySelectorAll( '#primary-menu > li > a[data-ip-category]' ).forEach( ( link, index ) => {
		const item = link.parentElement;
		const button = document.createElement( 'button' );
		const panel = document.createElement( 'div' );
		const entry = { link, item, panel, button };
		panel.id = 'ip-preview-' + index;
		panel.className = 'ip-category-preview';
		panel.hidden = true;
		panel.setAttribute( 'aria-label', link.dataset.ipPreviewLabel );
		panel.setAttribute( 'role', 'region' );
		button.type = 'button';
		button.className = 'ip-preview-toggle';
		button.setAttribute( 'aria-label', link.dataset.ipPreviewLabel );
		button.setAttribute( 'aria-expanded', 'false' );
		button.setAttribute( 'aria-controls', panel.id );
		item.classList.add( 'ip-has-preview' );
		item.append( button, panel );

		item.addEventListener( 'pointerenter', event => {
			if ( ! desktop.matches || event.pointerType === 'touch' ) {
				return;
			}
			clearTimeout( timer );
			if ( active !== entry ) {
				close();
				timer = setTimeout( () => open( entry ), 150 );
			}
		} );
		item.addEventListener( 'pointerleave', () => {
			clearTimeout( timer );
			if ( active === entry && ! item.contains( document.activeElement ) ) {
				timer = setTimeout( close, 160 );
			}
		} );
		button.addEventListener( 'click', () => active === entry ? close() : open( entry ) );
		item.addEventListener( 'keydown', event => {
			if ( event.key === 'ArrowDown' && desktop.matches && ! panel.contains( event.target ) ) {
				event.preventDefault();
				button.focus();
				if ( active !== entry ) {
					open( entry );
				}
			}
		} );
		item.addEventListener( 'focusout', event => {
			if ( active === entry && ! item.contains( event.relatedTarget ) ) {
				close();
			}
		} );
	} );

	document.addEventListener( 'keydown', event => {
		if ( active && event.key === 'Escape' ) {
			if ( active.item.contains( document.activeElement ) ) {
				active.button.focus();
			}
			close();
		}
	} );
	document.addEventListener( 'pointerdown', event => {
		if ( ! active || ! active.item.contains( event.target ) ) {
			close();
		}
	} );
	window.addEventListener( 'resize', close );
	window.addEventListener( 'pagehide', close );
}( industrypressPreviews ) );
