( function () {
	'use strict';
	const modes = document.querySelectorAll( '.ip-mode' );
	if ( modes.length ) {
		const root = document.documentElement;
		const media = matchMedia( '(prefers-color-scheme: dark)' );
		const sync = () => {
			const dark = root.dataset.ipMode ? root.dataset.ipMode === 'dark' :
				getComputedStyle( root ).colorScheme === 'dark';
			modes.forEach( button => button.setAttribute( 'aria-pressed', String( dark ) ) );
		};
		modes.forEach( button => { button.hidden = false; } );
		sync();
		if ( media.addEventListener ) media.addEventListener( 'change', sync );
		modes.forEach( mode => mode.addEventListener( 'click', () => {
			root.dataset.ipMode = mode.getAttribute( 'aria-pressed' ) === 'true' ? 'light' : 'dark';
			try {
				localStorage.setItem( 'industrypress-mode', root.dataset.ipMode );
			} catch ( error ) { /* The current page still works. */ }
			sync();
		} ) );
	}

	const content = document.querySelector( '.single-article > .entry-content' );
	const toolbar = document.querySelector( '.ip-reader' );
	if ( toolbar && content ) {
		let level = 0;
		toolbar.hidden = false;
		toolbar.addEventListener( 'click', event => {
			const control = event.target.closest( 'button' );
			if ( ! control ) return;
			if ( control.hasAttribute( 'data-print' ) ) {
				window.print();
				return;
			}
			const delta = Number( control.dataset.scale );
			level = delta ? Math.min( 4, Math.max( -2, level + delta ) ) : 0;
			content.style.removeProperty( 'font-size' );
			if ( level ) content.style.fontSize = parseFloat( getComputedStyle( content ).fontSize ) * ( 1 + level / 10 ) + 'px';
		} );
	}
	const contents = document.querySelector( '.ip-contents' );
	if ( contents && content ) {
		const headings = Array.from( content.querySelectorAll( 'h2,h3,h4' ) ).filter( h => h.textContent.trim() );
		if ( headings.length > 1 ) {
			contents.hidden = false;
			headings.forEach( ( heading, index ) => {
				let id = 'ip-heading-' + index;
				while ( document.getElementById( id ) ) id += '-';
				if ( ! heading.id ) heading.id = id;
				const link = document.createElement( 'a' );
				link.href = '#' + encodeURIComponent( heading.id );
				link.textContent = heading.textContent;
				const item = document.createElement( 'li' );
				item.append( link );
				contents.querySelector( 'ol' ).append( item );
			} );
		}
	}
	document.querySelectorAll( '.ip-carousel' ).forEach( element => {
		const rail = element.querySelector( '.ip-slides' );
		const controls = element.querySelector( '.ip-slide-controls' );
		const count = rail.children.length;
		if ( count < 2 ) return;
		controls.hidden = false;
		const index = () => Math.round( Math.abs( rail.scrollLeft ) / rail.clientWidth ) || 0;
		const output = controls.querySelector( 'output' );
		const update = () => {
			const value = ( index() + 1 ) + ' / ' + count;
			if ( value !== output.textContent ) output.textContent = value;
		};
		controls.addEventListener( 'click', event => {
			const step = Number( event.target.dataset.step );
			if ( step ) {
				const direction = getComputedStyle( rail ).direction === 'rtl' ? -1 : 1;
				rail.scrollLeft = direction * rail.clientWidth * ( ( index() + count + step ) % count );
			}
		} );
		rail.addEventListener( 'scroll', update, { passive: true } );
		update();
	} );
}() );
