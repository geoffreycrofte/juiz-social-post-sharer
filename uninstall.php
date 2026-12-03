<?php
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
    exit();
}

/**
 * Cleans Site(s) options.
 */
delete_option( 'juiz_SPS_settings' );
delete_site_option( 'juiz_SPS_settings' );

/**
 * Cleans cached data (transients).
 */
delete_transient( 'juiz-social-post-sharer-skin-shop-markup' );
delete_transient( 'juiz-social-post-sharer-skin-shop-markup-v2' );
delete_transient( 'juiz-social-post-sharer-changelog' );
delete_transient( 'jsps-most-shared-posts' );

/**
 * Cleans the share totals (computed from the counters, which are kept).
 */
delete_post_meta_by_key( '_jsps_total_shares' );
delete_option( 'jsps_share_totals_ready' );

/**
 * Cleans user options.
 */
$users = get_users(array(
	'role__in' => array( 'administrator' ),
));

if ( is_array( $users ) ) {
	foreach ($users as $user) {
		delete_user_option( $user->ID, 'juiz_SPS_settings', false ); // false stands for blog specific (not global)
	}
}
