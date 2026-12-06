<?php if ( ! defined( 'ABSPATH' ) ) {
	die( 'Cheatin&#8217; uh?' );
}

/**
 * Verify the nonce and capability of an admin AJAX request, or end it with a JSON error.
 *
 * @param  string $action     The nonce action.
 * @param  string $capability The capability required.
 * @return void
 *
 * @since  2.3.8
 */
function juiz_sps_check_admin_ajax( $action, $capability = 'manage_options' ) {
	$nonce = isset( $_POST['nonce'] ) && is_string( $_POST['nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['nonce'] ) ) : '';

	if ( ! wp_verify_nonce( $nonce, $action ) || ! current_user_can( $capability ) ) {
		wp_send_json_error( array(
			'message' => esc_html__( 'Your session has expired. Reload the page and try again please :)', 'juiz-social-post-sharer' ),
		) );
	}
}

/**
 * Action on Network ordering in theming your buttons bar.
 *
 * @return void
 * @since  2.0.0
 * @since  2.3.8 Admins only, order is sanitized.
 * @author Geoffrey Crofte
 */
add_action( 'wp_ajax_juiz_sps_order_networks', 'juiz_sps_AJAX_order_networks' );

function juiz_sps_AJAX_order_networks() {
	juiz_sps_check_admin_ajax( 'juiz_sps_order_networks' );

	$jsps_options = jsps_get_option();
	$jsps_options['juiz_sps_order'] = juiz_sps_sanitize_network_order( isset( $_POST['order'] ) ? wp_unslash( $_POST['order'] ) : array() );

	if ( jsps_update_option( $jsps_options ) ) {
		wp_send_json_success( array( 'message' => esc_html__( 'New order saved!', 'juiz-social-post-sharer' ) ) );
	}

	wp_send_json_error( array( 'message' => esc_html__( 'Sorry, can’t save the order. Use the Save Changes button.', 'juiz-social-post-sharer' ) ) );
}

/**
 * Action on Notice update removal.
 *
 * @return void
 * @since  2.0.0
 * @since  2.3.8 Logged-in users only, notice ID is sanitized.
 * @author Geoffrey Crofte
 */
add_action( 'wp_ajax_juiz_sps_notice_removal', 'juiz_sps_AJAX_notice_removal' );

function juiz_sps_AJAX_notice_removal() {
	// The notice state is stored per user: any logged-in user can dismiss what they see.
	juiz_sps_check_admin_ajax( 'juiz_sps_notice_removal', 'read' );

	$notice_id = isset( $_POST['notice_id'] ) && is_scalar( $_POST['notice_id'] ) ? substr( sanitize_key( wp_unslash( $_POST['notice_id'] ) ), 0, 40 ) : '';

	if ( '' === $notice_id ) {
		wp_send_json_error( array( 'message' => esc_html__( 'Sorry, can’t save the notice removal. Try again?', 'juiz-social-post-sharer' ) ) );
	}

	$jsps_user_options = jsps_get_user_options();
	$jsps_user_options = is_array( $jsps_user_options ) ? $jsps_user_options : array();
	$jsps_user_options[ 'notice-' . $notice_id ] = 'removed';

	if ( jsps_update_user_options( $jsps_user_options ) ) {
		wp_send_json_success( array( 'message' => esc_html__( 'Notice Removed', 'juiz-social-post-sharer' ) ) );
	}

	wp_send_json_error( array( 'message' => esc_html__( 'Sorry, can’t save the notice removal. Try again?', 'juiz-social-post-sharer' ) ) );
}
