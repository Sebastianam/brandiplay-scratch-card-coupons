/* Brandiplay Scratch Card Coupons: draws the card and asks the site for the prize. No tracking, no outside requests. */
( function () {
	'use strict';
	const rgb = ( h ) => [ 1, 3, 5 ].map( ( i ) => parseInt( h.slice( i, i + 2 ), 16 ) );
	const light = ( h ) => {
		const [ r, g, b ] = rgb( h ).map( ( v ) => ( v / 255 <= 0.03928 ? v / 255 / 12.92 : Math.pow( ( v / 255 + 0.055 ) / 1.055, 2.4 ) ) );
		return 0.2126 * r + 0.7152 * g + 0.0722 * b;
	};
	// Whichever of dark and white text has the stronger contrast.
	const inkOn = ( h ) => ( ( light( h ) + 0.05 ) / 0.0596 > 1.05 / ( light( h ) + 0.05 ) ? '#1b1340' : '#ffffff' );
	const mix = ( h, to, k ) => '#' + rgb( h ).map( ( v, i ) => Math.round( v + ( rgb( to )[ i ] - v ) * k ).toString( 16 ).padStart( 2, '0' ) ).join( '' );
	const make = ( tag, cls, text ) => {
		const e = document.createElement( tag );
		if ( cls ) { e.className = cls; }
		if ( text ) { e.textContent = text; }
		return e;
	};

	/* draw() must return a promise of { win, prize, code, picture }. */
	function mount( root, c, draw ) {
		const t = c.t, calm = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
		root.textContent = '';
		root.lang = c.lang;
		const look = { color: c.color, on: inkOn( c.color ), bg: c.bg, light: mix( c.bg, '#ffffff', 0.35 ), ink: inkOn( c.bg ) };
		Object.keys( look ).forEach( ( k ) => root.style.setProperty( '--bpsc-' + k, look[ k ] ) );
		if ( c.logo ) {
			const logo = make( 'img', 'bpsc-logo' );
			logo.src = c.logo;
			logo.alt = c.brand;
			root.append( logo );
		} else if ( c.brand ) {
			root.append( make( 'p', 'bpsc-name', c.brand ) );
		}
		if ( c.headline ) { root.append( make( 'p', 'bpsc-headline', c.headline ) ); }
		const hint = make( 'p', 'bpsc-hint', t.hint ), foil = make( 'div', 'bpsc-foil' ), under = make( 'div', 'bpsc-under' ), canvas = make( 'canvas' ), after = make( 'div', 'bpsc-after' );
		hint.setAttribute( 'role', 'status' );
		under.setAttribute( 'aria-hidden', 'true' );
		after.hidden = true;
		canvas.tabIndex = 0;
		canvas.setAttribute( 'role', 'button' );
		canvas.setAttribute( 'aria-label', t.show );
		foil.append( under, canvas );
		root.append( hint, foil, after );
		if ( c.credit ) {
			const by = make( 'a', 'bpsc-credit', 'Scratch card by Brandiplay' );
			by.href = 'https://brandiplay.com/';
			by.rel = 'nofollow noopener';
			by.target = '_blank';
			root.append( by );
		}

		const g = canvas.getContext( '2d' ), N = 16;
		let W = 0, H = 0, from = null, gone = new Set(), asked = null, result = null, done = false;
		function paint() {
			W = foil.clientWidth;
			H = foil.clientHeight;
			if ( ! W || ! H ) { return; }
			const d = Math.min( 2, window.devicePixelRatio || 1 );
			canvas.width = W * d;
			canvas.height = H * d;
			g.setTransform( d, 0, 0, d, 0, 0 );
			const f = g.createLinearGradient( 0, 0, W, H );
			f.addColorStop( 0, mix( c.color, '#ffffff', 0.18 ) );
			f.addColorStop( 0.5, c.color );
			f.addColorStop( 1, mix( c.color, '#000000', 0.15 ) );
			g.fillStyle = f;
			g.fillRect( 0, 0, W, H );
			g.fillStyle = look.on;
			g.globalAlpha = 0.14;
			for ( let y = 14, r = 0; y < H; y += 26, r++ ) {
				for ( let x = r % 2 ? 14 : 27; x < W; x += 26 ) {
					g.beginPath();
					g.arc( x, y, 4, 0, 7 );
					g.fill();
				}
			}
			g.globalAlpha = 1;
			g.font = '800 26px system-ui,sans-serif';
			g.textAlign = 'center';
			g.textBaseline = 'middle';
			g.fillText( t.here, W / 2, H / 2, W - 30 );
			g.globalCompositeOperation = 'destination-out';
			g.lineCap = g.lineJoin = 'round';
			g.lineWidth = Math.max( 40, W * 0.15 );
			gone = new Set();
		}
		function fill( r ) {
			result = r;
			under.textContent = '';
			const row = make( 'div', 'bpsc-row' );
			( r.win ? [ r.picture, r.picture, r.picture ] : [ 1, 3, 5 ] ).forEach( ( n ) => {
				const im = make( 'img' );
				im.src = c.art + n + '.webp';
				im.alt = '';
				row.append( im );
			} );
			under.append( row, make( 'strong', '', r.win ? t.win : t.lose ), make( 'span', '', r.win ? r.prize : t.thanks ) );
		}
		function ask() {
			if ( ! asked ) {
				hint.textContent = t.hint;
				asked = draw().then( ( r ) => { fill( r ); if ( done ) { reveal(); } } ).catch( () => {
					asked = null;
					done = false;
					from = null;
					hint.textContent = t.error;
					paint();
				} );
			}
		}
		function finish() {
			if ( done ) { return; }
			done = true;
			if ( result ) { reveal(); }
		}
		function reveal() {
			canvas.classList.add( 'is-gone' );
			canvas.tabIndex = -1;
			canvas.setAttribute( 'aria-hidden', 'true' );
			under.removeAttribute( 'aria-hidden' );
			hint.textContent = result.win ? t.win + ' ' + result.prize : t.lose + '. ' + t.thanks;
			if ( result.win && result.code ) {
				const box = make( 'button', 'bpsc-code' ), copy = make( 'small', '', t.copy ), code = make( 'b', '', result.code );
				box.type = 'button';
				box.append( make( 'small', '', t.code ), code, copy );
				box.addEventListener( 'click', () => {
					const select = () => window.getSelection().selectAllChildren( code );
					if ( navigator.clipboard ) {
						navigator.clipboard.writeText( result.code ).then( () => { copy.textContent = t.copied; }, select );
					} else {
						select();
					}
				} );
				after.append( box );
			}
			if ( c.ctaUrl ) {
				const a = make( 'a', 'bpsc-btn', c.ctaText );
				a.href = c.ctaUrl;
				after.append( a );
			}
			after.hidden = ! after.children.length;
			if ( result.win && ! calm ) {
				for ( let i = 0; i < 28; i++ ) {
					const bit = make( 'i', 'bpsc-bit' );
					bit.style.left = Math.random() * 100 + '%';
					bit.style.background = [ c.color, '#ffc83d', '#ffffff', '#38c6b4' ][ i % 4 ];
					bit.style.animationDelay = Math.random() * 0.7 + 's';
					bit.addEventListener( 'animationend', () => bit.remove() );
					root.append( bit );
				}
			}
		}
		const at = ( e ) => {
			const r = canvas.getBoundingClientRect();
			return [ ( e.clientX - r.left ) * W / r.width, ( e.clientY - r.top ) * H / r.height ];
		};
		const rub = ( e ) => {
			if ( ! from || done ) { return; }
			const to = at( e ), R = g.lineWidth / 2, steps = Math.ceil( Math.hypot( to[ 0 ] - from[ 0 ], to[ 1 ] - from[ 1 ] ) / 10 ) || 1;
			g.beginPath();
			g.moveTo( from[ 0 ], from[ 1 ] );
			g.lineTo( to[ 0 ] + 0.01, to[ 1 ] );
			g.stroke();
			for ( let i = 0; i <= steps; i++ ) {
				const x = from[ 0 ] + ( to[ 0 ] - from[ 0 ] ) * i / steps, y = from[ 1 ] + ( to[ 1 ] - from[ 1 ] ) * i / steps;
				for ( let n = 0; n < N * N; n++ ) {
					if ( Math.hypot( ( n % N + 0.5 ) * W / N - x, ( Math.floor( n / N ) + 0.5 ) * H / N - y ) < R ) { gone.add( n ); }
				}
			}
			from = to;
			if ( gone.size > N * N * 0.5 ) { finish(); }
		};
		canvas.addEventListener( 'pointerdown', ( e ) => {
			if ( done ) { return; }
			ask();
			canvas.setPointerCapture( e.pointerId );
			from = at( e );
			rub( e );
		} );
		canvas.addEventListener( 'pointermove', rub );
		[ 'pointerup', 'pointercancel' ].forEach( ( n ) => canvas.addEventListener( n, () => { from = null; } ) );
		canvas.addEventListener( 'keydown', ( e ) => {
			if ( e.key === 'Enter' || e.key === ' ' ) {
				e.preventDefault();
				ask();
				finish();
			}
		} );
		paint();
		// A card in a closed tab or pop-up has no size yet, and a rotated phone changes it.
		if ( window.ResizeObserver ) {
			new ResizeObserver( () => { if ( ! done && foil.clientWidth && foil.clientWidth !== W ) { paint(); } } ).observe( foil );
		}
	}

	window.bpscMount = mount;
	const start = () => document.querySelectorAll( '[data-bpsc]' ).forEach( ( root ) => {
		const c = JSON.parse( root.dataset.bpsc );
		root.removeAttribute( 'data-bpsc' );
		mount( root, c, () => fetch( c.url, { method: 'POST', credentials: 'same-origin' } ).then( ( r ) => {
			if ( ! r.ok ) { throw new Error( r.status ); }
			return r.json();
		} ) );
	} );
	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', start );
	} else {
		start();
	}
}() );
