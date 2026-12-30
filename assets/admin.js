/* Settings form of a scratch card: prize rows, logo and a preview that follows every change. */
( function () {
	'use strict';
	const S = window.bpscAdmin, form = document.querySelector( '.bpsc-form' );
	if ( ! S || ! form ) { return; }
	const rows = form.querySelector( '.bpsc-prizes tbody' ), rest = form.querySelector( '#bpsc-rest' ), root = form.querySelector( '#bpsc-preview' ), logo = form.querySelector( '#bpsc-logo' ), logoBox = form.querySelector( '#bpsc-logo-img' );
	const val = ( n ) => form.querySelector( '[name="bpsc[' + n + ']"]' ).value;
	const num = ( tr ) => Math.max( 0, Math.min( 100, parseFloat( tr.querySelector( '.bpsc-chance' ).value.replace( ',', '.' ) ) || 0 ) );
	let timer, last = '';
	const list = () => Array.from( rows.children ).map( ( tr ) => ( { label: tr.querySelector( '.bpsc-label' ).value.trim(), code: tr.querySelector( '.bpsc-code-in' ).value.trim(), chance: num( tr ) } ) ).filter( ( p ) => p.label );
	function show() {
		last = state();
		const prizes = list(), sum = prizes.reduce( ( a, p ) => a + p.chance, 0 );
		rest.textContent = sum > 100 ? S.over : S.rest.replace( '%s', String( Math.round( ( 100 - sum ) * 100 ) / 100 ) );
		root.className = 'bpsc-card';
		window.bpscMount( root, {
			headline: val( 'headline' ), brand: val( 'brand' ), logo: logoBox.getAttribute( 'src' ) || '', color: val( 'color' ), bg: val( 'bg' ), art: S.art + val( 'theme' ) + '-', lang: val( 'lang' ), t: S.texts[ val( 'lang' ) ],
			ctaText: val( 'cta_text' ), ctaUrl: val( 'cta_text' ) ? val( 'cta_url' ) : '', credit: form.querySelector( '#bpsc-credit' ).checked,
		}, () => {
			let ticket = Math.random() * Math.max( 100, sum );
			const at = prizes.findIndex( ( p ) => ( ticket -= p.chance ) < 0 );
			return Promise.resolve( at < 0 ? { win: false } : { win: true, prize: prizes[ at ].label, code: prizes[ at ].code, picture: at % 6 + 1 } );
		} );
	}
	// Leaving a field also fires an event: redraw only if something really changed, or a half-scratched card would disappear.
	const state = () => JSON.stringify( [ list(), [ 'headline', 'brand', 'color', 'bg', 'theme', 'lang', 'cta_text', 'cta_url' ].map( val ), logoBox.getAttribute( 'src' ), form.querySelector( '#bpsc-credit' ).checked ] );
	const soon = () => { clearTimeout( timer ); timer = setTimeout( () => { if ( state() !== last ) { show(); } }, 250 ); };
	const number = () => Array.from( rows.children ).forEach( ( tr, i ) => tr.querySelectorAll( '[name]' ).forEach( ( f ) => { f.name = f.name.replace( /\[prizes\]\[\d+\]/, '[prizes][' + i + ']' ); } ) );
	form.addEventListener( 'input', soon );
	form.addEventListener( 'change', soon );
	form.querySelector( '#bpsc-add' ).addEventListener( 'click', () => {
		if ( rows.children.length >= 12 ) { return; }
		const tr = rows.lastElementChild.cloneNode( true );
		tr.querySelectorAll( 'input' ).forEach( ( f ) => { f.value = ''; } );
		tr.querySelector( '.bpsc-out' ).textContent = '0';
		rows.append( tr );
		number();
		tr.querySelector( '.bpsc-label' ).focus();
		soon();
	} );
	rows.addEventListener( 'click', ( e ) => {
		if ( ! e.target.closest( '.bpsc-del' ) ) { return; }
		const tr = e.target.closest( 'tr' );
		if ( rows.children.length > 1 ) { tr.remove(); } else { tr.querySelectorAll( 'input' ).forEach( ( f ) => { f.value = ''; } ); }
		number();
		soon();
	} );
	form.querySelector( '#bpsc-pick' ).addEventListener( 'click', () => {
		const frame = window.wp.media( { title: S.pick, library: { type: 'image' }, multiple: false } );
		frame.on( 'select', () => {
			const a = frame.state().get( 'selection' ).first().toJSON();
			logo.value = a.id;
			logoBox.src = a.sizes && a.sizes.medium ? a.sizes.medium.url : a.url;
			logoBox.hidden = false;
			soon();
		} );
		frame.open();
	} );
	form.querySelector( '#bpsc-unpick' ).addEventListener( 'click', () => {
		logo.value = 0;
		logoBox.removeAttribute( 'src' );
		logoBox.hidden = true;
		soon();
	} );
	form.querySelector( '#bpsc-again' ).addEventListener( 'click', show );
	show();
}() );
