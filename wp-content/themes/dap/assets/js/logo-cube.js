/**
 * Logo DAP – kostka se na místě jednou překulí dopředu, usadí se
 * a vyklopí D doleva a P doprava → vodorovný pruh D A P.
 *
 * Počítač: najetí myší / fokus = rozložit, odjetí / ztráta fokusu = složit.
 * Dotyk:   první klepnutí rozloží (odkaz se neotevře), druhé už vede na úvod.
 *          Na úvodní stránce druhé klepnutí kostku zase složí.
 * prefers-reduced-motion: bez kutálení, jen rychlé přepnutí stavu.
 *
 * Časování je stejné jako v návrhu (Animace loga v hlavičce, 1,7 s).
 */
( function () {
	'use strict';

	var DURATION = 1700;
	var logos = document.querySelectorAll( '.dap-logo' );
	if ( ! logos.length ) {
		return;
	}

	var reduced = window.matchMedia( '(prefers-reduced-motion: reduce)' );
	var touch = window.matchMedia( '(hover: none)' );

	var clamp = function ( v ) { return Math.min( 1, Math.max( 0, v ) ); };
	var seg = function ( p, a, b ) { return clamp( ( p - a ) / ( b - a ) ); };
	var inOut = function ( t ) { return t < 0.5 ? 4 * t * t * t : 1 - Math.pow( -2 * t + 2, 3 ) / 2; };
	var outBack = function ( t ) {
		var c1 = 1.70158, c3 = c1 + 1;
		return 1 + c3 * Math.pow( t - 1, 3 ) + c1 * Math.pow( t - 1, 2 );
	};

	/**
	 * Póza kostky pro průběh p ∈ [0, 1].
	 * Pořadí rotací rotateX(náklon) rotateY(otočení) rotateX(kutálení)
	 * drží levou stěnu po celou dobu kutálení schovanou.
	 */
	function pose( p ) {
		var e = inOut( seg( p, 0.02, 0.62 ) );
		var settle = seg( p, 0.6, 0.7 );
		var uD = seg( p, 0.68, 0.86 );
		var uP = seg( p, 0.8, 1 );
		var shift = 150 * inOut( seg( p, 0.62, 0.88 ) ); // pruh se posune o stěnu doprava, ať zůstane v hlavičce
		var q = 0.05 * Math.sin( Math.PI * settle ); // drobné „dosednutí“
		return {
			cube: 'translateX(' + shift.toFixed( 1 ) + 'px) ' +
				'scale3d(' + ( 1 + q * 0.6 ).toFixed( 3 ) + ',' + ( 1 - q ).toFixed( 3 ) + ',1) ' +
				'rotateX(' + ( -35.26 * ( 1 - e ) ).toFixed( 2 ) + 'deg) ' +
				'rotateY(' + ( -45 * ( 1 - e ) ).toFixed( 2 ) + 'deg) ' +
				'rotateX(' + ( 360 * e ).toFixed( 2 ) + 'deg)',
			left: 'translateZ(75px) rotateY(' + ( -90 * ( 1 - outBack( uD ) ) ).toFixed( 2 ) + 'deg)',
			right: 'translateZ(75px) rotateY(' + ( 90 * ( 1 - outBack( uP ) ) ).toFixed( 2 ) + 'deg)',
			text: ( 1 - seg( p, 0.5, 0.7 ) ).toFixed( 2 )
		};
	}

	function setup( link ) {
		var cube = link.querySelector( '.dap-logo__cube' );
		var left = link.querySelector( '.dap-logo__face.is-left' );
		var right = link.querySelector( '.dap-logo__face.is-right' );
		var text = link.querySelector( '.dap-logo__text' );
		if ( ! cube || ! left || ! right ) {
			return;
		}

		var p = 0;
		var raf = 0;

		function render() {
			var s = pose( p );
			cube.style.transform = s.cube;
			left.style.transform = s.left;
			right.style.transform = s.right;
			if ( text ) {
				text.style.opacity = s.text;
			}
			link.classList.toggle( 'is-open', p > 0.5 );
		}

		function animateTo( to ) {
			cancelAnimationFrame( raf );
			if ( reduced.matches ) {
				p = to;
				render();
				return;
			}
			var from = p;
			var dur = DURATION * Math.abs( to - from );
			if ( dur < 1 ) {
				return;
			}
			var start = performance.now();
			var step = function ( now ) {
				var k = Math.min( 1, ( now - start ) / dur );
				p = from + ( to - from ) * k;
				render();
				if ( k < 1 ) {
					raf = requestAnimationFrame( step );
				}
			};
			raf = requestAnimationFrame( step );
		}

		link.addEventListener( 'mouseenter', function () { if ( ! touch.matches ) { animateTo( 1 ); } } );
		link.addEventListener( 'mouseleave', function () { if ( ! touch.matches ) { animateTo( 0 ); } } );
		link.addEventListener( 'focus', function () { animateTo( 1 ); } );
		link.addEventListener( 'blur', function () { animateTo( 0 ); } );

		link.addEventListener( 'click', function ( ev ) {
			if ( ! touch.matches ) {
				return;
			}
			var isHome = document.body.classList.contains( 'home' );
			if ( p < 0.5 ) {
				ev.preventDefault();
				animateTo( 1 );
			} else if ( isHome ) {
				ev.preventDefault();
				animateTo( 0 );
			}
		} );
	}

	Array.prototype.forEach.call( logos, setup );
}() );
