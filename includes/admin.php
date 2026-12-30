<?php
/**
 * The settings form, the results in the list, and the page about more games.
 *
 * @package Brandiplay_Scratch_Card
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'add_meta_boxes_' . BPSC_TYPE,
	function () {
		add_meta_box( 'bpsc-settings', __( 'Your scratch card', 'brandiplay-scratch-card-coupons' ), 'bpsc_form', BPSC_TYPE, 'normal', 'high' );
		add_meta_box( 'bpsc-use', __( 'Show it on your site', 'brandiplay-scratch-card-coupons' ), 'bpsc_use_box', BPSC_TYPE, 'side' );
	}
);

/** Loads scripts and styles on our own screens only. */
add_action(
	'admin_enqueue_scripts',
	function ( $hook ) {
		$screen = get_current_screen();
		if ( ! $screen || BPSC_TYPE !== $screen->post_type ) {
			return;
		}
		wp_enqueue_style( 'bpsc-admin', BPSC_URL . 'assets/admin.css', array( 'bpsc-card' ), BPSC_VERSION );
		if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
			return;
		}
		wp_enqueue_media();
		wp_enqueue_script( 'bpsc-admin', BPSC_URL . 'assets/admin.js', array( 'bpsc-card' ), BPSC_VERSION, true );
		$texts = array();
		foreach ( array_keys( bpsc_texts() ) as $lang ) {
			$texts[ $lang ] = bpsc_public_config( array_merge( bpsc_defaults(), array( 'lang' => $lang ) ) )['t'];
		}
		wp_localize_script(
			'bpsc-admin',
			'bpscAdmin',
			array(
				'art'   => BPSC_URL . 'assets/art/',
				'texts' => $texts,
				'pick'  => __( 'Choose your logo', 'brandiplay-scratch-card-coupons' ),
				/* translators: %s: a number between 0 and 100 */
				'rest'  => __( 'Chance of no prize: %s%', 'brandiplay-scratch-card-coupons' ),
				'over'  => __( 'The chances add up to more than 100%, so every card wins and they count as shares.', 'brandiplay-scratch-card-coupons' ),
			)
		);
	}
);

/** Prints a list as options of a select field. */
function bpsc_options( $list, $current ) {
	foreach ( $list as $key => $name ) {
		printf( '<option value="%s"%s>%s</option>', esc_attr( $key ), selected( $key, $current, false ), esc_html( $name ) );
	}
}

/** The settings form with its preview. */
function bpsc_form( $post ) {
	$c      = bpsc_get( $post->ID );
	$logo   = $c['logo'] ? wp_get_attachment_image_url( $c['logo'], 'medium' ) : '';
	$prizes = $c['prizes'] ? $c['prizes'] : array(
		array(
			'id'     => '',
			'label'  => '',
			'code'   => '',
			'chance' => '',
		),
	);
	$heads  = array( __( 'Prize', 'brandiplay-scratch-card-coupons' ), __( 'Coupon code', 'brandiplay-scratch-card-coupons' ), __( 'Chance %', 'brandiplay-scratch-card-coupons' ), __( 'Given', 'brandiplay-scratch-card-coupons' ) );
	wp_nonce_field( 'bpsc_save', 'bpsc_nonce' );
	?>
	<div class="bpsc-form">
		<div>
			<h3><?php esc_html_e( 'Prizes', 'brandiplay-scratch-card-coupons' ); ?></h3>
			<table class="bpsc-prizes">
				<thead><tr>
					<?php foreach ( $heads as $head ) : ?>
						<th scope="col"><?php echo esc_html( $head ); ?></th>
					<?php endforeach; ?>
					<th></th>
				</tr></thead>
				<tbody>
				<?php foreach ( $prizes as $i => $p ) : ?>
					<tr>
						<td data-label="<?php echo esc_attr( $heads[0] ); ?>"><input type="hidden" name="bpsc[prizes][<?php echo (int) $i; ?>][id]" value="<?php echo esc_attr( $p['id'] ); ?>"><input type="text" class="bpsc-label" maxlength="90" aria-label="<?php echo esc_attr( $heads[0] ); ?>" name="bpsc[prizes][<?php echo (int) $i; ?>][label]" value="<?php echo esc_attr( $p['label'] ); ?>"></td>
						<td data-label="<?php echo esc_attr( $heads[1] ); ?>"><input type="text" class="bpsc-code-in" maxlength="60" list="bpsc-coupons" aria-label="<?php echo esc_attr( $heads[1] ); ?>" name="bpsc[prizes][<?php echo (int) $i; ?>][code]" value="<?php echo esc_attr( $p['code'] ); ?>"></td>
						<td class="bpsc-num" data-label="<?php echo esc_attr( $heads[2] ); ?>"><input type="text" inputmode="decimal" class="bpsc-chance" aria-label="<?php echo esc_attr( $heads[2] ); ?>" name="bpsc[prizes][<?php echo (int) $i; ?>][chance]" value="<?php echo esc_attr( $p['chance'] ); ?>"></td>
						<td class="bpsc-out" data-label="<?php echo esc_attr( $heads[3] ); ?>"><?php echo $p['id'] ? (int) bpsc_counted( $post->ID, $p['id'] ) : 0; ?></td>
						<td><button type="button" class="button-link button-link-delete bpsc-del" aria-label="<?php esc_attr_e( 'Remove prize', 'brandiplay-scratch-card-coupons' ); ?>"><span class="dashicons dashicons-trash" aria-hidden="true"></span></button></td>
					</tr>
				<?php endforeach; ?>
				</tbody>
			</table>
			<datalist id="bpsc-coupons">
				<?php foreach ( bpsc_coupons() as $code ) : ?>
					<option value="<?php echo esc_attr( $code ); ?>"></option>
				<?php endforeach; ?>
			</datalist>
			<p><button type="button" class="button" id="bpsc-add"><?php esc_html_e( 'Add a prize', 'brandiplay-scratch-card-coupons' ); ?></button> <strong id="bpsc-rest"></strong></p>
			<p class="description"><?php esc_html_e( 'Create the coupon in your shop first and limit how often it can be used there. The code appears only after a visitor has scratched the card.', 'brandiplay-scratch-card-coupons' ); ?></p>

			<h3><?php esc_html_e( 'Look', 'brandiplay-scratch-card-coupons' ); ?></h3>
			<div class="bpsc-fields">
				<label><?php esc_html_e( 'Headline', 'brandiplay-scratch-card-coupons' ); ?><input type="text" maxlength="80" name="bpsc[headline]" value="<?php echo esc_attr( $c['headline'] ); ?>"></label>
				<label><?php esc_html_e( 'Business name', 'brandiplay-scratch-card-coupons' ); ?><input type="text" maxlength="60" name="bpsc[brand]" value="<?php echo esc_attr( $c['brand'] ); ?>"></label>
				<div><strong><?php esc_html_e( 'Logo', 'brandiplay-scratch-card-coupons' ); ?></strong>
					<div class="bpsc-logo-row"><img id="bpsc-logo-img" alt=""<?php echo $logo ? ' src="' . esc_url( $logo ) . '"' : ' hidden'; ?>><input type="hidden" id="bpsc-logo" name="bpsc[logo]" value="<?php echo (int) $c['logo']; ?>"><button type="button" class="button" id="bpsc-pick"><?php esc_html_e( 'Choose', 'brandiplay-scratch-card-coupons' ); ?></button><button type="button" class="button-link" id="bpsc-unpick"><?php esc_html_e( 'Remove', 'brandiplay-scratch-card-coupons' ); ?></button></div>
				</div>
				<label><?php esc_html_e( 'Pictures', 'brandiplay-scratch-card-coupons' ); ?><select name="bpsc[theme]"><?php bpsc_options( bpsc_themes(), $c['theme'] ); ?></select></label>
				<label><?php esc_html_e( 'Card and button colour', 'brandiplay-scratch-card-coupons' ); ?><input type="color" name="bpsc[color]" value="<?php echo esc_attr( $c['color'] ); ?>"></label>
				<label><?php esc_html_e( 'Background colour', 'brandiplay-scratch-card-coupons' ); ?><input type="color" name="bpsc[bg]" value="<?php echo esc_attr( $c['bg'] ); ?>"></label>
			</div>

			<h3><?php esc_html_e( 'Rules and button', 'brandiplay-scratch-card-coupons' ); ?></h3>
			<div class="bpsc-fields">
				<label><?php esc_html_e( 'How often can one visitor play?', 'brandiplay-scratch-card-coupons' ); ?><select name="bpsc[period]"><?php bpsc_options( bpsc_periods(), $c['period'] ); ?></select></label>
				<label><?php esc_html_e( 'Language of the card', 'brandiplay-scratch-card-coupons' ); ?><select name="bpsc[lang]"><?php bpsc_options( array_map( 'reset', bpsc_texts() ), $c['lang'] ); ?></select></label>
				<label><?php esc_html_e( 'Button text (optional)', 'brandiplay-scratch-card-coupons' ); ?><input type="text" maxlength="40" name="bpsc[cta_text]" value="<?php echo esc_attr( $c['cta_text'] ); ?>" placeholder="<?php esc_attr_e( 'Go to the shop', 'brandiplay-scratch-card-coupons' ); ?>"></label>
				<label><?php esc_html_e( 'Button link', 'brandiplay-scratch-card-coupons' ); ?><input type="url" name="bpsc[cta_url]" value="<?php echo esc_attr( $c['cta_url'] ); ?>" placeholder="https://"></label>
			</div>
			<p><label><input type="checkbox" id="bpsc-credit" name="bpsc[credit]" value="1"<?php checked( $c['credit'], 1 ); ?>> <?php esc_html_e( 'Show a small “Scratch card by Brandiplay” link under the card', 'brandiplay-scratch-card-coupons' ); ?></label></p>
		</div>
		<div class="bpsc-preview">
			<h3><?php esc_html_e( 'Try it', 'brandiplay-scratch-card-coupons' ); ?></h3>
			<div id="bpsc-preview" class="bpsc-card"></div>
			<button type="button" class="button" id="bpsc-again"><?php esc_html_e( 'New card', 'brandiplay-scratch-card-coupons' ); ?></button>
		</div>
	</div>
	<?php
}

/** Codes of the newest WooCommerce coupons, offered while typing. */
function bpsc_coupons() {
	if ( ! post_type_exists( 'shop_coupon' ) || ! current_user_can( 'edit_shop_coupons' ) ) {
		return array();
	}
	return wp_list_pluck(
		get_posts(
			array(
				'post_type'   => 'shop_coupon',
				'post_status' => 'publish',
				'numberposts' => 50,
			)
		),
		'post_title'
	);
}

/** Shortcode and results next to the form. */
function bpsc_use_box( $post ) {
	if ( 'auto-draft' === $post->post_status ) {
		echo '<p>' . esc_html__( 'Publish the card, then add the “Scratch card” block to any page.', 'brandiplay-scratch-card-coupons' ) . '</p>';
		return;
	}
	echo '<p>' . esc_html__( 'Add the “Scratch card” block to a page, or paste this shortcode:', 'brandiplay-scratch-card-coupons' ) . '</p>';
	printf( '<p><input type="text" readonly class="widefat code" value="%s" aria-label="%s" onfocus="this.select()"></p>', esc_attr( '[scratch_card id="' . $post->ID . '"]' ), esc_attr__( 'Shortcode', 'brandiplay-scratch-card-coupons' ) );
	echo '<p>' . esc_html( bpsc_results( $post->ID ) ) . '</p>';
}

/** One line of results. */
function bpsc_results( $post_id ) {
	$wins = 0;
	foreach ( (array) get_post_meta( $post_id ) as $key => $values ) {
		if ( 0 === strpos( $key, '_bpsc_n_' ) && '_bpsc_n_none' !== $key ) {
			$wins += (int) $values[0];
		}
	}
	/* translators: 1: number of cards played, 2: number of cards with a prize */
	return sprintf( __( 'Cards played: %1$s. With a prize: %2$s.', 'brandiplay-scratch-card-coupons' ), number_format_i18n( $wins + bpsc_counted( $post_id, 'none' ) ), number_format_i18n( $wins ) );
}

add_action(
	'save_post_' . BPSC_TYPE,
	function ( $post_id ) {
		if ( ! isset( $_POST['bpsc_nonce'], $_POST['bpsc'] ) || ! is_array( $_POST['bpsc'] ) || ! wp_verify_nonce( sanitize_key( $_POST['bpsc_nonce'] ), 'bpsc_save' ) ) {
			return;
		}
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- bpsc_clean() checks every field on its own.
		update_post_meta( $post_id, '_bpsc', wp_slash( bpsc_clean( wp_unslash( $_POST['bpsc'] ) ) ) );
	}
);

add_filter(
	'manage_' . BPSC_TYPE . '_posts_columns',
	function ( $columns ) {
		$date = isset( $columns['date'] ) ? $columns['date'] : '';
		unset( $columns['date'] );
		$columns['bpsc_code']    = __( 'Shortcode', 'brandiplay-scratch-card-coupons' );
		$columns['bpsc_results'] = __( 'Results', 'brandiplay-scratch-card-coupons' );
		$columns['date']         = $date;
		return $columns;
	}
);
add_action(
	'manage_' . BPSC_TYPE . '_posts_custom_column',
	function ( $column, $post_id ) {
		if ( 'bpsc_code' === $column ) {
			echo '<code>' . esc_html( '[scratch_card id="' . $post_id . '"]' ) . '</code>';
		} elseif ( 'bpsc_results' === $column ) {
			echo esc_html( bpsc_results( $post_id ) );
		}
	},
	10,
	2
);

add_action(
	'admin_menu',
	function () {
		add_submenu_page( 'edit.php?post_type=' . BPSC_TYPE, __( 'More games', 'brandiplay-scratch-card-coupons' ), __( 'More games', 'brandiplay-scratch-card-coupons' ), 'edit_pages', 'bpsc-more', 'bpsc_more_page' );
	}
);

/** Explains the games made on brandiplay.com and how to show them here. */
function bpsc_more_page() {
	$games = array(
		'catch'  => array( __( 'Catch', 'brandiplay-scratch-card-coupons' ), __( 'Players catch falling treats in a basket in your colour.', 'brandiplay-scratch-card-coupons' ) ),
		'pop'    => array( __( 'Quick tap', 'brandiplay-scratch-card-coupons' ), __( 'Players tap your products before they hide.', 'brandiplay-scratch-card-coupons' ) ),
		'memory' => array( __( 'Pairs', 'brandiplay-scratch-card-coupons' ), __( 'Players find six pairs before the time is up.', 'brandiplay-scratch-card-coupons' ) ),
	);
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'More games for your shop', 'brandiplay-scratch-card-coupons' ); ?></h1>
		<p><?php esc_html_e( 'The scratch card in this plugin is free and complete. On brandiplay.com you can also make these games with your logo and reward. Trying them is free, and publishing one is a single payment without a subscription.', 'brandiplay-scratch-card-coupons' ); ?></p>
		<div class="bpsc-games">
			<?php foreach ( $games as $key => $game ) : ?>
				<div><img src="<?php echo esc_url( BPSC_URL . 'assets/shot-' . $key . '.webp' ); ?>" alt=""><h2><?php echo esc_html( $game[0] ); ?></h2><p><?php echo esc_html( $game[1] ); ?></p></div>
			<?php endforeach; ?>
		</div>
		<p><a class="button button-primary" href="https://brandiplay.com/make" target="_blank" rel="noopener"><?php esc_html_e( 'Make a game on brandiplay.com', 'brandiplay-scratch-card-coupons' ); ?></a></p>
		<h2><?php esc_html_e( 'Show your game on this site', 'brandiplay-scratch-card-coupons' ); ?></h2>
		<p><?php esc_html_e( 'Paste this shortcode into a page and replace the address with the link of your game:', 'brandiplay-scratch-card-coupons' ); ?></p>
		<p><code>[brandiplay_game id="https://brandiplay.com/g/your-game"]</code></p>
	</div>
	<?php
}
