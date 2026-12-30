<?php
/**
 * Showing cards on the site: shortcode, block and the draw request.
 *
 * @package Brandiplay_Scratch_Card
 */

defined( 'ABSPATH' ) || exit;

/** What the browser needs to draw a card. Prizes and codes are left out on purpose. */
function bpsc_public_config( $card ) {
	$names = array( 'hint', 'here', 'win', 'lose', 'thanks', 'code', 'copy', 'copied', 'error', 'show' );
	$texts = bpsc_texts();
	$logo  = $card['logo'] ? wp_get_attachment_image_url( $card['logo'], 'medium' ) : '';
	return array(
		'headline' => $card['headline'],
		'brand'    => $card['brand'],
		'logo'     => $logo ? $logo : '',
		'color'    => $card['color'],
		'bg'       => $card['bg'],
		'art'      => BPSC_URL . 'assets/art/' . $card['theme'] . '-',
		'lang'     => $card['lang'],
		't'        => array_combine( $names, array_slice( $texts[ $card['lang'] ], 1 ) ),
		'ctaText'  => $card['cta_text'],
		'ctaUrl'   => $card['cta_text'] ? $card['cta_url'] : '',
		'credit'   => (bool) $card['credit'],
	);
}

add_action(
	'init',
	function () {
		wp_register_style( 'bpsc-card', BPSC_URL . 'assets/card.css', array(), BPSC_VERSION );
		wp_register_script( 'bpsc-card', BPSC_URL . 'assets/card.js', array(), BPSC_VERSION, true );
		wp_register_script( 'bpsc-block', BPSC_URL . 'assets/block.js', array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-core-data', 'wp-data', 'wp-i18n' ), BPSC_VERSION, true );
		wp_set_script_translations( 'bpsc-block', 'brandiplay-scratch-card-coupons' );
		register_block_type(
			'brandiplay/scratch-card',
			array(
				'api_version'           => 3,
				'title'                 => __( 'Scratch card', 'brandiplay-scratch-card-coupons' ),
				'description'           => __( 'Shows one of your scratch cards.', 'brandiplay-scratch-card-coupons' ),
				'category'              => 'widgets',
				'icon'                  => 'tickets-alt',
				'keywords'              => array( 'coupon', 'game', 'brandiplay' ),
				'attributes'            => array(
					'card' => array(
						'type'    => 'integer',
						'default' => 0,
					),
				),
				'supports'              => array( 'html' => false ),
				'editor_script_handles' => array( 'bpsc-block' ),
				'render_callback'       => function ( $attributes ) {
					return bpsc_render( isset( $attributes['card'] ) ? (int) $attributes['card'] : 0 );
				},
			)
		);
		add_shortcode(
			'scratch_card',
			function ( $atts ) {
				$atts = shortcode_atts( array( 'id' => 0 ), $atts, 'scratch_card' );
				return bpsc_render( (int) $atts['id'] );
			}
		);
		add_shortcode( 'brandiplay_game', 'bpsc_game_shortcode' );
	}
);

/** The HTML of a card. Editors see a short explanation if it cannot be shown. */
function bpsc_render( $post_id ) {
	$post = $post_id ? get_post( $post_id ) : null;
	if ( ! $post || BPSC_TYPE !== $post->post_type || 'publish' !== $post->post_status || ! bpsc_get( $post_id )['prizes'] ) {
		return current_user_can( 'edit_pages' ) ? '<p><em>' . esc_html__( 'This scratch card is not published, or it has no prizes. Only editors see this note.', 'brandiplay-scratch-card-coupons' ) . '</em></p>' : '';
	}
	wp_enqueue_style( 'bpsc-card' );
	wp_enqueue_script( 'bpsc-card' );
	$config        = bpsc_public_config( bpsc_get( $post_id ) );
	$config['url'] = esc_url_raw( rest_url( 'brandiplay/v1/scratch/' . $post_id ) );
	return '<div class="bpsc-card" data-bpsc="' . esc_attr( wp_json_encode( $config ) ) . '"></div>';
}

/** Shows a game that was published on brandiplay.com: [brandiplay_game id="crumb-corner-88962"]. */
function bpsc_game_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'id'    => '',
			'title' => __( 'Game', 'brandiplay-scratch-card-coupons' ),
		),
		$atts,
		'brandiplay_game'
	);
	$id = preg_replace( '~^https://brandiplay\.com/g/|[/?#].*$~', '', trim( $atts['id'] ) );
	if ( ! preg_match( '/^[a-z0-9-]{3,80}$/', $id ) ) {
		return current_user_can( 'edit_pages' ) ? '<p><em>' . esc_html__( 'Add the link of your Brandiplay game as the id. Only editors see this note.', 'brandiplay-scratch-card-coupons' ) . '</em></p>' : '';
	}
	return '<iframe src="' . esc_url( 'https://brandiplay.com/g/' . $id . '?embed' ) . '" title="' . esc_attr( $atts['title'] ) . '" loading="lazy" style="display:block;width:100%;max-width:420px;height:680px;border:0;border-radius:20px;margin:0 auto"></iframe>';
}

add_action(
	'rest_api_init',
	function () {
		register_rest_route(
			'brandiplay/v1',
			'/scratch/(?P<id>\d+)',
			array(
				'methods'             => 'POST',
				'callback'            => 'bpsc_play',
				// Visitors play without logging in, and nothing but this card's counters can change.
				'permission_callback' => '__return_true',
				'args'                => array(
					'id' => array(
						'type'              => 'integer',
						'required'          => true,
						'sanitize_callback' => 'absint',
					),
				),
			)
		);
	}
);

/** Draws a prize for a visitor, or returns the one this visitor already has. */
function bpsc_play( WP_REST_Request $request ) {
	$id   = (int) $request['id'];
	$post = get_post( $id );
	$card = $post && BPSC_TYPE === $post->post_type && 'publish' === $post->post_status ? bpsc_get( $id ) : null;
	if ( ! $card || ! $card['prizes'] ) {
		return new WP_Error( 'bpsc_gone', __( 'This scratch card is no longer available.', 'brandiplay-scratch-card-coupons' ), array( 'status' => 404 ) );
	}

	$cookie = 'bpsc_' . $id;
	$ends   = array(
		'once'  => YEAR_IN_SECONDS,
		'day'   => DAY_IN_SECONDS,
		'week'  => WEEK_IN_SECONDS,
		'never' => 0,
	);
	$length = $ends[ $card['period'] ];
	$kept   = null;
	if ( $length && isset( $_COOKIE[ $cookie ] ) ) {
		$parts = explode( '.', sanitize_text_field( wp_unslash( $_COOKIE[ $cookie ] ) ) );
		if ( 3 === count( $parts ) && (int) $parts[1] > time() && hash_equals( bpsc_sign( $id, $parts[0], $parts[1] ), $parts[2] ) ) {
			$kept = $parts[0];
		}
	}

	$at = -1;
	if ( null !== $kept && 'none' !== $kept ) {
		$found = array_search( $kept, array_column( $card['prizes'], 'id' ), true );
		if ( false === $found ) {
			$kept = null; // The owner removed that prize, so this visitor draws again.
		} else {
			$at = $found;
		}
	}
	if ( null === $kept ) {
		$at = bpsc_draw( $card['prizes'] );
		$to = $at < 0 ? 'none' : $card['prizes'][ $at ]['id'];
		bpsc_count( $id, $to );
		if ( $length ) {
			$until = time() + $length;
			setcookie(
				$cookie,
				$to . '.' . $until . '.' . bpsc_sign( $id, $to, $until ),
				array(
					'expires'  => $until,
					'path'     => COOKIEPATH ? COOKIEPATH : '/',
					'domain'   => COOKIE_DOMAIN ? COOKIE_DOMAIN : '',
					'secure'   => is_ssl(),
					'httponly' => true,
					'samesite' => 'Lax',
				)
			);
		}
	}

	$out = array( 'win' => $at >= 0 );
	if ( $at >= 0 ) {
		$out['picture'] = $at % 6 + 1;
		$out['prize']   = $card['prizes'][ $at ]['label'];
		$out['code']    = $card['prizes'][ $at ]['code'];
	}
	$response = new WP_REST_Response( $out );
	$response->header( 'Cache-Control', 'no-store' );
	return $response;
}

/** Signature that stops visitors from writing their own winning cookie. */
function bpsc_sign( $id, $prize, $until ) {
	return substr( hash_hmac( 'sha256', $id . '|' . $prize . '|' . $until, wp_salt( 'nonce' ) ), 0, 32 );
}
