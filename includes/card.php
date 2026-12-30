<?php
/**
 * Scratch cards: storage, cleaning and the prize draw.
 *
 * @package Brandiplay_Scratch_Card
 */

defined( 'ABSPATH' ) || exit;

/** Picture sets that come with the plugin. */
function bpsc_themes() {
	return array(
		'bakery'    => __( 'Bakery and café', 'brandiplay-scratch-card-coupons' ),
		'gifts'     => __( 'Gifts', 'brandiplay-scratch-card-coupons' ),
		'garden'    => __( 'Flowers and garden', 'brandiplay-scratch-card-coupons' ),
		'valentine' => __( 'Valentine’s Day', 'brandiplay-scratch-card-coupons' ),
		'easter'    => __( 'Easter', 'brandiplay-scratch-card-coupons' ),
	);
}

/** How often one visitor gets a new card. */
function bpsc_periods() {
	return array(
		'once'  => __( 'One card per visitor', 'brandiplay-scratch-card-coupons' ),
		'day'   => __( 'A new card every day', 'brandiplay-scratch-card-coupons' ),
		'week'  => __( 'A new card every week', 'brandiplay-scratch-card-coupons' ),
		'never' => __( 'No limit', 'brandiplay-scratch-card-coupons' ),
	);
}

/** Texts visitors see, in the language chosen for the card. */
function bpsc_texts() {
	return array(
		'en' => array( 'English', 'Scratch the card to see what you have won.', 'Scratch here', 'You won!', 'No prize this time', 'Thank you for playing.', 'Your code', 'Copy code', 'Copied', 'That did not work. Please try again.', 'Show my card' ),
		'de' => array( 'Deutsch', 'Rubbel die Karte frei und sieh, was du gewonnen hast.', 'Hier rubbeln', 'Gewonnen!', 'Diesmal kein Gewinn', 'Danke fürs Mitspielen.', 'Dein Code', 'Code kopieren', 'Kopiert', 'Das hat nicht geklappt. Bitte versuch es noch einmal.', 'Karte aufdecken' ),
		'fr' => array( 'Français', 'Grattez la carte pour découvrir votre gain.', 'Grattez ici', 'Gagné !', 'Pas de gain cette fois', 'Merci d’avoir joué.', 'Votre code', 'Copier le code', 'Copié', 'Une erreur est survenue. Veuillez réessayer.', 'Découvrir ma carte' ),
		'es' => array( 'Español', 'Rasca la tarjeta y descubre tu premio.', 'Rasca aquí', '¡Has ganado!', 'Esta vez no hay premio', 'Gracias por jugar.', 'Tu código', 'Copiar código', 'Copiado', 'Algo ha fallado. Inténtalo de nuevo.', 'Mostrar mi tarjeta' ),
		'nl' => array( 'Nederlands', 'Kras de kaart open en ontdek wat je hebt gewonnen.', 'Hier krassen', 'Gewonnen!', 'Deze keer geen prijs', 'Bedankt voor het meespelen.', 'Jouw code', 'Code kopiëren', 'Gekopieerd', 'Dat is niet gelukt. Probeer het opnieuw.', 'Toon mijn kaart' ),
		'no' => array( 'Norsk', 'Skrap kortet og se hva du har vunnet.', 'Skrap her', 'Du vant!', 'Ingen gevinst denne gangen', 'Takk for at du spilte.', 'Koden din', 'Kopier koden', 'Kopiert', 'Det gikk ikke. Prøv igjen.', 'Vis kortet mitt' ),
		'sv' => array( 'Svenska', 'Skrapa kortet och se vad du har vunnit.', 'Skrapa här', 'Du vann!', 'Ingen vinst den här gången', 'Tack för att du spelade.', 'Din kod', 'Kopiera koden', 'Kopierad', 'Det gick inte. Försök igen.', 'Visa mitt kort' ),
	);
}

/** The language of the site, if the plugin has it. */
function bpsc_site_language() {
	$code = substr( get_locale(), 0, 2 );
	$code = in_array( $code, array( 'nb', 'nn' ), true ) ? 'no' : $code;
	return array_key_exists( $code, bpsc_texts() ) ? $code : 'en';
}

/** Settings of a card that has not been saved yet. */
function bpsc_defaults() {
	return array(
		'headline' => __( 'Scratch and win!', 'brandiplay-scratch-card-coupons' ),
		'brand'    => get_bloginfo( 'name' ),
		'logo'     => 0,
		'color'    => '#0f6b6b',
		'bg'       => '#d3efe8',
		'theme'    => 'gifts',
		'lang'     => bpsc_site_language(),
		'period'   => 'once',
		'cta_text' => '',
		'cta_url'  => '',
		'credit'   => 0,
		'prizes'   => array(
			array(
				'id'     => 'p1',
				'label'  => __( '10% off your order', 'brandiplay-scratch-card-coupons' ),
				'code'   => '',
				'chance' => 100,
			),
		),
	);
}

/** Saved settings of a card, with defaults for anything missing. */
function bpsc_get( $post_id ) {
	$saved = get_post_meta( $post_id, '_bpsc', true );
	return is_array( $saved ) ? array_merge( bpsc_defaults(), $saved ) : bpsc_defaults();
}

/** Turns form input into safe settings. Expects unslashed input. */
function bpsc_clean( $in ) {
	$d    = bpsc_defaults();
	$text = function ( $key, $max ) use ( $in ) {
		return isset( $in[ $key ] ) && is_string( $in[ $key ] ) ? mb_substr( sanitize_text_field( $in[ $key ] ), 0, $max ) : '';
	};
	$pick = function ( $key, $list ) use ( $in, $d ) {
		return isset( $in[ $key ] ) && is_string( $in[ $key ] ) && array_key_exists( $in[ $key ], $list ) ? $in[ $key ] : $d[ $key ];
	};
	$hex  = function ( $key ) use ( $in, $d ) {
		$value = isset( $in[ $key ] ) && is_string( $in[ $key ] ) ? sanitize_hex_color( $in[ $key ] ) : '';
		return $value && 7 === strlen( $value ) ? $value : $d[ $key ];
	};

	$prizes = array();
	$ids    = array();
	foreach ( array_slice( isset( $in['prizes'] ) && is_array( $in['prizes'] ) ? $in['prizes'] : array(), 0, 12 ) as $row ) {
		if ( ! is_array( $row ) ) {
			continue;
		}
		$label = isset( $row['label'] ) && is_string( $row['label'] ) ? mb_substr( sanitize_text_field( $row['label'] ), 0, 90 ) : '';
		if ( '' === $label ) {
			continue;
		}
		$id = isset( $row['id'] ) && is_string( $row['id'] ) ? substr( sanitize_key( $row['id'] ), 0, 20 ) : '';
		if ( '' === $id || isset( $ids[ $id ] ) ) {
			$id = 'p' . strtolower( wp_generate_password( 8, false ) );
		}
		$ids[ $id ] = true;
		$chance     = isset( $row['chance'] ) && is_scalar( $row['chance'] ) ? (float) str_replace( ',', '.', (string) $row['chance'] ) : 0;
		$prizes[]   = array(
			'id'     => $id,
			'label'  => $label,
			'code'   => isset( $row['code'] ) && is_string( $row['code'] ) ? mb_substr( sanitize_text_field( $row['code'] ), 0, 60 ) : '',
			'chance' => round( max( 0, min( 100, $chance ) ), 2 ),
		);
	}

	return array(
		'headline' => $text( 'headline', 80 ),
		'brand'    => $text( 'brand', 60 ),
		'logo'     => isset( $in['logo'] ) ? absint( $in['logo'] ) : 0,
		'color'    => $hex( 'color' ),
		'bg'       => $hex( 'bg' ),
		'theme'    => $pick( 'theme', bpsc_themes() ),
		'lang'     => $pick( 'lang', bpsc_texts() ),
		'period'   => $pick( 'period', bpsc_periods() ),
		'cta_text' => $text( 'cta_text', 40 ),
		'cta_url'  => isset( $in['cta_url'] ) && is_string( $in['cta_url'] ) ? esc_url_raw( trim( $in['cta_url'] ), array( 'http', 'https' ) ) : '',
		'credit'   => empty( $in['credit'] ) ? 0 : 1,
		'prizes'   => $prizes,
	);
}

/**
 * Draws a prize. Chances are percentages; what is left up to 100 means no prize.
 * If they add up to more than 100, every card wins and the chances count as shares.
 *
 * @return int Position in the list, or -1 for no prize.
 */
function bpsc_draw( $prizes ) {
	$parts = array();
	foreach ( $prizes as $prize ) {
		$parts[] = (int) round( $prize['chance'] * 100 );
	}
	$ticket = random_int( 1, max( 10000, array_sum( $parts ) ) );
	foreach ( $parts as $i => $part ) {
		if ( $ticket <= $part ) {
			return $i;
		}
		$ticket -= $part;
	}
	return -1;
}

/** Adds one to a counter in a single query, so that simultaneous players are all counted. */
function bpsc_count( $post_id, $key ) {
	global $wpdb;
	$key = '_bpsc_n_' . $key;
	add_post_meta( $post_id, $key, 0, true );
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- The metadata API cannot add to a value in one step.
	$wpdb->query( $wpdb->prepare( "UPDATE {$wpdb->postmeta} SET meta_value = meta_value + 1 WHERE post_id = %d AND meta_key = %s", $post_id, $key ) );
	wp_cache_delete( $post_id, 'post_meta' );
}

/** Reads a counter. */
function bpsc_counted( $post_id, $key ) {
	return (int) get_post_meta( $post_id, '_bpsc_n_' . $key, true );
}

add_action(
	'init',
	function () {
		register_post_type(
			BPSC_TYPE,
			array(
				'labels'          => array(
					'name'               => __( 'Scratch cards', 'brandiplay-scratch-card-coupons' ),
					'singular_name'      => __( 'Scratch card', 'brandiplay-scratch-card-coupons' ),
					'add_new'            => __( 'Add scratch card', 'brandiplay-scratch-card-coupons' ),
					'add_new_item'       => __( 'Add scratch card', 'brandiplay-scratch-card-coupons' ),
					'new_item'           => __( 'New scratch card', 'brandiplay-scratch-card-coupons' ),
					'edit_item'          => __( 'Edit scratch card', 'brandiplay-scratch-card-coupons' ),
					'all_items'          => __( 'All scratch cards', 'brandiplay-scratch-card-coupons' ),
					'search_items'       => __( 'Search scratch cards', 'brandiplay-scratch-card-coupons' ),
					'not_found'          => __( 'No scratch cards yet. Add your first one.', 'brandiplay-scratch-card-coupons' ),
					'not_found_in_trash' => __( 'No scratch cards in the bin.', 'brandiplay-scratch-card-coupons' ),
				),
				'public'          => false,
				'show_ui'         => true,
				'show_in_rest'    => true,
				'menu_icon'       => 'dashicons-tickets-alt',
				'menu_position'   => 57,
				'supports'        => array( 'title' ),
				'capability_type' => 'page',
				'map_meta_cap'    => true,
			)
		);
	}
);
// Our own settings form replaces the block editor for cards.
add_filter(
	'use_block_editor_for_post_type',
	function ( $use, $type ) {
		return BPSC_TYPE === $type ? false : $use;
	},
	10,
	2
);
