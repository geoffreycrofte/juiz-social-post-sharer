<?php
if ( ! defined( 'ABSPATH' ) ) {
	die( 'Cheatin&#8217; uh?' );
}

/**
 * Settings page UI of 3.0.0: live preview, ordered list of the chosen networks, networks picker,
 * shortcode generator. The data stays the same: `juiz_sps_networks[]` (chosen networks)
 * and `juiz_sps_order[]` (order of every network), saved with the settings form.
 */

/**
 * The kind of each core network, to filter the picker. Custom networks are in `other`.
 *
 * @return array slug => `social`, `messaging`, `tools` or `regional`.
 *
 * @since  3.0.0
 */
function jsps_get_network_kinds() {
	$kinds = array(
		'social'    => array( 'facebook', 'linkedin', 'twitter', 'bluesky', 'mastodon', 'threads', 'reddit', 'pinterest', 'tumblr', 'mix', 'flipboard', 'diigo', 'buffer', 'blogger', 'snapchat', 'livejournal', 'plurk', 'hackernews', 'instapaper', 'meneame' ),
		'messaging' => array( 'whatsapp', 'telegram', 'messenger', 'line', 'viber', 'sms', 'teams', 'mail', 'gmail' ),
		'tools'     => array( 'copylink', 'shareapi', 'print', 'bookmark' ),
		'regional'  => array( 'weibo', 'vk', 'naver', 'kakao', 'qzone', 'douban', 'odnoklassniki', 'mailru', 'xing', 'haneta', 'wykop' ),
	);

	$by_slug = array();
	foreach ( $kinds as $kind => $slugs ) {
		foreach ( $slugs as $slug ) {
			$by_slug[ $slug ] = $kind;
		}
	}

	return $by_slug;
}

/**
 * Labels of the network kinds.
 *
 * @return array
 *
 * @since  3.0.0
 */
function jsps_get_network_kind_labels() {
	return array(
		'social'    => __( 'Social networks', 'juiz-social-post-sharer' ),
		'messaging' => __( 'Messaging & email', 'juiz-social-post-sharer' ),
		'tools'     => __( 'Tools', 'juiz-social-post-sharer' ),
		'regional'  => __( 'Regional', 'juiz-social-post-sharer' ),
		'other'     => __( 'Other', 'juiz-social-post-sharer' ),
	);
}

/**
 * Every network in the saved order, with its visibility from the settings.
 *
 * @return array slug => network data, `visible` set.
 *
 * @since  3.0.0
 */
function jsps_get_networks_for_settings() {
	$options      = jsps_get_option();
	$all_networks = jsps_get_all_registered_networks();

	foreach ( $all_networks as $k => $v ) {
		if ( isset( $options['juiz_sps_networks'][ $k ] ) ) {
			// [ $k ][0] is retro compat from < 2.0.0.
			$all_networks[ $k ]['visible'] = isset( $options['juiz_sps_networks'][ $k ]['visible'] ) ? $options['juiz_sps_networks'][ $k ]['visible'] : $options['juiz_sps_networks'][ $k ][0];
		}
	}

	return jsps_get_displayable_networks( $all_networks, isset( $options['juiz_sps_order'] ) ? $options['juiz_sps_order'] : array() );
}

/**
 * "Your buttons": the chosen networks as an ordered list, quick additions, and the picker of all networks.
 * Each network keeps its fields: `juiz_sps_order[]` (always sent) and `juiz_sps_networks[]` (sent when chosen).
 *
 * @param  array $args Settings field args.
 * @return void
 *
 * @since  3.0.0 Replaces the grid of every network.
 */
function jsps_render_networks_field( $args = array() ) {
	$networks = jsps_get_networks_for_settings();
	$kinds    = jsps_get_network_kinds();
	$labels   = jsps_get_network_kind_labels();
	$field    = JUIZ_SPS_SETTING_NAME;
	$items    = '';
	$picker   = '';
	$chosen   = 0;

	foreach ( $networks as $k => $v ) {
		$name    = isset( $v['name'] ) ? $v['name'] : $k;
		$on      = isset( $v['visible'] ) && 1 === (int) $v['visible'];
		$kind    = isset( $kinds[ $k ] ) ? $kinds[ $k ] : 'other';
		$brand   = jsps_get_network_brand_colors( $k, $v );
		$color   = ' style="--jsps-net-color: ' . esc_attr( $brand[0] ) . '"';
		$icon    = '<span class="jsps-net-icon" aria-hidden="true"' . $color . '>' . jsps_get_network_html_icon( $k, $v ) . '</span>';
		$chosen += $on ? 1 : 0;

		$items .= '<li class="jsps-chosen-item" data-network="' . esc_attr( $k ) . '" data-name="' . esc_attr( $name ) . '"' . ( $on ? '' : ' hidden' ) . '>'
			. '<input type="hidden" name="' . esc_attr( $field ) . '[juiz_sps_order][]" value="' . esc_attr( $k ) . '">'
			. '<input type="hidden" class="jsps-chosen-flag" name="' . esc_attr( $field ) . '[juiz_sps_networks][]" value="' . esc_attr( $k ) . '"' . ( $on ? '' : ' disabled' ) . '>'
			. '<span class="jsps-drag-handle" aria-hidden="true"></span>'
			. $icon
			. '<span class="jsps-chosen-name">' . esc_html( $name ) . '</span>'
			/* translators: %s: name of a social network. */
			. '<button type="button" class="jsps-icon-button" data-move="-1" aria-label="' . esc_attr( sprintf( __( 'Move %s backward', 'juiz-social-post-sharer' ), $name ) ) . '"><span class="dashicons dashicons-arrow-up-alt2" aria-hidden="true"></span></button>'
			/* translators: %s: name of a social network. */
			. '<button type="button" class="jsps-icon-button" data-move="1" aria-label="' . esc_attr( sprintf( __( 'Move %s forward', 'juiz-social-post-sharer' ), $name ) ) . '"><span class="dashicons dashicons-arrow-down-alt2" aria-hidden="true"></span></button>'
			/* translators: %s: name of a social network. */
			. '<button type="button" class="jsps-icon-button is-remove" data-remove aria-label="' . esc_attr( sprintf( __( 'Remove %s', 'juiz-social-post-sharer' ), $name ) ) . '"><span class="dashicons dashicons-no-alt" aria-hidden="true"></span></button>'
			. '</li>';

		$hint = 'shareapi' === $k ? __( 'Share on your favorite apps', 'juiz-social-post-sharer' ) : $labels[ $kind ];

		$picker .= '<li data-kind="' . esc_attr( $kind ) . '" data-search="' . esc_attr( strtolower( remove_accents( $name . ' ' . $k ) ) ) . '">'
			. '<label class="jsps-picker-row"><input type="checkbox" value="' . esc_attr( $k ) . '"' . checked( $on, true, false ) . '>'
			. $icon
			. '<span class="jsps-picker-text"><span class="jsps-picker-name">' . esc_html( $name ) . '</span><span class="jsps-picker-hint">' . esc_html( $hint ) . '</span></span>'
			. '</label></li>';
	}

	echo '<div class="jsps-networks" data-often="' . esc_attr( 'x,whatsapp,mail,copylink,mastodon,threads,reddit,telegram,pinterest' ) . '">'
		. '<ol class="jsps-chosen" aria-label="' . esc_attr__( 'Your buttons, in order', 'juiz-social-post-sharer' ) . '">' . $items . '</ol>'
		. '<p class="jsps-chosen-empty"' . ( $chosen ? ' hidden' : '' ) . '>' . esc_html__( 'No button yet: add your first networks below.', 'juiz-social-post-sharer' ) . '</p>'
		. '<div class="jsps-often"><span class="jsps-often-label">' . esc_html__( 'Often added:', 'juiz-social-post-sharer' ) . '</span><span class="jsps-often-list"></span>'
		/* translators: %d: number of networks. */
		. '<button type="button" class="button jsps-open-picker" aria-haspopup="dialog">' . esc_html( sprintf( __( 'All %d networks…', 'juiz-social-post-sharer' ), count( $networks ) ) ) . '</button></div>'
		. '<p class="screen-reader-text jsps-networks-status" role="status"></p>'
		. '</div>';

	// The picker: checkboxes without name, applied to the list above by "Update my buttons".
	echo '<dialog class="jsps-picker" aria-labelledby="jsps-picker-title">'
		. '<div class="jsps-picker-head"><h3 id="jsps-picker-title">' . esc_html__( 'Choose your networks', 'juiz-social-post-sharer' ) . '</h3>'
		. '<button type="button" class="jsps-icon-button jsps-picker-close" aria-label="' . esc_attr__( 'Close', 'juiz-social-post-sharer' ) . '"><span class="dashicons dashicons-no-alt" aria-hidden="true"></span></button></div>'
		. '<div class="jsps-picker-tools">'
		. '<label class="jsps-picker-search">' . esc_html__( 'Search a network', 'juiz-social-post-sharer' ) . '<input type="search" autocomplete="off"></label>'
		. '<div class="jsps-picker-kinds" role="group" aria-label="' . esc_attr__( 'Filter by kind', 'juiz-social-post-sharer' ) . '">'
		. '<button type="button" aria-pressed="true" data-kind="">' . esc_html__( 'All', 'juiz-social-post-sharer' ) . '</button>';

	foreach ( $labels as $kind => $label ) {
		if ( 'other' !== $kind || in_array( 'other', array_map( function ( $k ) use ( $kinds ) { return isset( $kinds[ $k ] ) ? $kinds[ $k ] : 'other'; }, array_keys( $networks ) ), true ) ) {
			echo '<button type="button" aria-pressed="false" data-kind="' . esc_attr( $kind ) . '">' . esc_html( $label ) . '</button>';
		}
	}

	echo '</div></div>'
		. '<ul class="jsps-picker-list">' . $picker . '</ul>'
		. '<div class="jsps-picker-none" hidden><p>' . sprintf(
			/* translators: 1 and 2: strong tags, 3 and 4: link to the roadmap. */
			__( '%sYou don’t see your favorite network here?%s I might be already working on it! You can see the list of incoming network support, or suggest new ones. If you are a developer, you can also build your own one. You can also see our %sroadmap%s.', 'juiz-social-post-sharer' ),
			'<strong>',
			'</strong><br>',
			'<a href="' . esc_url( jsps_get_roadmap_url() ) . '">',
			'</a>'
		) . '</p><p>'
		. '<a class="button" href="' . esc_url( jsps_get_issue() ) . '">' . esc_html__( 'Suggest new one', 'juiz-social-post-sharer' ) . '</a> '
		. '<a class="button" href="' . esc_url( jsps_get_public_website( 'doc/tutorial-create-a-custom-button.html', array( 'source' => 'wp-plugin', 'medium' => 'settings', 'campaign' => 'create-your-own' ) ) ) . '">' . esc_html__( 'Create your own', 'juiz-social-post-sharer' ) . '</a>'
		. '</p></div>'
		. '<div class="jsps-picker-foot"><p class="jsps-picker-count" role="status"></p>'
		. '<button type="button" class="button jsps-picker-cancel">' . esc_html__( 'Cancel' ) . '</button>'
		. '<button type="button" class="button button-primary jsps-picker-apply">' . esc_html__( 'Update my buttons', 'juiz-social-post-sharer' ) . '</button></div>'
		. '</dialog>';
}

/**
 * The CSS file of each skin, for the live previews (https when the admin is).
 *
 * @return array slug => CSS URL.
 *
 * @since  3.0.0
 */
function jsps_get_skins_css_urls() {
	$prefix = ( defined( 'WP_DEBUG' ) && WP_DEBUG === true ) ? '' : '.min';
	$urls   = array();

	foreach ( jsps_get_core_skins() + jsps_get_custom_skins() as $slug => $skin ) {
		$url            = isset( $skin['css_url'] ) ? $skin['css_url'] : JUIZ_SPS_SKINS_FOLDER . $slug . '/style' . $prefix . '.css';
		$urls[ $slug ] = set_url_scheme( $url );
	}

	return $urls;
}

/**
 * The markup of the buttons of every network, as the visitors get it: cloned by the live previews (admin.js),
 * which show the chosen networks in their order.
 *
 * @return string
 *
 * @since  3.0.0
 */
function jsps_get_preview_template() {
	if ( ! function_exists( 'get_juiz_sps' ) ) {
		include_once dirname( JUIZ_SPS_FILE ) . '/inc/front/buttons.php';
	}

	if ( ! function_exists( 'get_juiz_sps' ) ) {
		return '';
	}

	// Every network, as a shortcode (no post needed), counters off.
	$markup = get_juiz_sps( array_keys( jsps_get_all_registered_networks() ), 0, 0, 1, home_url( '/' ) );

	return '<template id="jsps-preview-template">' . $markup . '</template>';
}

/**
 * The live preview band, at the top of the "Style & buttons" tab.
 *
 * @return string
 *
 * @since  3.0.0
 */
function jsps_get_preview_band() {
	return '<section class="jsps-preview" aria-labelledby="jsps-preview-title">'
		. '<div class="jsps-preview-text"><h3 id="jsps-preview-title">' . esc_html__( 'Preview' ) . '</h3>'
		. '<p>' . esc_html__( 'As your visitors will see it: hover and focus the buttons to try them. Follows every change below, saved or not.', 'juiz-social-post-sharer' ) . '</p></div>'
		. '<div class="jsps-preview-stage"><p class="jsps-preview-sample" aria-hidden="true">' . esc_html__( '…and that’s how we got there. Thanks for reading!', 'juiz-social-post-sharer' ) . '</p>'
		. '<div class="jsps-preview-host" data-jsps-preview="main"></div></div>'
		. '</section>';
}

/**
 * The shortcode of the chosen networks, with a Copy button (updated by admin.js).
 *
 * @return void
 *
 * @since  3.0.0 Replaces the shortcode box under every tab.
 */
function jsps_render_shortcode_field() {
	$chosen = array();
	foreach ( jsps_get_networks_for_settings() as $k => $v ) {
		if ( isset( $v['visible'] ) && 1 === (int) $v['visible'] ) {
			$chosen[] = $k;
		}
	}

	echo '<p class="jsps-field-intro" id="jsps-shortcode-desc">' . sprintf( __( 'You can use %s[juiz_sps]%s or %s[juiz_social]%s shortcode with an optional attribute "buttons" listing the social networks you want.', 'juiz-social-post-sharer' ), '<code>', '</code>', '<code>', '</code>' ) . '</p>'
		. '<div class="jsps-shortcode"><code class="jsps-shortcode-code">[juiz_sps buttons="' . esc_html( implode( ', ', $chosen ) ) . '"]</code>'
		. '<button type="button" class="button jsps-copy-shortcode" aria-describedby="jsps-shortcode-desc">' . esc_html__( 'Copy', 'juiz-social-post-sharer' ) . '</button></div>';
}

/**
 * The support block of the sidebar.
 *
 * @return string
 *
 * @since  3.0.0 Replaces the "Thanks!" sidebar.
 */
function jsps_get_support_block() {
	$new_tab = '<span class="screen-reader-text"> ' . esc_html__( '(opens a new tab)', 'juiz-social-post-sharer' ) . '</span>';
	$donate  = array(
		'Paypal'          => array( jsps_get_paypal_url(), 'dashicons-heart', __( 'Paypal', 'juiz-social-post-sharer' ) ),
		'Revolut'         => array( 'https://revolut.me/crofte?note=WP%20Plugin%20Nobs', 'dashicons-money-alt', __( 'Revolut', 'juiz-social-post-sharer' ) ),
		'Buy Me a Coffee' => array( 'https://www.buymeacoffee.com/geoffreycrofte', 'dashicons-coffee', __( 'Buy me a Coffee', 'juiz-social-post-sharer' ) ),
	);

	$out = '<aside class="jsps-support" aria-labelledby="jsps-support-title">'
		. '<h2 id="jsps-support-title">' . esc_html__( 'Thanks!', 'juiz-social-post-sharer' ) . '</h2>'
		. '<p>' . esc_html__( 'Like it? Support this plugin! Thank you 😊', 'juiz-social-post-sharer' ) . '</p>'
		. '<h3>' . esc_html__( 'Donations', 'juiz-social-post-sharer' ) . '</h3>'
		. '<div class="jsps-support-actions is-donate">';

	foreach ( $donate as $service => $link ) {
		/* translators: %s: name of a payment service. */
		$out .= '<a target="_blank" rel="noopener" href="' . esc_url( $link[0] ) . '" aria-label="' . esc_attr( sprintf( __( 'Donate with %s', 'juiz-social-post-sharer' ), $service ) . ' ' . __( '(opens a new tab)', 'juiz-social-post-sharer' ) ) . '"><span class="dashicons ' . esc_attr( $link[1] ) . '" aria-hidden="true"></span>' . esc_html( $link[2] ) . '</a>';
	}

	$out .= '</div>'
		. '<h3>' . esc_html__( 'Contribute', 'juiz-social-post-sharer' ) . '</h3>'
		. '<div class="jsps-support-actions">'
		. '<a target="_blank" rel="noopener" href="https://wordpress.org/support/plugin/juiz-social-post-sharer/reviews/?rate=5#new-post"><span class="dashicons dashicons-star-filled" aria-hidden="true"></span>' . esc_html__( 'Rate it', 'juiz-social-post-sharer' ) . $new_tab . '</a>'
		. '<a target="_blank" rel="noopener" href="https://translate.wordpress.org/projects/wp-plugins/juiz-social-post-sharer/"><span class="dashicons dashicons-translation" aria-hidden="true"></span>' . esc_html__( 'Translate it', 'juiz-social-post-sharer' ) . $new_tab . '</a>'
		. jsps_get_share_plugin_button( 'jsps-support-share' )
		. '</div>'
		. '<h3>' . esc_html__( 'Extras', 'juiz-social-post-sharer' ) . '</h3>'
		. '<p>' . esc_html__( 'Support the plugin with a premium skin or module.', 'juiz-social-post-sharer' ) . '</p>'
		. '<div class="jsps-support-actions"><a class="jsps-support-main" href="#jsps-extras">' . esc_html__( 'See the Extras tab', 'juiz-social-post-sharer' ) . '</a></div>'
		. '</aside>';

	return $out;
}
