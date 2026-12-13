/**
 * DAP – menu na mobilu, posuvník referencí a detail reference v okně.
 * Bez knihoven. Bez JS funguje vše jako obyčejné odkazy.
 */
( function () {
	'use strict';

	var reduced = window.matchMedia( '(prefers-reduced-motion: reduce)' );

	/* --- Mobilní menu -------------------------------------------------- */
	var toggle = document.querySelector( '.site-header__toggle' );
	var nav = document.getElementById( 'hlavni-menu' );
	if ( toggle && nav ) {
		var setMenu = function ( open ) {
			nav.classList.toggle( 'is-open', open );
			toggle.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
		};
		toggle.addEventListener( 'click', function () {
			setMenu( ! nav.classList.contains( 'is-open' ) );
		} );
		nav.addEventListener( 'click', function ( e ) {
			if ( e.target.closest( 'a' ) ) {
				setMenu( false );
			}
		} );
		document.addEventListener( 'keydown', function ( e ) {
			if ( e.key === 'Escape' && nav.classList.contains( 'is-open' ) ) {
				setMenu( false );
				toggle.focus();
			}
		} );
	}

	/* --- Posuvník referencí -------------------------------------------- */
	var viewport = document.querySelector( '[data-slider]' );
	if ( ! viewport ) {
		return;
	}
	var section = viewport.closest( '.refs' );
	var track = viewport.querySelector( '[data-slider-track]' );
	var slides = Array.prototype.slice.call( track.children );
	var n = slides.length;
	if ( ! n ) {
		return;
	}

	// Kopie karet před i za originály, aby byla aktivní karta vždy uprostřed
	// a po stranách byly vidět sousední. Kopie jsou pro čtečky a Tab neviditelné, myší se na ně klikat dá.
	function cloneSlide( li ) {
		var c = li.cloneNode( true );
		c.setAttribute( 'aria-hidden', 'true' );
		c.querySelectorAll( 'a, button' ).forEach( function ( el ) { el.setAttribute( 'tabindex', '-1' ); } );
		return c;
	}
	var before = document.createDocumentFragment();
	var after = document.createDocumentFragment();
	slides.forEach( function ( li ) {
		before.appendChild( cloneSlide( li ) );
		after.appendChild( cloneSlide( li ) );
	} );
	track.insertBefore( before, track.firstChild );
	track.appendChild( after );
	var all = Array.prototype.slice.call( track.children ); // 3 × n karet, originály uprostřed

	var pos = n; // pozice v `all`; originály jsou n … 2n−1
	var paused = false;
	var dialogOpen = false;
	var current = function () { return ( ( pos - n ) % n + n ) % n; };

	var barsWrap = section.querySelector( '[data-slider-bars]' );
	var bars = slides.map( function ( _, k ) {
		var b = document.createElement( 'button' );
		b.type = 'button';
		b.className = 'refs__bar';
		b.setAttribute( 'aria-label', 'Fotka ' + ( k + 1 ) + ' z ' + n );
		b.appendChild( document.createElement( 'span' ) );
		b.addEventListener( 'click', function () { go( k - current() ); } );
		barsWrap.appendChild( b );
		return b;
	} );

	function render( instant ) {
		var card = all[ pos ];
		var x = viewport.clientWidth / 2 - ( card.offsetLeft + card.offsetWidth / 2 );
		if ( instant ) {
			track.classList.add( 'no-anim' );
		}
		track.style.transform = 'translateX(' + Math.round( x ) + 'px)';
		all.forEach( function ( li, k ) {
			li.classList.toggle( 'is-active', k === pos );
		} );
		bars.forEach( function ( b, k ) {
			b.setAttribute( 'aria-current', k === current() ? 'true' : 'false' );
		} );
		if ( instant ) {
			void track.offsetWidth; // vynutí vykreslení bez animace
			track.classList.remove( 'no-anim' );
		}
	}

	function go( d ) {
		if ( ! d ) {
			return;
		}
		pos += d;
		render();
	}

	// Po dojetí animace se z kopie nenápadně přeskočí na originál, takže to jde dokola.
	track.addEventListener( 'transitionend', function ( e ) {
		if ( e.target !== track || e.propertyName !== 'transform' ) {
			return;
		}
		if ( pos < n || pos >= 2 * n ) {
			pos = n + current();
			render( true );
		}
	} );

	var prev = section.querySelector( '[data-slider-prev]' );
	var next = section.querySelector( '[data-slider-next]' );
	if ( prev ) { prev.addEventListener( 'click', function () { go( -1 ); } ); }
	if ( next ) { next.addEventListener( 'click', function () { go( 1 ); } ); }

	// Automatické posouvání po 4,5 s; stojí při najetí, fokusu, otevřeném detailu a omezeném pohybu.
	viewport.addEventListener( 'mouseenter', function () { paused = true; } );
	viewport.addEventListener( 'mouseleave', function () { paused = false; } );
	section.addEventListener( 'focusin', function () { paused = true; } );
	section.addEventListener( 'focusout', function () { paused = false; } );
	window.setInterval( function () {
		if ( ! paused && ! dialogOpen && ! reduced.matches && ! document.hidden ) {
			go( 1 );
		}
	}, 4500 );

	// Tažení myší / prstem.
	var x0 = null;
	var dragged = false;
	viewport.addEventListener( 'pointerdown', function ( e ) {
		x0 = e.clientX;
		dragged = false;
		viewport.classList.add( 'is-dragging' );
	} );
	window.addEventListener( 'pointerup', function ( e ) {
		viewport.classList.remove( 'is-dragging' );
		if ( x0 === null ) {
			return;
		}
		var dx = e.clientX - x0;
		x0 = null;
		if ( Math.abs( dx ) > 40 ) {
			dragged = true;
			go( dx < 0 ? 1 : -1 );
			window.setTimeout( function () { dragged = false; }, 80 );
		}
	} );
	viewport.addEventListener( 'dragstart', function ( e ) { e.preventDefault(); } );
	window.addEventListener( 'resize', function () { render( true ); } );

	viewport.classList.add( 'is-ready' );
	render( true );

	/* --- Detail reference v okně --------------------------------------- */
	var dialog = section.querySelector( '.ref-dialog' );
	var dataEl = document.getElementById( 'dap-refs-data' );
	var data = [];
	try {
		data = dataEl ? JSON.parse( dataEl.textContent ) : [];
	} catch ( err ) {
		data = [];
	}
	var canDialog = dialog && typeof dialog.showModal === 'function';

	track.addEventListener( 'click', function ( e ) {
		var card = e.target.closest( '[data-ref-index]' );
		if ( ! card ) {
			return;
		}
		if ( dragged ) {
			e.preventDefault();
			return;
		}
		var li = card.closest( '.refs__slide' );
		var k = all.indexOf( li );
		if ( k !== pos ) {
			e.preventDefault();
			go( k - pos ); // boční fotka se nejdřív posune doprostřed
			return;
		}
		var r = data[ +card.getAttribute( 'data-ref-index' ) ];
		if ( ! canDialog || ! r ) {
			return; // bez okna prostě otevře stránku reference
		}
		e.preventDefault();
		var img = dialog.querySelector( '.ref-dialog__img' );
		img.src = r.img || '';
		img.alt = r.alt || '';
		img.hidden = ! r.img;
		dialog.querySelector( '.ref-dialog__cat' ).textContent = r.kategorie || '';
		dialog.querySelector( '.ref-dialog__title' ).textContent = r.nazev || '';
		dialog.querySelector( '.ref-dialog__place span' ).textContent = r.misto || '';
		dialog.querySelector( '.ref-dialog__place' ).hidden = ! r.misto;
		dialog.querySelector( '.ref-dialog__text' ).textContent = r.popis || '';
		dialog.querySelector( '.ref-dialog__link' ).href = r.url || '#';
		dialogOpen = true;
		dialog.showModal();
	} );

	if ( canDialog ) {
		dialog.querySelector( '.ref-dialog__close' ).addEventListener( 'click', function () { dialog.close(); } );
		dialog.addEventListener( 'click', function ( e ) {
			if ( e.target === dialog ) {
				dialog.close(); // klik na tmavé pozadí
			}
		} );
		dialog.addEventListener( 'close', function () { dialogOpen = false; } );
	}
}() );
