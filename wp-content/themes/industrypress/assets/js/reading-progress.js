/* Measure the article itself, excluding related posts, comments and footer. */
( function () {
	const bar = document.querySelector( '.ip-reading-progress' );
	const content = document.querySelector( '.single-article > .entry-content' );
	if ( ! bar || ! content ) {
		return;
	}

	let pending = false;

	function update() {
		pending = false;
		const end = content.getBoundingClientRect().bottom + window.scrollY;
		const distance = end - window.innerHeight;
		bar.hidden = distance <= 0;
		bar.value = distance > 0 ? Math.min( 100, Math.max( 0, 100 * window.scrollY / distance ) ) : 0;
	}

	function schedule() {
		if ( ! pending ) {
			pending = true;
			window.requestAnimationFrame( update );
		}
	}

	window.addEventListener( 'scroll', schedule, { passive: true } );
	window.addEventListener( 'resize', schedule );
	window.addEventListener( 'load', schedule );
	window.addEventListener( 'pageshow', schedule );
	if ( 'ResizeObserver' in window ) {
		new ResizeObserver( schedule ).observe( content.closest( '.single-article' ) );
	}
	update();
}() );
