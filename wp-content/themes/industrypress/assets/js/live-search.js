/* global industrypressSearch */
( function ( settings ) {
	'use strict';

	const cache = new Map();
	function element( tag, className, text ) {
		const node = document.createElement( tag );
		node.className = className;
		if ( text ) {
			node.textContent = text;
		}
		return node;
	}

	function resultLink( item ) {
		const link = element( 'a', 'ip-match' );
		link.href = item.url;
		if ( item.image ) {
			const image = element( 'img', 'ip-match-image' );
			image.alt = '';
			image.src = item.image;
			link.append( image );
		}
		const copy = element( 'span', 'ip-match-copy' );
		const meta = element( 'span', 'ip-match-meta' );
		meta.append( element( 'strong', '', item.label ), ' · ', item.date );
		copy.append( meta, element( 'span', 'ip-match-title', item.title ) );
		link.append( copy );
		return link;
	}

	let nextId = 0;
	function enhance( field ) {
		const form = field.form;
		if ( ! form || form.method !== 'get' || form.classList.contains( 'ip-live-search' ) ||
			new URL( form.action, document.baseURI ).origin !== location.origin ) {
			return;
		}
		field.classList.add( 'search-field' );
		const button = form.querySelector( '.wp-block-search__button[type="submit"]' );
		if ( button && form.classList.contains( 'wp-block-search__icon-button' ) ) {
			button.classList.add( 'search-submit' );
		}
		const panel = element( 'div', 'ip-suggestions' );
		const status = element( 'div', 'ip-match-status' );
		const list = element( 'ul', 'ip-matches' );
		const all = element( 'button', 'ip-match-all', settings.all );
		all.type = 'submit';
		panel.id = 'ip-suggestions-' + ++nextId;
		panel.hidden = true;
		status.setAttribute( 'role', 'status' );
		list.setAttribute( 'aria-label', settings.heading );
		field.setAttribute( 'autocomplete', 'off' );
		field.setAttribute( 'aria-controls', panel.id );
		panel.append( status, list, all );
		form.classList.add( 'ip-live-search' );
		form.append( panel );

		let timer;
		let request;
		function close() {
			clearTimeout( timer );
			timer = null;
			if ( request ) {
				request.abort();
				request = null;
			}
			panel.hidden = true;
			list.replaceChildren();
			status.textContent = '';
		}

		async function search( term ) {
			timer = null;
			const controller = new AbortController();
			request = controller;
			panel.hidden = false;
			all.hidden = true;
			status.textContent = settings.loading;
			try {
				const url = new URL( settings.url, document.baseURI );
				url.searchParams.set( 'action', 'industrypress_search' );
				url.searchParams.set( 'term', term );
				let payload = cache.get( term );
				if ( ! payload ) {
					const response = await fetch( url, { signal: controller.signal } );
					payload = await response.json();
					if ( request !== controller ) return;
					if ( ! response.ok || ! payload.success || ! Array.isArray( payload.data ) ) {
						throw new Error( 'Invalid search response' );
					}
					if ( cache.size >= 20 ) cache.delete( cache.keys().next().value );
					cache.set( term, payload );
				}
				status.textContent = payload.data.length ? settings.heading : settings.empty;
				for ( const item of payload.data ) {
					const row = document.createElement( 'li' );
					row.append( resultLink( item ) );
					list.append( row );
				}
				all.hidden = ! payload.data.length;
			} catch ( error ) {
				if ( request === controller ) {
					status.textContent = settings.error;
				}
			}
		}

		function queue( event ) {
			close();
			const term = field.value.trim();
			const length = Array.from( term ).length;
			if ( ! event.isComposing && length >= 2 && length <= 100 ) {
				timer = setTimeout( () => search( term ), 280 );
			}
		}

		field.addEventListener( 'input', queue );
		field.addEventListener( 'compositionend', queue );
		form.addEventListener( 'focusout', ( event ) => {
			if ( event.relatedTarget && ! form.contains( event.relatedTarget ) ) {
				close();
			}
		} );
		form.addEventListener( 'keydown', ( event ) => {
			if ( event.key === 'Escape' && ( timer || ! panel.hidden ) ) {
				event.stopPropagation();
				event.preventDefault();
				field.focus();
				close();
			}
			if ( panel.hidden || ! [ 'ArrowUp', 'ArrowDown' ].includes( event.key ) || ! list.children.length ) {
				return;
			}
			event.preventDefault();
			const targets = [ field, ...list.querySelectorAll( 'a' ), all ];
			const delta = event.key === 'ArrowDown' ? 1 : -1;
			const next = ( targets.indexOf( event.target ) + delta + targets.length ) % targets.length;
			targets[ next ].focus();
		} );
		document.addEventListener( 'pointerdown', ( event ) => {
			if ( ! form.contains( event.target ) ) {
				close();
			}
		} );
		window.addEventListener( 'pagehide', close );
	}

	if ( window.fetch && window.AbortController ) {
		const selector = 'input[name="s"]:is([type="search"], [type="text"], .search-field, .wp-block-search__input)';
		document.querySelectorAll( selector ).forEach( enhance );
		// Widgets and overlays can insert search forms after the initial render.
		document.addEventListener( 'focusin', ( event ) => {
			if ( event.target.matches( selector ) ) {
				enhance( event.target );
			}
		} );
	}
}( industrypressSearch ) );
