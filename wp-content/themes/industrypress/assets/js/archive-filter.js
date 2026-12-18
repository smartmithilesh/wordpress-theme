( function () {
	'use strict';
	const column = document.querySelector( '#primary .content-column' );
	if ( ! column || ! column.querySelector( '.ip-browse' ) || ! window.fetch ) return;
	let request;

	async function refresh( url, push ) {
		if ( request ) request.abort();
		const current = new AbortController();
		request = current;
		column.setAttribute( 'aria-busy', 'true' );
		try {
			const response = await fetch( url, { signal: current.signal } );
			if ( ! response.ok ) throw new Error();
			const page = new DOMParser().parseFromString( await response.text(), 'text/html' );
			const next = page.querySelector( '#primary .content-column' );
			if ( ! next || ! next.querySelector( '.ip-browse' ) ) throw new Error();
			if ( request !== current ) return;
			column.replaceChildren( ...next.childNodes );
			document.title = page.title;
			if ( push ) history.pushState( {}, '', url );
			column.querySelector( '.ip-browse button' ).focus( { preventScroll: true } );
			document.dispatchEvent( new Event( 'ip:listing' ) );
		} catch ( error ) {
			if ( ! current.signal.aborted ) location.assign( url );
		} finally {
			if ( request === current ) column.removeAttribute( 'aria-busy' );
		}
	}

	column.addEventListener( 'submit', event => {
		if ( ! event.target.matches( '.ip-browse' ) ) return;
		event.preventDefault();
		const url = new URL( event.target.action );
		for ( const [ key, value ] of new FormData( event.target ) ) {
			if ( value ) url.searchParams.set( key, value );
		}
		refresh( url, true );
	} );
	window.addEventListener( 'popstate', () => refresh( location.href, false ) );
}() );
