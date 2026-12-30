<?php
/**
 * Removes all scratch cards and their results when the plugin is deleted.
 *
 * @package Brandiplay_Scratch_Card
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

$bpsc_ids = get_posts(
	array(
		'post_type'   => 'bpsc_card',
		'post_status' => array( 'publish', 'future', 'draft', 'pending', 'private', 'trash', 'auto-draft' ),
		'numberposts' => -1,
		'fields'      => 'ids',
	)
);
foreach ( $bpsc_ids as $bpsc_id ) {
	wp_delete_post( $bpsc_id, true );
}
