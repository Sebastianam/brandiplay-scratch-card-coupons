/* Block for choosing a scratch card. The card itself is drawn on the page. */
( function ( blocks, element, editor, components, data, i18n ) {
	'use strict';
	const el = element.createElement, __ = i18n.__;
	blocks.registerBlockType( 'brandiplay/scratch-card', {
		edit: function ( props ) {
			const cards = data.useSelect( ( select ) => select( 'core' ).getEntityRecords( 'postType', 'bpsc_card', { per_page: 100, status: 'publish', _fields: 'id,title' } ), [] );
			const options = [ { label: __( 'Choose a scratch card', 'brandiplay-scratch-card-coupons' ), value: 0 } ].concat( ( cards || [] ).map( ( c ) => ( { label: ( c.title.raw || c.title.rendered || '' ) + ' (' + c.id + ')', value: c.id } ) ) );
			let body = el( components.Spinner );
			if ( cards && ! cards.length ) {
				body = el( 'p', {}, __( 'No published scratch cards yet. Add one under Scratch cards in the menu.', 'brandiplay-scratch-card-coupons' ) );
			} else if ( cards ) {
				body = el( components.SelectControl, {
					label: __( 'Scratch card', 'brandiplay-scratch-card-coupons' ),
					value: props.attributes.card,
					options: options,
					onChange: ( v ) => props.setAttributes( { card: parseInt( v, 10 ) || 0 } ),
					__nextHasNoMarginBottom: true,
					__next40pxDefaultSize: true,
				} );
			}
			return el( 'div', editor.useBlockProps(), el( components.Placeholder, { icon: 'tickets-alt', label: __( 'Scratch card', 'brandiplay-scratch-card-coupons' ), instructions: __( 'Visitors see the card here. Open the page to try it.', 'brandiplay-scratch-card-coupons' ) }, body ) );
		},
		save: () => null,
	} );
}( window.wp.blocks, window.wp.element, window.wp.blockEditor, window.wp.components, window.wp.data, window.wp.i18n ) );
