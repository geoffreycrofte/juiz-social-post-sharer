<?php if ( ! defined( 'ABSPATH' ) ) {
	die( 'Cheatin&#8217; uh?' );
}

if ( ! function_exists('jsps_enqueue_scripts') ) {

	/**
	 * Enqueue & Dequeue scripts function (prepare).
	 *
	 * @return void
	 *
	 * @since  1.0
	 * @version Updated: 2.0.0
	 * @author Geoffrey Crofte
	 */
	function jsps_enqueue_scripts() {
		static $done = false;

		// Only once: the localized data would be printed twice otherwise (since 2.4.0).
		if ( $done ) {
			return;
		}
		$done = true;

		$prefix = ( defined('WP_DEBUG') && WP_DEBUG === true ) ? '' : '.min';

		// Enqueue Main Script.
		wp_enqueue_script(
			'juiz_sps_scripts',
			JUIZ_SPS_PLUGIN_ASSETS . 'js/' . JUIZ_SPS_SLUG . $prefix . '.js',
			array(),
			JUIZ_SPS_VERSION,
			true
		);

		// Localize the main script.
		wp_localize_script( 'juiz_sps_scripts', 'jsps', array(
			'modalLoader'			=> '<img src="' . JUIZ_SPS_PLUGIN_ASSETS . 'img/loader.svg" height="22" width="22" alt="">',
			'modalEmailTitle'		=> esc_html__( 'Share by email', 'juiz-social-post-sharer' ),
			'modalEmailInfo'		=> esc_html__( 'Promise, emails are not stored!', 'juiz-social-post-sharer' ),
			'modalEmailNonce'		=> wp_create_nonce('jsps-email-friend'),
			'clickCountNonce'		=> wp_create_nonce('jsps-click-count'),
			'getCountersNonce'		=> wp_create_nonce('jsps-get-counters'),
			'ajax_url'              => admin_url( 'admin-ajax.php' ),
			'pinmarkletSrc'         => jsps_get_pinmarklet_url(), // since 2.4.0
			'modalEmailName'		=> esc_html__( 'Your name', 'juiz-social-post-sharer' ),
			'modalEmailAction'		=> admin_url( 'admin-ajax.php' ),
			'modalEmailYourEmail'	=> esc_html__( 'Your email', 'juiz-social-post-sharer' ),
			'modalEmailFriendEmail'	=> esc_html__( 'Recipient\'s email', 'juiz-social-post-sharer' ),
			'modalEmailMessage'		=> esc_html__( 'Personal message', 'juiz-social-post-sharer' ),
			'modalEmailOptional'		=> esc_html__( 'optional', 'juiz-social-post-sharer' ),
			'modalEmailMsgInfo'		=> esc_html__( 'A link to the article is automatically added in your message.', 'juiz-social-post-sharer' ),
			'modalEmailSubmit'		=> esc_html__( 'Send this article', 'juiz-social-post-sharer' ),'modalRecipientNb'		=> esc_html__( '1 recipient', 'juiz-social-post-sharer' ),
			'modalRecipientNbs'		=> sprintf( esc_html__( '%s recipients', 'juiz-social-post-sharer' ), '{number}' ),

			/**
			 * Displays the `Service proposed by Social Post Sharer` footer in the email modal.
			 * 
			 * @hook jsps_show_modal_footer
			 * 
		 	 * @since  2.0.0 First version
		 	 * @param  {boolean}  $is_shown=true `true` to display it, `false` to hide it.
		 	 * @return {boolean} `true` to display it, `false` to hide it, your choice 😊
			 */
			'modalEmailFooter'		=> apply_filters( 'jsps_show_modal_footer', true) ? sprintf( __( 'Free service by %sNobs • Share Buttons%s', 'juiz-social-post-sharer' ), '<a href="https://wordpress.org/plugins/juiz-social-post-sharer/" target="_blank">', '</a>' ) : '',
			'modalClose'			=> esc_html__( 'Close', 'juiz-social-post-sharer' ),
			'modalErrorGeneric'		=> esc_html__( 'Sorry. It looks like we\'ve got an error on our side.', 'juiz-social-post-sharer' )
		) );
	}
}

if ( ! function_exists( 'jsps_enqueue_front_assets' ) ) {

	/**
	 * Enqueue the styles and script needed by the buttons, depending on the options.
	 * Can be called several times (it only runs once), and late: CSS enqueued after
	 * `wp_head` is printed in the footer by WordPress.
	 *
	 * @return void
	 *
	 * @since  2.4.0 Extracted from juiz_sps_style_and_script(), idempotent.
	 * @author Geoffrey Crofte
	 */
	function jsps_enqueue_front_assets() {
		static $done = false;

		$juiz_sps_options = jsps_get_option();

		if ( $done || ! is_array( $juiz_sps_options ) ) {
			return;
		}

		$done   = true;
		$prefix = ( defined('WP_DEBUG') && WP_DEBUG === true ) ? '' : '.min';

		/**
		 * Adds to the `wp_enqueue_style()` the JSPS CSS.
		 *
		 * @hook juiz_sps_use_default_css
		 *
	 	 * @since  1.3.3.7 First version
	 	 * @param  {boolean}  $is_used=true `true` to use the CSS, `false` remove it.
	 	 * @return {boolean} `true` to use the CSS, `false` to remove it, and use CSS in your own way. Know that your can create a folder `juiz-sps/` in your WP Theme to add the button's skin into the available skins within the administration. See the tutorial "{@tutorial create-buttons-skin}"
	 	 * @tutorial create-buttons-skin
		 */
		// Also deactivate buttons' CSS if option juiz_sps_css_files equal buttons or both
		if ( isset( $juiz_sps_options['juiz_sps_style'] ) && apply_filters( 'juiz_sps_use_default_css', true ) && ! ( isset( $juiz_sps_options['juiz_sps_css_files'] ) && in_array( $juiz_sps_options['juiz_sps_css_files'], array( 'both', 'buttons' ) ) ) ) {

			$core_skins   = jsps_get_core_skins();
			$current_slug = $juiz_sps_options['juiz_sps_style'];

			// The theme folder is only scanned for custom skins (not on every page view).
			$all_skins = isset( $core_skins[ $current_slug ] ) ? $core_skins : $core_skins + jsps_get_custom_skins();

			$css_file = isset( $all_skins[ $current_slug ]['css_url'] ) ? $all_skins[ $current_slug ]['css_url'] : JUIZ_SPS_SKINS_FOLDER . $current_slug . '/style' . $prefix . '.css';

			// The CSS file for theme.
			wp_enqueue_style( 'juiz_sps_styles', $css_file, false, JUIZ_SPS_VERSION, 'all' );
		}

		if (
			( isset( $juiz_sps_options['juiz_sps_networks']['mail'] ) && isset( $juiz_sps_options['juiz_sps_networks']['mail'][0] ) && $juiz_sps_options['juiz_sps_networks']['mail'][0] === 1 )
			||
			( isset( $juiz_sps_options['juiz_sps_networks']['mail'] ) && isset( $juiz_sps_options['juiz_sps_networks']['mail']['visible'] ) && $juiz_sps_options['juiz_sps_networks']['mail']['visible'] === 1 )
		) {
			/**
			 * Adds to the `wp_enqueue_style()` the JSPS Modal CSS.
			 *
			 * @hook juiz_sps_use_modal_css
			 *
		 	 * @since  2.0.0
		 	 * @param  {boolean}  $is_used=true `true` to use the CSS, `false` remove it.
		 	 * @return {boolean} `true` to use the CSS, `false` to remove it, and use CSS in your own way.
			 */
			// Also deactivate modal CSS if option juiz_sps_css_files equal modal or both
			if ( apply_filters( 'juiz_sps_use_modal_css', true ) && ! ( isset( $juiz_sps_options['juiz_sps_css_files'] ) && in_array( $juiz_sps_options['juiz_sps_css_files'], array( 'both', 'modal' ) ) ) ) {
				wp_enqueue_style( 'juiz_sps_modal_styles', JUIZ_SPS_PLUGIN_ASSETS . 'css/' . JUIZ_SPS_SLUG . '-modal' . $prefix . '.css', false, JUIZ_SPS_VERSION, 'all' );
			}
		}

		// JS To Add to queue.
		/**
		 * Adds the Nobs JS file to the `wp_enqueue_script()`.
		 * Be careful, removing this file will block counters, counting, and Share API Button won't work anymore. You won't be able to retrieve past sharings later.
		 *
		 * @hook juiz_sps_use_main_js
		 *
	 	 * @since  2.0.0
	 	 * @param  {boolean}  $is_used=true `true` to use the JS file, `false` remove it.
	 	 * @return {boolean} `true` to use the JS, `false` to remove it.
		 */
		if ( apply_filters( 'juiz_sps_use_main_js', true ) ) {
			jsps_enqueue_scripts();
		}
	}
}

if ( ! function_exists( 'jsps_page_needs_assets' ) ) {

	/**
	 * Whether the current page shows buttons, as far as we can know at `wp_enqueue_scripts`:
	 * automatic display (content filter), shortcodes and blocks in the displayed posts, WP Job Manager listings.
	 * Buttons printed by a theme template (`juiz_sps()`) or a widget are not detected: their assets
	 * are then loaded late, in the footer.
	 *
	 * @return boolean
	 *
	 * @since  2.4.0
	 * @author Geoffrey Crofte
	 */
	function jsps_page_needs_assets() {
		global $wp_query;

		$options = jsps_get_option();
		$types   = isset( $options['juiz_sps_display_in_types'] ) && is_array( $options['juiz_sps_display_in_types'] ) ? $options['juiz_sps_display_in_types'] : array();
		$where   = isset( $options['juiz_sps_display_where'] ) ? $options['juiz_sps_display_where'] : 'bottom';
		$auto    = 'nowhere' !== $where;

		// Automatic display on lists (same conditions as juiz_sps_print_links()).
		if ( $auto && in_array( 'all_lists', $types, true ) && ( is_archive() || is_front_page() || is_search() || is_tag() || is_post_type_archive() || is_home() ) ) {
			return true;
		}

		// Automatic display on a single content, unless hidden for this post.
		$singular_types = array_values( array_diff( $types, array( 'all_lists' ) ) );
		if ( $auto && ! empty( $singular_types ) && is_singular( $singular_types ) && 'on' !== get_post_meta( get_queried_object_id(), '_jsps_metabox_hide_buttons', true ) ) {
			return true;
		}

		// Shortcodes and blocks in the displayed posts (already in memory: no extra query).
		$posts = isset( $wp_query->posts ) && is_array( $wp_query->posts ) ? $wp_query->posts : array();

		foreach ( $posts as $p ) {
			if ( ! $p instanceof WP_Post ) {
				continue;
			}
			if ( has_shortcode( $p->post_content, 'juiz_sps' ) || has_shortcode( $p->post_content, 'juiz_social' ) ) {
				return true;
			}
			if ( function_exists( 'has_block' ) && has_block( 'nobs/share-buttons', $p ) ) {
				return true;
			}
		}

		return false;
	}
}

if ( ! function_exists( 'juiz_sps_style_and_script' ) ) {

	/**
	 * Enqueue & Dequeue scripts and styles needed
	 * depending on the theme and options selected.
	 *
	 * @return void
	 *
	 * @since  2.4.0 Loads the assets only where needed when the `juiz_sps_assets_loading` option is `auto`.
	 * @since  2.2.0 New action using it for Gutenberg styling
	 * @since  2.0.0 Revamp the core/custom skins.
	 * @since  1.0
	 * @author Geoffrey Crofte
	 */
	function juiz_sps_style_and_script() {

		$juiz_sps_options = jsps_get_option();

		if ( ! is_array( $juiz_sps_options ) ) {
			return;
		}

		// Existing sites (no value yet) keep loading the assets everywhere, as before 2.4.0.
		$mode = isset( $juiz_sps_options['juiz_sps_assets_loading'] ) && 'auto' === $juiz_sps_options['juiz_sps_assets_loading'] ? 'auto' : 'always';
		$load = 'always' === $mode || doing_action( 'enqueue_block_editor_assets' ) || jsps_page_needs_assets();

		/**
		 * Whether the plugin CSS and JS are loaded on the current page.
		 * Useful when the option "Load CSS & JS only where buttons are displayed" is active
		 * and your theme prints the buttons with `juiz_sps()` in a template: return `true`
		 * on those templates to load the CSS in the `<head>` (else it's loaded in the footer).
		 *
		 * @hook jsps_load_assets
		 *
		 * @since  2.4.0 First version
		 * @param  {boolean} $load     `true` if the assets are loaded.
		 * @param  {string}  $mode     The option value: `always` or `auto`.
		 * @param  {array}   $options  All the plugin options.
		 * @return {boolean} `true` to load the assets.
		 */
		if ( apply_filters( 'jsps_load_assets', $load, $mode, $juiz_sps_options ) ) {
			jsps_enqueue_front_assets();
		}
	}
	add_action( 'wp_enqueue_scripts', 'juiz_sps_style_and_script');
	add_action( 'enqueue_block_editor_assets', 'juiz_sps_style_and_script' );
}

if ( ! function_exists( 'juiz_sps_defer_non_critical_css' ) ) {
	/**
	 * Loads the modal CSS without blocking the rendering of the page.
	 * Uses `media="print"`, switched to `all` by the main JS (no inline `onload` handler:
	 * works with a strict Content Security Policy).
	 *
	 * @param  string $tag    The complete HTML LINK element.
	 * @param  string $handle The unique ID of the CSS.
	 * @param  string $href   The URL of the CSS.
	 * @param  string $media  The original media attribute value.
	 * @return string         The new LINK + NOSCRIPT TAG.
	 *
	 * @since  2.4.0 No inline onload handler anymore.
	 */
	function juiz_sps_defer_non_critical_css( $tag, $handle, $href, $media ) {
		if ( $handle === 'juiz_sps_modal_styles' && apply_filters( 'juiz_sps_use_main_js', true ) ) {
			// Replace media value by media print, the main JS switches it to "all".
			$tag = preg_replace( '#\smedia=([\'"])' . preg_quote( $media, '#' ) . '\1#', ' media="print" data-nobs-media="' . esc_attr( $media ) . '"', $tag );

			// Adds a noscript tags for fallback.
			$tag = str_replace( '>', '><noscript><link rel="stylesheet" media="' . esc_attr( $media ) . '" href="' . esc_url( $href ) . '"></noscript>', $tag );
		}
		return $tag;
	}
	add_filter( 'style_loader_tag', 'juiz_sps_defer_non_critical_css', 10, 4);
}

if ( ! function_exists( 'juiz_sps_asycn_javascript' ) ) {
	/**
	 * Adds (Async too buggy) Defer Attributes to load scripts later and optimize performance.
	 *
	 * @param  string $tag    The complete HTML Script element.
	 * @param  string $handle The unique ID of the script.
	 * @param  string $src    The URL of the script.
	 * 
	 * @return string         The modified HTML Script.
	 * @author Geoffrey Crofte
	 * @since  2.0.0
	 */
	function juiz_sps_asycn_javascript($tag, $handle, $src) {
		if ( $handle === 'juiz_sps_scripts' ) {
			/*if ( false === stripos( $tag, 'async' ) ) {
				$tag = str_replace(' src', ' async="async" src', $tag);
			}*/
			if ( false === stripos( $tag, 'defer' ) ) {	
				$tag = str_replace('<script ', '<script defer ', $tag);
			}
		}
		return $tag;
	}
	add_filter('script_loader_tag', 'juiz_sps_asycn_javascript', 10, 3);
}
