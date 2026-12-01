/**
 * House favorites carousel: wires the prev/next buttons to the scroll-snap track
 * and labels the track for assistive tech. No dependencies.
 */
( function () {
	var reduceMotion = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

	document.querySelectorAll( '.michelles-carousel' ).forEach( function ( carousel ) {
		var track = carousel.querySelector( '.michelles-carousel__track' );
		if ( ! track ) {
			return;
		}

		var heading = carousel.querySelector( 'h2[id]' );
		track.setAttribute( 'role', 'region' );
		track.tabIndex = 0;
		if ( heading ) {
			track.setAttribute( 'aria-labelledby', heading.id );
		}

		carousel.querySelectorAll( '[data-carousel]' ).forEach( function ( button ) {
			button.addEventListener( 'click', function () {
				var direction = 'next' === button.getAttribute( 'data-carousel' ) ? 1 : -1;
				track.scrollBy( {
					left: direction * track.clientWidth * 0.8,
					behavior: reduceMotion ? 'auto' : 'smooth',
				} );
			} );
		} );
	} );
} )();
