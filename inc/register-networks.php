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

		// Since 3.0.0: share URL in `api_url` (no JavaScript, no tracker), SVG icon (Simple Icons, CC0) and accessible brand colors (4.5:1 on white).
		'hackernews' => array(
			'name'    => _x( 'Hacker News', 'Button Name', 'juiz-social-post-sharer' ),
			'visible' => 0,
			'api_url' => 'https://news.ycombinator.com/submitlink?u=%%url%%&t=%%title%%',
			'icon'    => JUIZ_SPS_PLUGIN_URL . 'skins/common/icons/hackernews.svg',
			'color'   => '#C45125',
			'hcolor'  => '#A1421E',
		),
		'buffer' => array(
			'name'    => _x( 'Buffer', 'Button Name', 'juiz-social-post-sharer' ),
			'visible' => 0,
			'api_url' => 'https://buffer.com/add?url=%%url%%&text=%%title%%',
			'icon'    => JUIZ_SPS_PLUGIN_URL . 'skins/common/icons/buffer.svg',
			'color'   => '#231F20',
			'hcolor'  => '#4A4546',
		),
		'blogger' => array(
			'name'    => _x( 'Blogger', 'Button Name', 'juiz-social-post-sharer' ),
			'visible' => 0,
			'api_url' => 'https://www.blogger.com/blog_this.pyra?t&u=%%url%%&n=%%title%%',
			'icon'    => JUIZ_SPS_PLUGIN_URL . 'skins/common/icons/blogger.svg',
			'color'   => '#CC4618',
			'hcolor'  => '#A73914',
		),
		'instapaper' => array(
			'name'    => _x( 'Instapaper', 'Button Name', 'juiz-social-post-sharer' ),
			'visible' => 0,
			'api_url' => 'https://www.instapaper.com/hello2?url=%%url%%&title=%%title%%&description=%%excerpt%%',
			'icon'    => JUIZ_SPS_PLUGIN_URL . 'skins/common/icons/instapaper.svg',
			'color'   => '#1F1F1F',
			'hcolor'  => '#474747',
		),
		'threads' => array(
			'name'    => _x( 'Threads', 'Button Name', 'juiz-social-post-sharer' ),
			'visible' => 0,
			'api_url' => 'https://www.threads.com/intent/post?text=%%title%%%20%%url%%',
			'icon'    => JUIZ_SPS_PLUGIN_URL . 'skins/common/icons/threads.svg',
			'color'   => '#000000',
			'hcolor'  => '#3A3A3A',
		),
		'snapchat' => array(
			'name'    => _x( 'Snapchat', 'Button Name', 'juiz-social-post-sharer' ),
			'visible' => 0,
			'api_url' => 'https://www.snapchat.com/share?link=%%url%%',
			'icon'    => JUIZ_SPS_PLUGIN_URL . 'skins/common/icons/snapchat.svg',
			'color'   => '#000000',
			'hcolor'  => '#3A3A3A',
		),
		'livejournal' => array(
			'name'    => _x( 'LiveJournal', 'Button Name', 'juiz-social-post-sharer' ),
			'visible' => 0,
			'api_url' => 'https://www.livejournal.com/update.bml?subject=%%title%%&event=%%url%%',
			'icon'    => JUIZ_SPS_PLUGIN_URL . 'skins/common/icons/livejournal.svg',
			'color'   => '#007CA6',
			'hcolor'  => '#006688',
		),
		'plurk' => array(
			'name'    => _x( 'Plurk', 'Button Name', 'juiz-social-post-sharer' ),
			'visible' => 0,
			'api_url' => 'https://www.plurk.com/?qualifier=shares&status=%%title%%%20%%url%%',
			'icon'    => JUIZ_SPS_PLUGIN_URL . 'skins/common/icons/plurk.svg',
			'color'   => '#CC4641',
			'hcolor'  => '#A73935',
		),
		'meneame' => array(
			'name'    => _x( 'Menéame', 'Button Name', 'juiz-social-post-sharer' ),
			'visible' => 0,
			'api_url' => 'https://www.meneame.net/submit?url=%%url%%',
			'icon'    => JUIZ_SPS_PLUGIN_URL . 'skins/common/icons/meneame.svg',
			'color'   => '#CA4A14',
			'hcolor'  => '#A63D10',
		),
		'odnoklassniki' => array(
			'name'    => _x( 'Odnoklassniki', 'Button Name', 'juiz-social-post-sharer' ),
			'visible' => 0,
			'api_url' => 'https://connect.ok.ru/offer?url=%%url%%&title=%%title%%',
			'icon'    => JUIZ_SPS_PLUGIN_URL . 'skins/common/icons/odnoklassniki.svg',
			'color'   => '#AC6008',
			'hcolor'  => '#8D4F07',
		),
		'mailru' => array(
			'name'    => _x( 'Mail.ru', 'Button Name', 'juiz-social-post-sharer' ),
			'visible' => 0,
			'api_url' => 'https://connect.mail.ru/share?url=%%url%%&title=%%title%%&description=%%excerpt%%',
			'icon'    => JUIZ_SPS_PLUGIN_URL . 'skins/common/icons/mailru.svg',
			'color'   => '#005FF9',
			'hcolor'  => '#004ECC',
		),
		'naver' => array(
			'name'    => _x( 'Naver', 'Button Name', 'juiz-social-post-sharer' ),
			'visible' => 0,
			'api_url' => 'https://share.naver.com/web/shareView?url=%%url%%&title=%%title%%',
			'icon'    => JUIZ_SPS_PLUGIN_URL . 'skins/common/icons/naver.svg',
			'color'   => '#03853E',
			'hcolor'  => '#026D33',
		),
		'kakao' => array(
			'name'    => _x( 'Kakao Story', 'Button Name', 'juiz-social-post-sharer' ),
			'visible' => 0,
			'api_url' => 'https://story.kakao.com/share?url=%%url%%',
			'icon'    => JUIZ_SPS_PLUGIN_URL . 'skins/common/icons/kakao.svg',
			'color'   => '#3C1E1E',
			'hcolor'  => '#5E3A3A',
		),
		'qzone' => array(
			'name'    => _x( 'Qzone', 'Button Name', 'juiz-social-post-sharer' ),
			'visible' => 0,
			'api_url' => 'https://sns.qzone.qq.com/cgi-bin/qzshare/cgi_qzshare_onekey?url=%%url%%&title=%%title%%&summary=%%excerpt%%',
			'icon'    => JUIZ_SPS_PLUGIN_URL . 'skins/common/icons/qzone.svg',
			'color'   => '#187BA8',
			'hcolor'  => '#14658A',
		),
		'douban' => array(
			'name'    => _x( 'Douban', 'Button Name', 'juiz-social-post-sharer' ),
			'visible' => 0,
			'api_url' => 'https://www.douban.com/share/service?href=%%url%%&name=%%title%%',
			'icon'    => JUIZ_SPS_PLUGIN_URL . 'skins/common/icons/douban.svg',
			'color'   => '#278437',
			'hcolor'  => '#206C2D',
		),
		'viber' => array(
			'name'    => _x( 'Viber', 'Button Name', 'juiz-social-post-sharer' ),
			'visible' => 0,
			'api_url' => 'viber://forward?text=%%title%%%20%%url%%',
			'protocols' => array( 'viber' ), // Mobile app link.
			'icon'    => JUIZ_SPS_PLUGIN_URL . 'skins/common/icons/viber.svg',
			'color'   => '#715EED',
			'hcolor'  => '#5D4DC2',
		),
		'sms' => array(
			'name'    => _x( 'SMS', 'Button Name', 'juiz-social-post-sharer' ),
			'visible' => 0,
			'api_url' => 'sms:?&body=%%title%%%20%%url%%',
			'title'   => __( 'Share this article by text message', 'juiz-social-post-sharer' ),
			'icon'    => JUIZ_SPS_PLUGIN_URL . 'skins/common/icons/sms.svg',
			'color'   => '#2E7D32',
			'hcolor'  => '#266629',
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
		// Since 3.0.0: copies the shared URL to the clipboard, no third party.
		'copylink'    => array(
			'name'    => _x( 'Copy link', 'Button Name', 'juiz-social-post-sharer' ),
			'visible' => 0,
			'icon'    => JUIZ_SPS_PLUGIN_URL . 'skins/common/icons/copylink.svg', // No icon font glyph.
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
