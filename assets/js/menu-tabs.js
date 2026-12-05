/**
 * Menu tabs: turns the ".michelles-tablist" links into ARIA tabs that show one
 * ".michelles-tab-panel" at a time. Without JS the links stay plain jump links
 * and every panel is visible.
 */
( function () {
	var list = document.querySelector( '.michelles-tablist' );
	if ( ! list ) {
		return;
	}

	var tabs = [];
	var panels = [];
	list.querySelectorAll( 'a[href^="#"]' ).forEach( function ( link ) {
		var panel = document.getElementById( link.getAttribute( 'href' ).slice( 1 ) );
		if ( panel && panel.classList.contains( 'michelles-tab-panel' ) ) {
			tabs.push( link );
			panels.push( panel );
		}
	} );
	if ( ! tabs.length ) {
		return;
	}

	list.setAttribute( 'role', 'tablist' );
	list.setAttribute( 'aria-label', document.querySelector( 'h1' ) ? document.querySelector( 'h1' ).textContent : 'Menu' );
	list.querySelectorAll( '.wp-block-button' ).forEach( function ( wrap ) {
		wrap.setAttribute( 'role', 'presentation' );
	} );

	tabs.forEach( function ( tab, i ) {
		var panel = panels[ i ];
		tab.id = tab.id || 'michelles-tab-' + panel.id;
		tab.setAttribute( 'role', 'tab' );
		tab.setAttribute( 'aria-controls', panel.id );
		panel.setAttribute( 'role', 'tabpanel' );
		panel.setAttribute( 'aria-labelledby', tab.id );
		panel.setAttribute( 'tabindex', '-1' );

		tab.addEventListener( 'click', function ( event ) {
			event.preventDefault();
			select( i );
			history.replaceState( null, '', '#' + panel.id );
		} );

		tab.addEventListener( 'keydown', function ( event ) {
			var next = { ArrowRight: i + 1, ArrowLeft: i - 1, Home: 0, End: tabs.length - 1 }[ event.key ];
			if ( undefined === next ) {
				return;
			}
			event.preventDefault();
			next = ( next + tabs.length ) % tabs.length;
			select( next );
			tabs[ next ].focus();
			history.replaceState( null, '', '#' + panels[ next ].id );
		} );
	} );

	function select( index ) {
		tabs.forEach( function ( tab, i ) {
			var active = i === index;
			tab.setAttribute( 'aria-selected', active ? 'true' : 'false' );
			tab.setAttribute( 'tabindex', active ? '0' : '-1' );
			panels[ i ].hidden = ! active;
		} );
	}

	// Open the tab for the URL hash: a panel (#bar) or something inside one (#steaks).
	function fromHash() {
		var target = location.hash ? document.getElementById( decodeURIComponent( location.hash.slice( 1 ) ) ) : null;
		for ( var i = 0; target && i < panels.length; i++ ) {
			if ( panels[ i ].contains( target ) ) {
				select( i );
				if ( target !== panels[ i ] ) {
					target.scrollIntoView();
				}
				return true;
			}
		}
		return false;
	}

	if ( ! fromHash() ) {
		select( 0 );
	}
	window.addEventListener( 'hashchange', fromHash );
}() );
