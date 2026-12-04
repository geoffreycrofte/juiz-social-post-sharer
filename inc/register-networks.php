<?php if ( ! defined( 'ABSPATH' ) ) {
	die( 'Cheatin&#8217; uh?' );
}

/**
 * Register default networks.
 * 
 * @param  (array) $core_networks Empty Array of initial Core Networks
 * @return (array)                Filtered array of Core Networks
 *
 * @since  2.0.0
 * @author  Geoffrey Crofte
 */
function jsps_register_core_networks( $core_networks ) {

	$core_networks = array(
		'diigo'    => array(
			'name'    => _x( 'Diigo', 'Button Name', 'juiz-social-post-sharer' ),
			'visible' => 0,
		),
		'evernote'    => array(
			'name'    => _x( 'Evernote', 'Button Name', 'juiz-social-post-sharer' ),
			'visible' => 0,
		),
		'facebook'    => array(
			'name'    => _x( 'Facebook', 'Button Name', 'juiz-social-post-sharer' ),
			'visible' => 1,
		),
		'linkedin'    => array(
			'name'    => _x( 'LinkedIn', 'Button Name', 'juiz-social-post-sharer' ),
			'visible' => 0,
		),
		'mix'    => array(
			'name'    => _x( 'Mix', 'Button Name', 'juiz-social-post-sharer' ),
			'visible' => 0,
		),
		'pinterest'   => array(
			'name'    => _x( 'Pinterest', 'Button Name', 'juiz-social-post-sharer' ),
			'visible' => 0,
		),
		/*'pocket'   => array(
			'name'    => _x( 'Pocket', 'Button Name', 'juiz-social-post-sharer' ),
			'visible' => 0,
		),*/
		'reddit'      => array(
			'name'    => _x( 'Reddit', 'Button Name', 'juiz-social-post-sharer' ),
			'visible' => 0,
		),
		'twitter'     => array(
			'name'    => _x( 'X', 'Button Name', 'juiz-social-post-sharer' ),
			'visible' => 0,
		),
		'tumblr'      => array(
			'name'    => _x( 'Tumblr', 'Button Name', 'juiz-social-post-sharer' ),
			'visible' => 0,
		),
		'viadeo'      => array(
			'name'    => _x( 'Viadeo', 'Button Name', 'juiz-social-post-sharer' ),
			'visible' => 0,
		),
		'vk'          => array(
			'name'    => _x( 'VKontakte', 'Button Name', 'juiz-social-post-sharer' ),
			'visible' => 0,
		),
		'weibo'       => array(
			'name'    => _x( 'Weibo', 'Button Name', 'juiz-social-post-sharer' ),
			'visible' => 0,
		),
		'whatsapp'    => array(
			'name'    => _x( 'WhatsApp', 'Button Name', 'juiz-social-post-sharer' ),
			'visible' => 0,
		),
		'telegram'  => array(
			'name'    => _x( 'Telegram', 'Button Name', 'juiz-social-post-sharer' ),
			'visible' => 0,
			// Since 2.4.0: SVG icon (Simple Icons, CC0) and accessible brand colors (4.5:1 on white).
			'icon'    => JUIZ_SPS_PLUGIN_URL . 'skins/common/icons/telegram.svg',
			'color'   => '#1D7DAD',
			'hcolor'  => '#18678E',
		),
		'gmail'     => array(
			'name'    => _x( 'Gmail', 'Button Name', 'juiz-social-post-sharer' ),
			'visible' => 0,
			// Since 2.4.0: SVG icon (Simple Icons, CC0) and accessible brand colors (4.5:1 on white).
			'icon'    => JUIZ_SPS_PLUGIN_URL . 'skins/common/icons/gmail.svg',
			'color'   => '#D73E31',
			'hcolor'  => '#B03328',
		),
		'flipboard' => array(
			'name'    => _x( 'Flipboard', 'Button Name', 'juiz-social-post-sharer' ),
			'visible' => 0,
			// Since 2.4.0: SVG icon (Simple Icons, CC0) and accessible brand colors (4.5:1 on white).
			'icon'    => JUIZ_SPS_PLUGIN_URL . 'skins/common/icons/flipboard.svg',
			'color'   => '#E12828',
			'hcolor'  => '#B92121',
		),
		'bluesky'   => array(
			'name'    => _x( 'Bluesky', 'Button Name', 'juiz-social-post-sharer' ),
			'visible' => 1,
			// Since 2.4.0: SVG icon (Simple Icons, CC0) and accessible brand colors (4.5:1 on white).
			'icon'    => JUIZ_SPS_PLUGIN_URL . 'skins/common/icons/bluesky.svg',
			'color'   => '#0275E0',
			'hcolor'  => '#0260B8',
		),
		'mastodon'  => array(
			'name'    => _x( 'Mastodon', 'Button Name', 'juiz-social-post-sharer' ),
			'visible' => 0,
			// Since 2.4.0: SVG icon (Simple Icons, CC0) and accessible brand colors (4.5:1 on white).
			'icon'    => JUIZ_SPS_PLUGIN_URL . 'skins/common/icons/mastodon.svg',
			'color'   => '#6162FA',
			'hcolor'  => '#5050CD',
		),
		'wykop'     => array(
			'name'    => _x( 'Wykop', 'Button Name', 'juiz-social-post-sharer' ),
			'visible' => 0,
			// Since 2.4.0: SVG icon (Simple Icons, CC0) and accessible brand colors (4.5:1 on white).
			'icon'    => JUIZ_SPS_PLUGIN_URL . 'skins/common/icons/wykop.svg',
			'color'   => '#367DA9',
			'hcolor'  => '#2C678B',
		),
		'haneta'    => array(
			'name'    => _x( 'Hatena', 'Button Name', 'juiz-social-post-sharer' ),
			'visible' => 0,
			// Since 2.4.0: SVG icon (Simple Icons, CC0) and accessible brand colors (4.5:1 on white).
			'icon'    => JUIZ_SPS_PLUGIN_URL . 'skins/common/icons/haneta.svg',
			'color'   => '#007EAB',
			'hcolor'  => '#00678C',
		),
		'messenger' => array(
			'name'    => _x( 'Messenger', 'Button Name', 'juiz-social-post-sharer' ),
			'visible' => 0,
			// Since 2.6.0: SVG icon (Simple Icons, CC0) and accessible brand colors (4.5:1 on white).
			'icon'    => JUIZ_SPS_PLUGIN_URL . 'skins/common/icons/messenger.svg',
			'color'   => '#007BB0',
			'hcolor'  => '#006590',
		),
		'line'      => array(
			'name'    => _x( 'LINE', 'Button Name', 'juiz-social-post-sharer' ),
			'visible' => 0,
			// Since 2.6.0: SVG icon (Simple Icons, CC0) and accessible brand colors (4.5:1 on white).
			'icon'    => JUIZ_SPS_PLUGIN_URL . 'skins/common/icons/line.svg',
			'color'   => '#008800',
			'hcolor'  => '#007000',
		),
		'teams'     => array(
			'name'    => _x( 'Microsoft Teams', 'Button Name', 'juiz-social-post-sharer' ),
			'visible' => 0,
			// Since 2.6.0: generic Nobs icon (no Microsoft logo) and accessible brand colors (4.5:1 on white).
			'icon'    => JUIZ_SPS_PLUGIN_URL . 'skins/common/icons/teams.svg',
			'color'   => '#5059C9',
			'hcolor'  => '#4249A5',
		),
		'xing'      => array(
			'name'    => _x( 'XING', 'Button Name', 'juiz-social-post-sharer' ),
			'visible' => 0,
			// Since 2.6.0: SVG icon (Simple Icons, CC0) and brand colors (4.5:1 on white).
			'icon'    => JUIZ_SPS_PLUGIN_URL . 'skins/common/icons/xing.svg',
			'color'   => '#006567',
			'hcolor'  => '#005354',
		),

		// Some utilities
		'shareapi'    => array(
			'name'    => _x( 'Share…', 'Button Name', 'juiz-social-post-sharer' ),
			'visible' => 1,
		),
		'mail'        => array(
			'name'    => _x( 'Email', 'Button Name', 'juiz-social-post-sharer' ),
			'visible' => 0,
		),
		'bookmark'    => array(
			'name'    => _x( 'Bookmark', 'Button Name', 'juiz-social-post-sharer' ),
			'visible' => 0,
		),
		'print'       => array(
			'name'    => _x( 'Print', 'Button Name', 'juiz-social-post-sharer' ),
			'visible' => 0,
		),
	);

	/**
	 * Filters the list of Core Networks after setting those.
	 * 
	 * @hook jsps_register_core_networks
	 *
 	 * @since  2.0.0 First version
 	 *
 	 * @param  {array}  custnw  The list of Custom Networks, see {@link jsps_register_core_network} for detail.
 	 *
 	 * @return {array}          The default list of Core Network.
	 */
	return apply_filters( 'jsps_register_core_networks', $core_networks );
}
add_filter( 'jsps_register_core_network', 'jsps_register_core_networks' );
