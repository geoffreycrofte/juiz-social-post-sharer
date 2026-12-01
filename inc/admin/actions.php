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

/**
 * Build the skin shop HTML from the products returned by the API.
 * Everything coming from the remote API is escaped.
 *
 * @param  array  $list Products list.
 * @return string       The HTML markup.
 *
 * @since  2.3.8
 */
function juiz_sps_get_skin_shop_markup( $list ) {
	$markup = '';

	foreach ( $list as $k => $v ) {
		if ( ! is_object( $v ) ) {
			continue;
		}

		$get = function ( $prop ) use ( $v ) {
			return isset( $v->$prop ) && is_scalar( $v->$prop ) ? (string) $v->$prop : '';
		};

		$markup .= '
			<li id="theme-' . esc_attr( sanitize_key( $k ) ) . '" style="--bg: url(' . esc_attr( esc_url( $get( 'banner_low' ) ) ) . '); --bg2x: url(' . esc_attr( esc_url( $get( 'banner_high' ) ) ) . ');">
				<article>
					<header role="banner" class="jsps-skin-item-banner"></header>
					<div class="jsps-skin-item-content">
						<h1 class="jsps-skin-item-name">' . esc_html( $get( 'name' ) ) . '</h1>
						<p class="jsps-skin-item-excerpt">' . esc_html( wp_strip_all_tags( $get( 'short_desc' ) ) ) . '</p>
						<div class="jsps-skin-item-description jsps-hidden" aria-hidden="true">' . wp_kses_post( $get( 'description' ) ) . '</div>
					</div>
					<div class="jsps-skin-item-actions">
						<button disabled type="button" class="button jsps-button" data-version="' . esc_attr( $get( 'version' ) ) . '" data-tested="' . esc_attr( $get( 'tested' ) ) . '" data-url="' . esc_url( $get( 'description_url' ) ) . '" data-price="' . esc_attr( $get( 'price' ) ) . '">' . esc_html__( 'Available Soon', 'juiz-social-post-sharer' ) . '</button>
					</div>
				</article>
			</li>';
	}

	if ( '' === $markup ) {
		return '';
	}

	return '<ul class="jsps-skin-list">' . $markup . '</ul>
	<p class="jsps-more-to-come">' . esc_html__( 'and way more to come 😜', 'juiz-social-post-sharer' ) . '</p>';
}

/**
 * Action on Skin Loading Action.
 *
 * @return void
 * @since  2.0.0
 * @since  2.3.8 Admins only, remote data escaped, failures cached.
 * @author Geoffrey Crofte
 */
add_action( 'wp_ajax_juiz_sps_skin_loading', 'juiz_sps_AJAX_skin_loading' );

function juiz_sps_AJAX_skin_loading() {
	juiz_sps_check_admin_ajax( 'juiz_sps_skin_loading' );

	$transient = JUIZ_SPS_SLUG . '-skin-shop-markup-v2'; // v2: markup is now escaped, ignore older cache.
	$error_msg = esc_html__( 'The call to our last skins failed, sorry for that. It’s temporary, please come back later.', 'juiz-social-post-sharer' );
	$markup    = get_transient( $transient );

	if ( false === $markup ) {
		$api_url         = 'https://sharebuttons.social/api/license-manager/v1';
		$license_manager = new Nobs_License_Manager_Client( array( 'api_url' => $api_url ) );
		$list            = $license_manager->get_all_products();
		$markup          = is_array( $list ) ? juiz_sps_get_skin_shop_markup( $list ) : '';

		// Cache failures for 1 hour so the API isn't called on every visit of the tab.
		set_transient( $transient, $markup, '' === $markup ? HOUR_IN_SECONDS : 2 * DAY_IN_SECONDS );
	}

	if ( '' === $markup ) {
		wp_send_json_error( array( 'message' => $error_msg ) );
	}

	wp_send_json_success( array(
		'message' => esc_html__( 'Success', 'juiz-social-post-sharer' ),
		'html'    => $markup,
	) );
}
