<?php if ( ! defined( 'ABSPATH' ) ) {
	die( 'Cheatin&#8217; uh?' );
}

if ( ! function_exists( 'juiz_sps_plugin_action_links' ) ) {
	/**
	 * Add link to settings into Plugins Page
	 * @param  array $links  Array of links.
	 * @param  string $file  File root.
	 * @return array         New array of links.
	 *
	 * @since   1.0.0
	 * @version 2.0.0
	 * @author  Geoffrey Crofte
	 */
	function juiz_sps_plugin_action_links( $links, $file ) {
		$links[] = '<a href="' . jsps_get_settings_url() . '">' . __( 'Settings' ) . '</a>';
		$links[] = '<a href="' . jsps_get_welcome_url() . '">' . __( 'Welcome', 'juiz-social-post-sharer' ) . '</a>';
		return $links;
	}
	add_filter( 'plugin_action_links_' . plugin_basename( JUIZ_SPS_FILE ), 'juiz_sps_plugin_action_links',  10, 2 );
}

if ( ! function_exists( 'add_juiz_sps_settings_page' ) ) {
	/**
	 * Create a page of options
	 *
	 * @since   1.0.0
	 * @version 2.0.0
	 * @author  Geoffrey Crofte
	 */
	function add_juiz_sps_settings_page() {
		add_submenu_page( 
			'options-general.php', 
			__( 'Nobs Share Buttons', 'juiz-social-post-sharer' ),
			__( 'Nobs Share Buttons', 'juiz-social-post-sharer' ),
			'administrator',
			JUIZ_SPS_SLUG,
			'juiz_sps_settings_page' 
		);
	}
	add_action( 'admin_menu', 'add_juiz_sps_settings_page' );
}

if ( ! function_exists( 'juiz_sps_get_fieldset_open' ) ) {
	/**
	 * Opening of the fieldset grouping the radio buttons or checkboxes of a setting.
	 * Its legend repeats the setting title (shown in the row header) for assistive technologies.
	 *
	 * @param  (string) $title The setting title, HTML allowed (the legend keeps its text).
	 * @return (string) The fieldset and legend opening markup.
	 *
	 * @since  2.6.1
	 */
	function juiz_sps_get_fieldset_open( $title ) {
		$legend = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( str_replace( array( '<br />', '<br>' ), ' ', (string) $title ) ) ) );

		return '<fieldset><legend class="screen-reader-text">' . esc_html( $legend ) . '</legend>';
	}
}

if ( ! function_exists( 'juiz_sps_render_settings_group' ) ) {
	/**
	 * Displays a setting made of radio buttons or checkboxes, in a fieldset.
	 *
	 * @param  (array) $args `title` (the setting title) and `render` (the callback displaying the fields).
	 * @return void
	 *
	 * @since  2.6.1
	 */
	function juiz_sps_render_settings_group( $args ) {
		echo juiz_sps_get_fieldset_open( $args['title'] );
		call_user_func( $args['render'], $args );
		echo '</fieldset>';
	}
}

if ( ! function_exists( 'juiz_sps_add_settings_group' ) ) {
	/**
	 * Registers a setting made of radio buttons or checkboxes (see juiz_sps_render_settings_group()).
	 *
	 * @param  (string) $id      The field ID.
	 * @param  (string) $title   The setting title.
	 * @param  (string) $render  The callback displaying the fields.
	 * @param  (string) $section The section ID.
	 * @return void
	 *
	 * @since  2.6.1
	 */
	function juiz_sps_add_settings_group( $id, $title, $render, $section ) {
		add_settings_field( $id, $title, 'juiz_sps_render_settings_group', JUIZ_SPS_SLUG, $section, array( 'title' => $title, 'render' => $render ) );
	}
}

if ( ! function_exists( 'juiz_sps_get_save_button' ) ) {
	/**
	 * "Save Changes" button of a settings section, with a unique ID.
	 *
	 * @param  (int)    $index Number of the button in the page.
	 * @param  (string) $type  Button type, `primary` or `secondary`.
	 * @return (string) The button markup.
	 *
	 * @since  2.6.1
	 */
	function juiz_sps_get_save_button( $index, $type = 'primary' ) {
		return get_submit_button( __( 'Save Changes' ), $type, 'jsps_submit_' . (int) $index );
	}
}

/**
 * Sections and fields for settings.
 */
function add_juiz_sps_plugin_options() {
	// all options in single registration as array
	register_setting( JUIZ_SPS_SETTING_NAME, JUIZ_SPS_SETTING_NAME, 'juiz_sps_sanitize' );
	
	/**
	 * Themes and Networks SECTION
	 */
	// Since 3.0.0: live preview on top, skin, the chosen networks in order, their display options, the shortcode.
	add_settings_section( 'juiz_sps_plugin_main', __( 'Themes &amp; Networks', 'juiz-social-post-sharer' ), 'juiz_sps_section_text', JUIZ_SPS_SLUG);
	$title = __( 'Choose a style to display', 'juiz-social-post-sharer' );
	add_settings_field( 'juiz_sps_style_choice', $title, 'juiz_sps_setting_radio_style_choice', JUIZ_SPS_SLUG, 'juiz_sps_plugin_main', array( 'title' => $title ) );
	add_settings_field( 'juiz_sps_network_selection', __( 'Display those following social networks:', 'juiz-social-post-sharer' ), 'jsps_render_networks_field', JUIZ_SPS_SLUG, 'juiz_sps_plugin_main' );
	juiz_sps_add_settings_group( 'juiz_sps_hide_social_name', __( 'Show only social icon?', 'juiz-social-post-sharer' ) . '<br /><em>(' . __( 'hide text, show it on mouse over or focus', 'juiz-social-post-sharer' ) . ')</em>', 'juiz_sps_setting_radio_hide_social_name', 'juiz_sps_plugin_main' );
	juiz_sps_add_settings_group( 'juiz_sps_compact_display', __( 'Prefer Compact Display', 'juiz-social-post-sharer' ) . '<br /><em>(' . __( 'Some skins can propose a more compact display, it will remove space around buttons and make them tinier depending on how the skin handles this option.', 'juiz-social-post-sharer' ) . ')</em>', 'juiz_sps_setting_radio_compact_display', 'juiz_sps_plugin_main' );
	add_settings_field( 'juiz_sps_twitter_user', __( 'What is your X.com user name to be mentioned?', 'juiz-social-post-sharer' ) , 'juiz_sps_setting_input_twitter_user', JUIZ_SPS_SLUG, 'juiz_sps_plugin_main', array( 'label_for' => 'juiz_sps_twitter_user' ) );
	add_settings_field( 'juiz_sps_facebook_app_id', __( 'Facebook app ID (Messenger button)', 'juiz-social-post-sharer' ), 'juiz_sps_setting_input_facebook_app_id', JUIZ_SPS_SLUG, 'juiz_sps_plugin_main', array( 'label_for' => 'juiz_sps_facebook_app_id' ) );
	add_settings_field( 'juiz_sps_shortcode', __( 'Shortcode', 'juiz-social-post-sharer' ), 'jsps_render_shortcode_field', JUIZ_SPS_SLUG, 'juiz_sps_plugin_main' );

	/**
	 * Display SECTION
	 */
	// Since 3.0.0: compact and icons only moved to the first tab, next to the preview.
	add_settings_section( 'juiz_sps_plugin_display_in', __( 'Display settings','juiz-social-post-sharer'), 'juiz_sps_section_text_display', JUIZ_SPS_SLUG );
	juiz_sps_add_settings_group( 'juiz_sps_display_where', __( 'Where do you want to display buttons?','juiz-social-post-sharer' ), 'juiz_sps_setting_radio_where', 'juiz_sps_plugin_display_in' );
	juiz_sps_add_settings_group( 'juiz_sps_display_in_types', __( 'What type of content must have buttons?', 'juiz-social-post-sharer' ), 'juiz_sps_setting_checkbox_content_type', 'juiz_sps_plugin_display_in' );

	/**
	 * Advanced Settings SECTION
	 */
	add_settings_section( 'juiz_sps_plugin_advanced', __( 'Advanced settings','juiz-social-post-sharer' ), 'juiz_sps_section_text_advanced', JUIZ_SPS_SLUG );
	juiz_sps_add_settings_group( 'juiz_sps_target_link', __( 'Open links in a new window?', 'juiz-social-post-sharer' ).'<br /><em>(' . sprintf( __( 'adds a %s attribute', 'juiz-social-post-sharer' ), '<code>target="_blank"</code>' ) . ')</em>', 'juiz_sps_setting_radio_target_link', 'juiz_sps_plugin_advanced' );
	juiz_sps_add_settings_group( 'juiz_sps_force_pinterest_snif', __( 'Force Pinterest button sniffing all images of the page?', 'juiz-social-post-sharer' ) . '<br /><em>(' . __( 'uses JavaScript', 'juiz-social-post-sharer' ) . ')</em>', 'juiz_sps_setting_radio_force_snif', 'juiz_sps_plugin_advanced' );
	juiz_sps_add_settings_group( 'juiz_sps_counter', __( 'Display counter of sharing?', 'juiz-social-post-sharer' ) . '<br /><em>(' . __( 'uses JavaScript', 'juiz-social-post-sharer' ) . ')</em>', 'juiz_sps_setting_radio_counter', 'juiz_sps_plugin_advanced' );
	juiz_sps_add_settings_group( 'juiz_sps_counter_option', __( 'For this counter, you want to display:', 'juiz-social-post-sharer' ), 'juiz_sps_setting_radio_counter_option', 'juiz_sps_plugin_advanced' );
	juiz_sps_add_settings_group( 'juiz_sps_use_css', __( 'Use your own CSS file(s)?', 'juiz-social-post-sharer' ) . '<br /><em>(' . __( 'This option will make the plugin not loading the modal, or skin CSS file anymore. Good if you have a piece of CSS in your style.css Theme file.', 'juiz-social-post-sharer' ) . ')</em>', 'juiz_sps_setting_radio_use_css', 'juiz_sps_plugin_advanced' );
	juiz_sps_add_settings_group( 'juiz_sps_icon_rendering', __( 'How to display the icons?', 'juiz-social-post-sharer' ) . '<br /><em>(' . __( 'SVG icons are sharper and lighter. Keep the icon font if your theme or your custom skin styles the icons of the font.', 'juiz-social-post-sharer' ) . ')</em>', 'juiz_sps_setting_radio_icon_rendering', 'juiz_sps_plugin_advanced' );
	juiz_sps_add_settings_group( 'juiz_sps_assets_loading', __( 'Where to load the plugin CSS & JS files?', 'juiz-social-post-sharer' ) . '<br /><em>(' . __( 'Loading them only where buttons are displayed makes the other pages lighter. If your theme displays buttons from a template file, it will still work, but the buttons style may load a bit later.', 'juiz-social-post-sharer' ) . ')</em>', 'juiz_sps_setting_radio_assets_loading', 'juiz_sps_plugin_advanced' );

	/**
	 * Mail customisation SECTION
	 */
	add_settings_section( 'juiz_sps_plugin_mail_informations', __( 'Customize mail texts', 'juiz-social-post-sharer' ), 'juiz_sps_section_text_mail', JUIZ_SPS_SLUG );
	add_settings_field( 'juiz_sps_mail_subject', __( 'Mail subject:', 'juiz-social-post-sharer' ), 'juiz_sps_setting_input_mail_subject', JUIZ_SPS_SLUG, 'juiz_sps_plugin_mail_informations', array( 'label_for' => 'juiz_sps_mail_subject' ) );
	add_settings_field( 'juiz_sps_mail_body', __( 'Mail body:', 'juiz-social-post-sharer'), 'juiz_sps_setting_textarea_mail_body', JUIZ_SPS_SLUG, 'juiz_sps_plugin_mail_informations', array( 'label_for' => 'juiz_sps_mail_body' ) );

	// Since 3.0.0: no "What's new" tab anymore, the header links to the Welcome page.

	/**
	 * Extras SECTION
	 */
	add_settings_section( 'juiz_sps_plugin_skin_shop', __( 'Extras', 'juiz-social-post-sharer' ), 'juiz_sps_section_text_skin_shop', JUIZ_SPS_SLUG );
	add_settings_field( 'juiz_sps_skin_shop', '<span class="screen-reader-text">' . esc_html__( 'Extras', 'juiz-social-post-sharer' ) . '</span>', 'juiz_sps_setting_skin_shop', JUIZ_SPS_SLUG, 'juiz_sps_plugin_skin_shop', array( 'class' => 'jsps-row-hidden-title' ) );

}
add_filter( 'admin_init', 'add_juiz_sps_plugin_options' );


// sanitize posted data
function juiz_sps_sanitize( $options ) {
	$newoptions = array();
	
	// Normal option update only send an array with visible networks. array('twitter', 'facebook')
	// AJAX Update send complete network array.
	// if $options['juiz_sps_networks']['twitter'] is set, it's an AJAX Request
	if ( isset( $options['juiz_sps_networks'] ) && is_array( $options['juiz_sps_networks'] ) && ! isset( $options['juiz_sps_networks']['twitter'] ) ) {

		//$juiz_sps_opt = jsps_get_option();
		$all_networks = jsps_get_all_registered_networks();
		
		// Change de visibility of a network if found in the juiz_sps_networks option sent.
		foreach ( $all_networks as $k => $v ) {
			$all_networks[ $k ]['visible'] = in_array( $k, $options['juiz_sps_networks'] ) ? 1 : 0;
		}

		$newoptions['juiz_sps_networks'] = $all_networks;

	} elseif ( isset( $options['juiz_sps_networks'] ) && is_array( $options['juiz_sps_networks'] ) ) {
		// Full network array (AJAX order save, or re-save of stored options).
		// Rebuild it from the registered networks: only the visibility is user data,
		// everything else (name, icon, api_url…) comes from code, never from the request.
		$all_networks = jsps_get_all_registered_networks();

		foreach ( $all_networks as $k => $v ) {
			$sent = isset( $options['juiz_sps_networks'][ $k ] ) && is_array( $options['juiz_sps_networks'][ $k ] ) ? $options['juiz_sps_networks'][ $k ] : array();

			if ( isset( $sent['visible'] ) ) {
				$all_networks[ $k ]['visible'] = (int) $sent['visible'] === 1 ? 1 : 0;
			} elseif ( isset( $sent[0] ) ) {
				// Old format (< 2.0.0): array( visible, name ).
				$all_networks[ $k ]['visible'] = (int) $sent[0] === 1 ? 1 : 0;
			}
		}

		$newoptions['juiz_sps_networks'] = $all_networks;
	} else {
		$newoptions['juiz_sps_networks'] = jsps_get_old_network_array();
	}

	$newoptions['juiz_sps_style'] = isset( $options['juiz_sps_style'] ) ? esc_attr( $options['juiz_sps_style'] ) : 8;
	$newoptions['juiz_sps_hide_social_name'] = isset( $options['juiz_sps_hide_social_name'] ) && (int) $options['juiz_sps_hide_social_name'] == 1 ? 1 : 0;
	$newoptions['juiz_sps_compact_display'] = isset( $options['juiz_sps_compact_display'] ) && (int) $options['juiz_sps_compact_display'] == 1 ? 1 : 0;
	$newoptions['juiz_sps_target_link'] = isset( $options['juiz_sps_target_link'] ) && (int) $options['juiz_sps_target_link'] == 1 ? 1 : 0;
	$newoptions['juiz_sps_counter'] = isset( $options['juiz_sps_counter'] ) && (int) $options['juiz_sps_counter'] == 1 ? 1 : 0;

	// new options (1.1.0)
	$newoptions['juiz_sps_write_css_in_html'] = isset( $options['juiz_sps_write_css_in_html'] ) && (int) $options['juiz_sps_write_css_in_html'] == 1 ? 1 : 0;
	$newoptions['juiz_sps_twitter_user'] = isset( $options['juiz_sps_twitter_user'] ) ?preg_replace( "#@#", '', sanitize_key( $options['juiz_sps_twitter_user'] ) ) : 'WPShareButtons';
	$newoptions['juiz_sps_facebook_app_id'] = isset( $options['juiz_sps_facebook_app_id'] ) && ! is_array( $options['juiz_sps_facebook_app_id'] ) ? preg_replace( '/\D/', '', (string) $options['juiz_sps_facebook_app_id'] ) : ''; // since 2.6.1
	$newoptions['juiz_sps_mail_subject'] = isset( $options['juiz_sps_mail_subject'] ) ?sanitize_text_field( $options['juiz_sps_mail_subject'] ) : '';
	$newoptions['juiz_sps_mail_body'] = isset( $options['juiz_sps_mail_body'] ) ?sanitize_text_field( $options['juiz_sps_mail_body'] ) : '';

	// Keep only existing post types (and the "all lists" pseudo type).
	$display_in_types = isset( $options['juiz_sps_display_in_types'] ) && is_array( $options['juiz_sps_display_in_types'] )
		? array_values( array_intersect( array_filter( $options['juiz_sps_display_in_types'], 'is_string' ), array_merge( array_values( get_post_types() ), array( 'all_lists' ) ) ) )
		: array();

	if ( count( $display_in_types ) > 0 ) {
		$newoptions['juiz_sps_display_in_types'] = $display_in_types;
	} else {
		wp_redirect( admin_url( 'options-general.php?page=' . JUIZ_SPS_SLUG . '&message=1337' ) );
		exit;
	}

	$newoptions['juiz_sps_display_where'] = isset( $options['juiz_sps_display_where'] ) && in_array( $options['juiz_sps_display_where'], array( 'bottom', 'top', 'both', 'nowhere' ) ) ? $options['juiz_sps_display_where'] : 'bottom';

	// new options (1.2.5)
	$newoptions['juiz_sps_force_pinterest_snif'] = isset( $options['juiz_sps_force_pinterest_snif'] ) && (int) $options['juiz_sps_force_pinterest_snif'] == 1 ? 1 : 0;

	// new options (1.3.3.7)
	$newoptions['juiz_sps_counter_option'] = isset( $options['juiz_sps_counter_option'] ) && in_array( $options['juiz_sps_counter_option'], array( 'both', 'total', 'subtotal' ) ) ? $options['juiz_sps_counter_option'] : 'both';

	// new options (2.0.0)
	$newoptions['juiz_sps_css_files'] = isset( $options['juiz_sps_css_files'] ) && in_array( $options['juiz_sps_css_files'], array( 'both', 'nope', 'buttons', 'modal' ) ) ? $options['juiz_sps_css_files'] : 'nope';

	// new options (2.5.0) - Existing sites without the value keep the icon font.
	$newoptions['juiz_sps_icon_rendering'] = isset( $options['juiz_sps_icon_rendering'] ) && in_array( $options['juiz_sps_icon_rendering'], array( 'auto', 'svg', 'font' ), true ) ? $options['juiz_sps_icon_rendering'] : 'font';

	// new options (2.4.0) - Existing sites without the value keep the previous behavior (always).
	$newoptions['juiz_sps_assets_loading'] = isset( $options['juiz_sps_assets_loading'] ) && in_array( $options['juiz_sps_assets_loading'], array( 'always', 'auto' ), true ) ? $options['juiz_sps_assets_loading'] : 'always';

	$newoptions['juiz_sps_order'] = isset( $options['juiz_sps_order'] ) ? juiz_sps_sanitize_network_order( $options['juiz_sps_order'] ) : array();

	$newoptions['juiz_sps_version'] = JUIZ_SPS_VERSION;
	
	return $newoptions;
}

// first section text
if ( ! function_exists( 'juiz_sps_section_text' ) ) {
	function juiz_sps_section_text() {
		echo '<p class="juiz_sps_section_intro">' . __( 'Edit the style of your buttons and the networks you want to activate.', 'juiz-social-post-sharer' ) . '</p>';
	}
}

// Radio fields styles choice
if ( ! function_exists( 'juiz_sps_setting_radio_style_choice' ) ) {
function juiz_sps_setting_radio_style_choice( $args = array() ) {
	// Only for debugging.
	// jsps_update_option( jsps_get_initial_old_settings() );

	/**
	 * Some clean up in this first form element. (TODO: could be done somewhere else)
	 */
	// Needs a nonce (CSRF): add &_wpnonce=<wp_create_nonce('jsps-reset-options')> to the URL.
	if (
		isset( $_GET['action'], $_GET['_wpnonce'] ) && $_GET['action'] === 'reset-options'
		&& current_user_can( 'manage_options' )
		&& wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'jsps-reset-options' )
	) {
		jsps_delete_plugin_options();
	}

	$options      = jsps_get_option();
	$core_skins   = jsps_get_core_skins();
	$custom_skins = jsps_get_custom_skins();

	/**
	 * Another part of cleanup for multisite and single site.
	 * We do that only one time at the first option. (arbitrary)
	 */
	if ( ! is_array( $options ) ) {
		$options = jsps_get_initial_settings();
		if ( function_exists( 'is_plugin_active_for_network' ) && is_plugin_active_for_network( JUIZ_SPS_SLUG . '/' . JUIZ_SPS_SLUG . '.php' ) ) {
			jsps_init_option_ms( $options );
		} else {
			jsps_update_option( $options );
		}
	}

	// Ready to start displaying options!
	if ( is_array( $options ) && is_array( $core_skins ) && is_array( $custom_skins ) ) {
		
		// Slug of theme activated.
		$current_skin = $options['juiz_sps_style'];
		$all_skins    = $core_skins + $custom_skins;

		// Since 3.0.0: the Extras skins (`skin-*` slugs) first.
		$extra_skins = array();
		foreach ( $all_skins as $slug => $skin ) {
			if ( 0 === strpos( (string) $slug, 'skin-' ) ) {
				$extra_skins[ $slug ] = $skin;
			}
		}
		$all_skins = $extra_skins + $all_skins;

		echo juiz_sps_get_fieldset_open( isset( $args['title'] ) ? $args['title'] : __( 'Choose a style to display', 'juiz-social-post-sharer' ) );

		foreach ( $all_skins as $slug => $skin ) {
			$skin_author = isset( $skin['author'] ) ? esc_html( $skin['author'] ) : '';
			$skin_author = isset( $skin['author_url'] ) ? '<a href="' . esc_url( $skin['author_url'] ) . '" target="_blank">' . $skin_author . '</a>' : $skin_author;
			$skin_name   = isset( $skin['name'] ) ? esc_html( $skin['name'] ) : __( "This skin doesn't have a name", 'juiz-social-post-sharer' );
			$is_extra    = 0 === strpos( (string) $slug, 'skin-' );
			// Since 3.0.0: no author on the Extras skins (they all come from the plugin author), the badge says where they come from.
			$skin_name   = isset( $skin['author'] ) && ! $is_extra ? sprintf( __( '%1$s by %2$s', 'juiz-social-post-sharer' ), $skin_name, $skin_author) : $skin_name;
			$demo_src     = isset( $skin['demo_url'] ) ? esc_url( set_url_scheme( $skin['demo_url'] ) ) : JUIZ_SPS_PLUGIN_URL . 'skins/' . $slug . '/demo.png';
			$demo_src_2x  = isset( $skin['demo_url_2x'] ) ? esc_url( set_url_scheme( $skin['demo_url_2x'] ) ) : null;

			// Since 3.0.0: a card per skin, its preview drawn with the chosen networks (the image is the fallback).
			echo '<p class="juiz_sps_styles_options jsps-skin-card">
					<input id="jsps_style_' . esc_attr( $slug ) . '" value="' . esc_attr( $slug ) . '" name="' . JUIZ_SPS_SETTING_NAME . '[juiz_sps_style]" type="radio" ' . ( (string) $current_skin === (string) $slug ? ' checked="checked"' : '' ) . ' />
					<label for="jsps_style_' . esc_attr( $slug ) . '">
						<span class="juiz_sps_demo_styles jsps-preview-host" data-jsps-preview="' . esc_attr( $slug ) . '">
							<img src="' . $demo_src . '"' . ( isset( $demo_src_2x ) ? ' srcset="' . $demo_src_2x . ' 2x"' : '' ) . ' alt="" loading="lazy">
						</span>
						<span class="jsps-skin-meta"><span class="juiz_sps_style_name">' . $skin_name . '</span>'
						. ( $is_extra ? '<span class="jsps-skin-badge">' . esc_html__( 'Extra', 'juiz-social-post-sharer' ) . '</span>' : '' ) . '</span>
					</label>
				</p>';
		}

		echo '</fieldset>';
	}

	// Includes the Extras teaser (3.0.0, was a "coming soon" newsletter form).
	include_once('partials/promo-form.php');
	if ( function_exists( 'jsps_promo_form' ) ) {
		jsps_promo_form();
	}
}
}

// Checkboxes fields of networks.
if ( ! function_exists( 'juiz_sps_setting_checkbox_network_selection' ) ) {
function juiz_sps_setting_checkbox_network_selection( $args = array() ) {
	$y = $n = '';
	$options = jsps_get_option();

	if ( is_array( $options ) ) {

		$all_networks = jsps_get_all_registered_networks();

		// Set the visibility value to the all_networks array from juiz_sps_networks option.
		foreach( $all_networks as $k => $v ) {
			if ( isset( $options['juiz_sps_networks'][ $k ] ) ) {
				// [ $k ][0] is retro compat from < 2.0.0
				$all_networks[ $k ]['visible'] = isset( $options['juiz_sps_networks'][ $k ]['visible'] ) ? $options['juiz_sps_networks'][ $k ]['visible'] : $options['juiz_sps_networks'][ $k ][0];
			}
			/*else {
				// Avoid activating new networks for existing users.
				// Or should it? Otherwise this option is useless for new buttons.
				$all_networks[ $k ]['visible'] = 0;
			}*/
		}

		$networks = jsps_get_displayable_networks( $all_networks, $options['juiz_sps_order'] );

		// Start the admin markup.
		echo juiz_sps_get_fieldset_open( isset( $args['title'] ) ? $args['title'] : __( 'Display those following social networks:', 'juiz-social-post-sharer' ) );
		echo '<div class="jsps-drag-container">
				<div id="jsps-draggable-networks">
					<div class="juiz-sps-squared-options">';

		foreach ( $networks as $k => $v ) {
			$icon         = jsps_get_network_html_icon($k, $v);
			$network_name = isset( $v['name'] ) ? $v['name'] : $k;
			$is_checked   = ( $v['visible'] == 1 ) ? ' checked="checked"' : '';
			$is_js_test   = ( $k == 'pinterest' ) ? ' <em>(' . __( 'uses JavaScript to work', 'juiz-social-post-sharer' ) . ')</em>' : '';

			echo '<p class="juiz_sps_options_p" data-network="' . esc_attr( $k ) . '" data-name="' . esc_attr( $network_name ) . '">
					<input id="jsps_network_selection_' . esc_attr( $k ) . '" value="' . esc_attr( $k ) . '" name="' . JUIZ_SPS_SETTING_NAME . '[juiz_sps_networks][]" type="checkbox"
				' . $is_checked . ' />
			  		<label for="jsps_network_selection_' . esc_attr( $k ) . '"' . ( isset( $v['color'] ) ? ' style="--custom-color: ' . esc_attr( $v['color'] ) . '"' : '' ) . '>
			  			<span class="jsps_demo_icon">
			  				' . $icon . '
			  			</span>
			  			<span class="jsps_demo_name">' . esc_html( $network_name ) . '' . $is_js_test . '</span>
			  		</label>
			  		<input type="hidden" name="' . JUIZ_SPS_SETTING_NAME . '[juiz_sps_order][]" value=' . esc_attr( $k ) . '>
			  		<span class="juiz-sps-handle" aria-hidden="true"></span>
			  	</p>';
		}

		echo '</div></div></div></fieldset>';

		// List of coming network support.
		?>
		<div class="jsps-future-networks">
			<p><?php 
				printf( 
					__( '%sYou don’t see your favorite network here?%s I might be already working on it! You can see the list of incoming network support, or suggest new ones. If you are a developer, you can also build your own one. You can also see our %sroadmap%s.', 'juiz-social-post-sharer' ),
					'<strong>',
					'</strong><br>',
					'<a href="' . jsps_get_roadmap_url() . '">',
					'</a>'
				); ?></p>
			<p>
				<a class="button button-secondary" href="<?php echo esc_url( jsps_get_requested_networks_url() ); ?>">
					<i class="dashicons dashicons-list-view" aria-hidden="true"></i>&nbsp;<?php _e( 'See the requested networks', 'juiz-social-post-sharer' ); ?>
				</a>
				<a class="button button-secondary" href="<?php echo jsps_get_issue(); ?>">
					<i class="dashicons dashicons-welcome-add-page" aria-hidden="true"></i>&nbsp;<?php _e('Suggest new one', 'juiz-social-post-sharer'); ?>
				</a>
				<a class="button button-secondary" href="<?php echo jsps_get_public_website( 'doc/tutorial-create-a-custom-button.html', array('source' => 'wp-plugin', 'medium' => 'settings', 'campaign' => 'create-your-own' ) ); ?>">
					<i class="dashicons dashicons-welcome-learn-more" aria-hidden="true"></i>&nbsp;<?php _e('Create your own', 'juiz-social-post-sharer'); ?>
				</a>
			</p>
		</div>
		<?php
		// For AJAX notification.
		juiz_sps_get_notification_markup();

	}
}
}

// input for twitter username
if ( ! function_exists( 'juiz_sps_setting_input_twitter_user' ) ) {
function juiz_sps_setting_input_twitter_user() {
	$options = jsps_get_option();
	if ( is_array( $options ) ) {
		$username = isset( $options['juiz_sps_twitter_user'] ) ? $options['juiz_sps_twitter_user'] : '';
	echo '<p class="juiz_sps_options_p juiz_option_twitter_name">
			<input id="juiz_sps_twitter_user" value="' . esc_attr( $username ) . '" name="' . JUIZ_SPS_SETTING_NAME . '[juiz_sps_twitter_user]" type="text" aria-describedby="juiz_sps_twitter_user_desc"> <em id="juiz_sps_twitter_user_desc">(' . esc_html__( 'Username without "@"', 'juiz-social-post-sharer' ) . ')</em>
	  	</p>';
	}
}
}

// Facebook app ID, for the Messenger button (since 2.6.1).
if ( ! function_exists( 'juiz_sps_setting_input_facebook_app_id' ) ) {
function juiz_sps_setting_input_facebook_app_id() {
	$options = jsps_get_option();
	$app_id  = is_array( $options ) && isset( $options['juiz_sps_facebook_app_id'] ) ? $options['juiz_sps_facebook_app_id'] : '';

	echo '<p class="juiz_sps_options_p juiz_option_facebook_app_id">
			<input id="juiz_sps_facebook_app_id" value="' . esc_attr( $app_id ) . '" name="' . JUIZ_SPS_SETTING_NAME . '[juiz_sps_facebook_app_id]" type="text" inputmode="numeric" pattern="[0-9]*" autocomplete="off" aria-describedby="juiz_sps_facebook_app_id_desc">
		</p>
		<p class="description" id="juiz_sps_facebook_app_id_desc">' . esc_html__( 'Optional, digits only. Without it, the Messenger button only works on mobile devices, where it opens the Messenger app. With it, the button opens the Messenger share dialog on computers too.', 'juiz-social-post-sharer' ) . '<br>'
		. sprintf(
			/* translators: %1$s and %2$s: opening and closing tags of the link to Meta for Developers. */
			esc_html__( 'To get one, create an app on %1$sMeta for Developers%2$s. In its "App settings › Basic", add the domain of your website to "App domains", then copy the "App ID" here.', 'juiz-social-post-sharer' ),
			'<a href="' . esc_url( 'https://developers.facebook.com/apps/' ) . '">',
			'</a>'
		) . '</p>';
}
}


// Advanced section text
if ( ! function_exists( 'juiz_sps_section_text_display' ) ) {
function juiz_sps_section_text_display() {
	echo '<p class="juiz_sps_section_intro">' . __( 'You can choose precisely the types of content that will benefit from the sharing buttons.', 'juiz-social-post-sharer' ) . '</p>';
}
}
// checkbox for type of content
if ( ! function_exists( 'juiz_sps_setting_checkbox_content_type' ) ) {
function juiz_sps_setting_checkbox_content_type() {
	$pts	= get_post_types( array( 'public'=> true, 'show_ui' => true, '_builtin' => true ) );
	$cpts	= get_post_types( array( 'public'=> true, 'show_ui' => true, '_builtin' => false ) );
	$options = jsps_get_option();
	$all_lists_icon = '<span class="dashicons-before dashicons-editor-ul"></span>';
	$all_lists_selected = '';

	if ( is_array( $options['juiz_sps_display_in_types'] ) ) {
		$all_lists_selected = in_array( 'all_lists', $options['juiz_sps_display_in_types'] ) ? 'checked="checked"' : '';
	}

	if ( is_array( $options ) && isset( $options['juiz_sps_display_in_types'] ) && is_array( $options['juiz_sps_display_in_types'] ) ) {
		
		global $wp_post_types;
		$no_icon = '<span class="jsps_no_icon">&#160;</span>';

		// classical post type listing
		foreach ( $pts as $pt ) {

			$selected = in_array( $pt, $options['juiz_sps_display_in_types'] ) ? 'checked="checked"' : '';
			$icon = '';

			switch( $wp_post_types[ $pt ]->name ) {
				case 'post' :
					$icon = 'dashicons-before dashicons-admin-post';
					break;
				case 'page' :
					$icon = 'dashicons-before dashicons-admin-page';
					break;
				case 'attachment' :
					$icon = 'dashicons-before dashicons-admin-media';
					break;
			}
			echo '<p class="juiz_sps_options_p"><input type="checkbox" name="' . JUIZ_SPS_SETTING_NAME . '[juiz_sps_display_in_types][]" id="' . $pt . '" value="' . $pt . '" ' . $selected . '> <label for="' . $pt . '"><span class="' . $icon . '"></span> ' . $wp_post_types[ $pt ]->label . '</label></p>';
		}

		// Custom post types listing
		if ( is_array( $cpts ) && ! empty( $cpts ) ) {
			foreach ( $cpts as $cpt ) {

				$selected = in_array( $cpt, $options['juiz_sps_display_in_types'] ) ? 'checked="checked"' : '';
				$icon = $no_icon;

				// image & dashicons support
				if ( isset( $wp_post_types[ $cpt ]->menu_icon ) && $wp_post_types[ $cpt ]->menu_icon ) {
					$icon = preg_match('#dashicons#', $wp_post_types[ $cpt ]->menu_icon) ?
							'<span class="dashicons ' . $wp_post_types[ $cpt ]->menu_icon . '"></span>'
							:
							'<img alt="&#8226;" src="' . esc_url( $wp_post_types[ $cpt ]->menu_icon ) . '" />';
				}

				echo '<p class="juiz_sps_options_p"><input type="checkbox" name="' . JUIZ_SPS_SETTING_NAME . '[juiz_sps_display_in_types][]" id="' . $cpt . '" value="' . $cpt . '" ' . $selected . '> <label for="' . $cpt . '">' . $icon . ' ' . $wp_post_types[ $cpt ]->label . '</label></p>';
			}
		}
	}
	echo '<p class="juiz_sps_options_p"><input type="checkbox" name="' . JUIZ_SPS_SETTING_NAME . '[juiz_sps_display_in_types][]" id="all_lists" value="all_lists" ' . $all_lists_selected . '> <label for="all_lists">' . $all_lists_icon . ' ' . sprintf( __( 'Lists of articles %s(blog, archives, search results, etc.)%s', 'juiz-social-post-sharer' ), '<em>', '</em>' ) . '</label></p>';
}
}

// where display buttons
// radio fields styles choice
if ( ! function_exists( 'juiz_sps_setting_radio_where' ) ) {
function juiz_sps_setting_radio_where() {

	$options = jsps_get_option();

	$w_bottom = $w_top = $w_both = $w_nowhere = '';
	if ( is_array( $options ) && isset( $options['juiz_sps_display_where'] ) )
		${'w_' . $options['juiz_sps_display_where']} = ' checked="checked"';
	
	// Since 3.0.0: a card per choice, with a drawing of the page (`nowhere` new in 1.2.2).
	$choices = array(
		'bottom'  => array( 'jsps_w_b', __( 'Content bottom', 'juiz-social-post-sharer' ) ),
		'top'     => array( 'jsps_w_t', __( 'Content top', 'juiz-social-post-sharer' ) ),
		'both'    => array( 'jsps_w_2', __( 'Both', 'juiz-social-post-sharer' ) ),
		'nowhere' => array( 'jsps_w_0', __( "I'm a ninja, I want to use the shortcode only!", 'juiz-social-post-sharer' ) ),
	);

	echo '<div class="jsps-place-cards">';
	foreach ( $choices as $value => $choice ) {
		$top    = in_array( $value, array( 'top', 'both' ), true );
		$bottom = in_array( $value, array( 'bottom', 'both' ), true );

		echo '<p class="juiz_sps_options_p jsps-place-card">
				<input id="' . esc_attr( $choice[0] ) . '" value="' . esc_attr( $value ) . '" name="' . esc_attr( JUIZ_SPS_SETTING_NAME ) . '[juiz_sps_display_where]" type="radio"' . ( ${'w_' . $value} ? ' checked="checked"' : '' ) . ' />
				<label for="' . esc_attr( $choice[0] ) . '">
					<span class="jsps-place-drawing" aria-hidden="true"><span class="' . ( $top ? 'is-on' : 'is-off' ) . '"></span><span></span><span></span><span></span><span></span><span class="' . ( $bottom ? 'is-on' : 'is-off' ) . '"></span></span>
					<strong>' . esc_html( $choice[1] ) . '</strong>
				</label>
			</p>';
	}
	echo '</div>';
}
}



// Advanced section text
if ( ! function_exists( 'juiz_sps_section_text_advanced' ) ) {
function juiz_sps_section_text_advanced() {
	echo '<p class="juiz_sps_section_intro">' . __( 'Modify advanced settings of the plugin. Some of them needs JavaScript (only one file loaded)', 'juiz-social-post-sharer' ) . '</p>';
}
}


// radio fields Y or N for hide text
if ( ! function_exists( 'juiz_sps_setting_radio_hide_social_name' ) ) {
function juiz_sps_setting_radio_hide_social_name() {
	$y = $n = '';
	$options = jsps_get_option();

	if ( is_array( $options ) ) {
		( isset( $options['juiz_sps_hide_social_name'] ) && $options['juiz_sps_hide_social_name'] == 1 ) ? $y = ' checked="checked"' : $n = ' checked="checked"';
		$core_skins   = jsps_get_core_skins();
		$custom_skins = jsps_get_custom_skins();
		$all_skins    = $core_skins + $custom_skins;

		echo '<img class="jsps-gif-demo" src="' . JUIZ_SPS_PLUGIN_ASSETS . 'img/jsps-icon-only.gif" width="350" height="60">';

		if ( isset( $all_skins[ $options['juiz_sps_style'] ]['support_hidden_name'] ) && $all_skins[ $options['juiz_sps_style'] ]['support_hidden_name'] === false ) {
			echo jsps_get_notif(
				'is-error',
				__( 'This buttons skin tells there is no support for hidden name.', 'juiz-social-post-sharer' )
			);
		} elseif ( isset( $all_skins[ $options['juiz_sps_style'] ]['support_hidden_name'] ) && $all_skins[ $options['juiz_sps_style'] ]['support_hidden_name'] === true ) {
			echo jsps_get_notif(
				'is-success',
				__( 'This buttons skin tells there is a support of hidden name.', 'juiz-social-post-sharer' )
			);
		} else {
			echo jsps_get_notif(
				'',
				__( 'We can\'t tell if the button skin supports the hidden name option.', 'juiz-social-post-sharer' )
			);
		}

		echo '<input id="jsps_hide_name_y" value="1" name="' . JUIZ_SPS_SETTING_NAME . '[juiz_sps_hide_social_name]" type="radio" ' . $y . ' />
			<label for="jsps_hide_name_y">' . __( 'Yes', 'juiz-social-post-sharer' ) . '</label>
				
			<input id="jsps_hide_name_n" value="0" name="' . JUIZ_SPS_SETTING_NAME . '[juiz_sps_hide_social_name]" type="radio" ' . $n . ' />
			<label for="jsps_hide_name_n">' . __( 'No', 'juiz-social-post-sharer' ) . '</label>';
	}
}
}

// Radio fields Y or N for compact display
if ( ! function_exists( 'juiz_sps_setting_radio_compact_display' ) ) {
function juiz_sps_setting_radio_compact_display() {
	$y = $n = '';
	$options = jsps_get_option();

	if ( is_array( $options ) )
		$core_skins   = jsps_get_core_skins();
		$custom_skins = jsps_get_custom_skins();
		$all_skins    = $core_skins + $custom_skins;

		if ( isset( $all_skins[ $options['juiz_sps_style'] ]['support_compact'] ) && $all_skins[ $options['juiz_sps_style'] ]['support_compact'] === false ) {
			echo jsps_get_notif(
				'is-error',
				__( 'This buttons skin tells there is no support for compact display.', 'juiz-social-post-sharer' )
			);
		} elseif ( isset( $all_skins[ $options['juiz_sps_style'] ]['support_compact'] ) && $all_skins[ $options['juiz_sps_style'] ]['support_compact'] === true ) {
			echo jsps_get_notif(
				'is-success',
				__( 'This buttons skin tells there is a support of compact display.', 'juiz-social-post-sharer' )
			);
		} else {
			echo jsps_get_notif(
				'',
				__( 'We can\'t tell if the button skin supports the compact display.', 'juiz-social-post-sharer' )
			);
		}

		( isset( $options['juiz_sps_compact_display'] ) && $options['juiz_sps_compact_display'] == 1 ) ? $y = ' checked="checked"' : $n = ' checked="checked"';
	
	echo '<input id="jsps_compact_display_y" value="1" name="' . JUIZ_SPS_SETTING_NAME . '[juiz_sps_compact_display]" type="radio" ' . $y . ' />
		<label for="jsps_compact_display_y">' . __( 'Yes', 'juiz-social-post-sharer' ) . '</label>
			
		<input id="jsps_compact_display_n" value="0" name="' . JUIZ_SPS_SETTING_NAME . '[juiz_sps_compact_display]" type="radio" ' . $n . ' />
		<label for="jsps_compact_display_n">' . __( 'No', 'juiz-social-post-sharer' ) . '</label>';
}
}

// radio fields Y or N for target _blank
if ( ! function_exists( 'juiz_sps_setting_radio_target_link' ) ) {
function juiz_sps_setting_radio_target_link() {
	$y = $n = '';
	$options = jsps_get_option();

	if ( is_array( $options ) )
		( isset( $options['juiz_sps_target_link'] ) && $options['juiz_sps_target_link'] == 1 ) ? $y = ' checked="checked"' : $n = ' checked="checked"';
	
	echo '<input id="jsps_target_link_y" value="1" name="' . JUIZ_SPS_SETTING_NAME . '[juiz_sps_target_link]" type="radio" ' . $y . ' />
		<label for="jsps_target_link_y">' . __( 'Yes', 'juiz-social-post-sharer' ) . '</label>
			
		<input id="jsps_target_link_n" value="0" name="' . JUIZ_SPS_SETTING_NAME . '[juiz_sps_target_link]" type="radio" ' . $n . ' />
		<label for="jsps_target_link_n">' .  __( 'No', 'juiz-social-post-sharer' ) . '</label>';
}
}

// radio fields Y or N for pinterest sniffing
if ( ! function_exists( 'juiz_sps_setting_radio_force_snif' ) ) {
function juiz_sps_setting_radio_force_snif() {
	$y = $n = '';
	$options = jsps_get_option();

	if ( is_array( $options ) )
		( isset( $options['juiz_sps_force_pinterest_snif'] ) && $options['juiz_sps_force_pinterest_snif'] == 1 ) ? $y = ' checked="checked"' : $n = ' checked="checked"';
	
	echo '	<input id="jsps_forcer_snif_y" value="1" name="' . JUIZ_SPS_SETTING_NAME . '[juiz_sps_force_pinterest_snif]" type="radio" ' . $y . ' />
			<label for="jsps_forcer_snif_y">' . __( 'Yes', 'juiz-social-post-sharer' ) . '</label>
			
			<input id="jsps_forcer_snif_n" value="0" name="' . JUIZ_SPS_SETTING_NAME . '[juiz_sps_force_pinterest_snif]" type="radio" ' . $n . ' />
			<label for="jsps_forcer_snif_n">' . __( 'No', 'juiz-social-post-sharer' ) . '</label>';
}
}

// radio fields Y or N for counter
if ( ! function_exists( 'juiz_sps_setting_radio_counter' ) ) {
function juiz_sps_setting_radio_counter() {

	$y = $n = '';
	$options = jsps_get_option();

	( isset( $options['juiz_sps_counter'] ) && $options['juiz_sps_counter'] == 1 ) ? $y = ' checked="checked"' : $n = ' checked="checked"';
	
	echo jsps_get_notif(
		'is-info',
		sprintf( __( 'Counters are internal tool for your website. Most social networks don’t allow developers to count real URL sharing nowadays. %sMore info%s', 'juiz-social-post-sharer' ), '<a href="' . jsps_get_public_website( 'counters-are-fake.html', array('source' => 'wp-plugin', 'medium' => 'settings', 'campaign' => 'counter-option' ) ) . '">', '</a>' )
	);

	echo '<p>
			<input id="jsps_counter_y" value="1" name="' . JUIZ_SPS_SETTING_NAME . '[juiz_sps_counter]" type="radio" ' . $y . ' />
			<label for="jsps_counter_y">'. __('Yes', 'juiz-social-post-sharer') . '</label>
			
			<input id="jsps_counter_n" value="0" name="' . JUIZ_SPS_SETTING_NAME . '[juiz_sps_counter]" type="radio" ' . $n . ' />
			<label for="jsps_counter_n">' . __( 'No', 'juiz-social-post-sharer' ) . '</label>
		</p>';
}
}

// radio fields for what to display as counter
if ( ! function_exists( 'juiz_sps_setting_radio_counter_option' ) ) {
function juiz_sps_setting_radio_counter_option() {

	$options = jsps_get_option();
	if ( is_array( $options ) ) {
		$both 		= ( isset( $options['juiz_sps_counter_option'] ) && $options['juiz_sps_counter_option'] == 'both' ) ? ' checked="checked"' : '';
		$total 		= ( isset( $options['juiz_sps_counter_option'] ) && $options['juiz_sps_counter_option'] == 'total' ) ? ' checked="checked"' : '';
		$subtotal 	= ( isset( $options['juiz_sps_counter_option'] ) && $options['juiz_sps_counter_option'] == 'subtotal' ) ? ' checked="checked"' : '';

		if ( $both == '' && $total == '' && $subtotal == '' ) {
			$both = 'checked="checked"';
		}
	}
	
	echo '	<input id="jsps_counter_both" value="both" name="' . JUIZ_SPS_SETTING_NAME . '[juiz_sps_counter_option]" type="radio" ' . $both . ' />
			<label for="jsps_counter_both">' . __( 'Total &amp; Sub-totals', 'juiz-social-post-sharer' ) . '</label>
			
			<input id="jsps_counter_total" value="total" name="' . JUIZ_SPS_SETTING_NAME . '[juiz_sps_counter_option]" type="radio" ' . $total . ' />
			<label for="jsps_counter_total">' . __( 'Only Total', 'juiz-social-post-sharer' ) . '</label>

			<input id="jsps_counter_subtotal" value="subtotal" name="' . JUIZ_SPS_SETTING_NAME . '[juiz_sps_counter_option]" type="radio" ' . $subtotal . ' />
			<label for="jsps_counter_subtotal">' . __( 'Only Sub-totals', 'juiz-social-post-sharer' ) . '</label>';
}
}

// radio fields for deactivating CSS loading.
if ( ! function_exists( 'juiz_sps_setting_radio_use_css' ) ) {
function juiz_sps_setting_radio_use_css() {

	$options = jsps_get_option();
	if ( is_array( $options ) ) {
		$nope 		 = ( isset( $options['juiz_sps_css_files'] ) && $options['juiz_sps_css_files'] == 'nope' ) ? ' checked="checked"' : '';
		$both 		 = ( isset( $options['juiz_sps_css_files'] ) && $options['juiz_sps_css_files'] == 'both' ) ? ' checked="checked"' : '';
		$modal_css 	 = ( isset( $options['juiz_sps_css_files'] ) && $options['juiz_sps_css_files'] == 'modal' ) ? ' checked="checked"' : '';
		$buttons_css = ( isset( $options['juiz_sps_css_files'] ) && $options['juiz_sps_css_files'] == 'buttons' ) ? ' checked="checked"' : '';

		if ( $nope == '' && $both == '' && $modal_css == '' && $buttons_css == '' ) {
			$nope = 'checked="checked"';
		}
	}
	
	echo '<input id="jsps_css_file_nope" value="nope" name="' . JUIZ_SPS_SETTING_NAME . '[juiz_sps_css_files]" type="radio" ' . $nope . ' />
			<label for="jsps_css_file_nope">' . __( 'Nope, load the plugin’s', 'juiz-social-post-sharer' ) . '</label>
			
			<input id="jsps_css_file_modal" value="modal" name="' . JUIZ_SPS_SETTING_NAME . '[juiz_sps_css_files]" type="radio" ' . $modal_css . ' />
			<label for="jsps_css_file_modal">' . __( 'for the modal', 'juiz-social-post-sharer' ) . '</label>

			<input id="jsps_css_file_buttons" value="buttons" name="' . JUIZ_SPS_SETTING_NAME . '[juiz_sps_css_files]" type="radio" ' . $buttons_css . ' />
			<label for="jsps_css_file_buttons">' . __( 'for the buttons', 'juiz-social-post-sharer' ) . '</label>

			<input id="jsps_css_file_both" value="both" name="' . JUIZ_SPS_SETTING_NAME . '[juiz_sps_css_files]" type="radio" ' . $both . ' />
			<label for="jsps_css_file_both">' . __( 'for both (Ninja!)', 'juiz-social-post-sharer' ) . '</label>';
}
}

// Radio fields for the icons rendering mode (since 2.5.0).
if ( ! function_exists( 'juiz_sps_setting_radio_icon_rendering' ) ) {
function juiz_sps_setting_radio_icon_rendering() {
	$options = jsps_get_option();
	$mode    = is_array( $options ) && isset( $options['juiz_sps_icon_rendering'] ) && in_array( $options['juiz_sps_icon_rendering'], array( 'auto', 'svg', 'font' ), true ) ? $options['juiz_sps_icon_rendering'] : 'font';
	$choices = array(
		'auto' => __( 'Automatic: SVG icons when the skin supports them (recommended)', 'juiz-social-post-sharer' ),
		'svg'  => __( 'Always SVG icons', 'juiz-social-post-sharer' ),
		'font' => __( 'Icon font (legacy)', 'juiz-social-post-sharer' ),
	);

	foreach ( $choices as $value => $label ) {
		echo '<p class="juiz_sps_options_p"><input id="jsps_icon_rendering_' . esc_attr( $value ) . '" value="' . esc_attr( $value ) . '" name="' . esc_attr( JUIZ_SPS_SETTING_NAME ) . '[juiz_sps_icon_rendering]" type="radio" ' . checked( $mode, $value, false ) . ' />
			<label for="jsps_icon_rendering_' . esc_attr( $value ) . '">' . esc_html( $label ) . '</label></p>';
	}
}
}

// Radio fields for the assets loading strategy (since 2.4.0).
if ( ! function_exists( 'juiz_sps_setting_radio_assets_loading' ) ) {
function juiz_sps_setting_radio_assets_loading() {
	$options = jsps_get_option();
	$mode    = is_array( $options ) && isset( $options['juiz_sps_assets_loading'] ) && 'auto' === $options['juiz_sps_assets_loading'] ? 'auto' : 'always';

	echo '<input id="jsps_assets_loading_auto" value="auto" name="' . esc_attr( JUIZ_SPS_SETTING_NAME ) . '[juiz_sps_assets_loading]" type="radio" ' . checked( $mode, 'auto', false ) . ' />
			<label for="jsps_assets_loading_auto">' . esc_html__( 'Only where buttons are displayed', 'juiz-social-post-sharer' ) . '</label>

			<input id="jsps_assets_loading_always" value="always" name="' . esc_attr( JUIZ_SPS_SETTING_NAME ) . '[juiz_sps_assets_loading]" type="radio" ' . checked( $mode, 'always', false ) . ' />
			<label for="jsps_assets_loading_always">' . esc_html__( 'On every page (safest with any theme)', 'juiz-social-post-sharer' ) . '</label>';
}
}

// Mail section text
if ( ! function_exists( 'juiz_sps_section_text_mail' ) ) {
function juiz_sps_section_text_mail() {
	echo '<p class="juiz_sps_section_intro">' . __( 'You can customize texts to display when visitors share your content by mail button', 'juiz-social-post-sharer' ) . '.<br>' . sprintf( __( 'To perform customization, you can use %s%%%%title%%%%%s, %s%%%%siteurl%%%%%s or %s%%%%permalink%%%%%s variables.', 'juiz-social-post-sharer' ), '<code>', '</code>', '<code>', '</code>', '<code>', '</code>' ) . '</p>';
}
}

if ( ! function_exists( 'juiz_sps_setting_input_mail_subject' ) ) {
function juiz_sps_setting_input_mail_subject() {
	$options = jsps_get_option();
	if ( isset( $options['juiz_sps_mail_subject'] ) ) {
		echo '<input id="juiz_sps_mail_subject" value="' . esc_attr( $options['juiz_sps_mail_subject'] ) . '" name="' . JUIZ_SPS_SETTING_NAME . '[juiz_sps_mail_subject]" type="text">';
	}
}
}

if ( ! function_exists( 'juiz_sps_setting_textarea_mail_body' ) ) {
function juiz_sps_setting_textarea_mail_body() {
	$options = jsps_get_option();
	if ( isset( $options['juiz_sps_mail_body'] ) ) {
		echo '<textarea id="juiz_sps_mail_body" name="' . JUIZ_SPS_SETTING_NAME . '[juiz_sps_mail_body]" cols="55" rows="7">' . esc_textarea( $options['juiz_sps_mail_body'] ) . '</textarea>';
	}
}
}

if ( ! function_exists( 'juiz_sps_section_text_whats_new' ) ) {
function juiz_sps_section_text_whats_new() {
	echo '<p class="juiz_sps_section_intro">' . __( 'Discover what is fresh in your favorite Social Sharing plugin to keep track of updates.', 'juiz-social-post-sharer' ) . '.<br>' . sprintf( __( 'You can also display the %sWelcome Page%s to get a quick tour of the features.', 'juiz-social-post-sharer' ), '<a href="' . jsps_get_welcome_url() . '">', '</a>') . '</p>';
}
}

if ( ! function_exists( 'juiz_sps_setting_changelog' ) ) {
function juiz_sps_setting_changelog() {

	$output = '';

	// Use transient saved to be more performant.
	if ( $output = get_transient( JUIZ_SPS_SLUG . '-changelog' ) ) {
		echo $output;
		return;
	}

	$readme = file_get_contents( dirname( JUIZ_SPS_FILE ) . '/readme.txt');
	
	if ( preg_match( '#(.*)(==\s?Changelog\s?==)(.*)#ms', $readme, $matches ) ) {

		$output .= '<div class="juiz_sps_changelog">';
		$output .= '<h3 class="screen-reader-text">' . __( 'Changelog', 'juiz-social-post-sharer' ) . '</h3>';

		//$changelog = make_clickable( esc_html( $matches[3] ) );
		$changelog = $matches[3];

		// Some preg_replace for formatting.
		$changelog = preg_replace( '/`(.*?)`/', '<code>$1</code>', $changelog );
		$changelog = preg_replace( '/\*\*(.*?)\*\*/', '<strong>$1</strong>', $changelog);;

		// Titles
		$changelog = preg_replace( '/= (.*?) =/', '<h4>$1</h4>', $changelog );

		$sections = preg_split( '#<h4>(.*?)</h4>#', trim( $changelog ), -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY );

		for ($i = 0; $i < count( $sections ); $i++) {
			if ( $i % 2 ) {
				// Version changes.
				$reg_changes = '/(?:([\n]^\*[\S ]*){1}((?:[\n][\s]{1}\*[\S ]*)*))/m';
				if ( preg_match_all( $reg_changes, $sections[$i], $matches, PREG_SET_ORDER, 0 ) ) {

					$output .= '<ul class="juiz-changelog-list juiz-d1">';

					foreach($matches as $match) {
						// $match[0] - the whole block, subitem included
						// $match[1] - the item depth-1
						// $match[2] - the items in one string depth-2 (to be split)
						$thistring = preg_replace( '#\[(.*)\]\((([a-zA-Z0-9\.\:\/\-\_\#\?\=]*)(?: ?(\".*\"))?)?\)#', '<a href="$3" title=$4>$1</a>', substr( $match[1], 2 ) );
									$thistring = preg_replace( '#\(?@see ((?:https?:\/\/)?(?:[^@\n]+@)?(?:www\.)?([^:\/\n?]+)[\S]*)\)#', '(@see <a href="$1">$2</a>)', $thistring );
						$output .= '<li class="juiz-changelog-list-item juiz-d1">' . $thistring;

						if ( isset( $match[2] ) && ! empty( $match[2] ) ) {

							$output .= '<ul class="juiz-changelog-list juiz-d2">';

							$subitems = preg_split('#\s\*\s(.*)#', $match[2], -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY );

							for ($j = 0; $j < count( $subitems ); $j++) {
								if ( $j % 2 ) {
									$thisub = preg_replace( '#\[(.*)\]\((([a-zA-Z0-9\.\:\/\-\_\#\?\=]*)(?: ?(\".*\"))?)?\)#', '<a href="$3" title=$4>$1</a>', $subitems[$j] );
									$thisub = preg_replace( '#\(?@see ((?:https?:\/\/)?(?:[^@\n]+@)?(?:www\.)?([^:\/\n?]+)[\S]*)\)#', '(@see <a href="$1">$2</a>)', $thisub );
									$output .= '<li class="juiz-changelog-list-item juiz-d2">' . $thisub . '</li>';
								}
							}

							$output .= '</ul><!-- depth 2 -->';
						}

						$output .= '</li>';
					}

					$output .= '</ul><!-- depth 1 -->';
				}
			} else {
				// Version number.
				$output .= '<h4 class="juiz-changelog-version-number">' . $sections[$i] . '</h4>';
			}
		}

		$output .= '</div>';

	}

	echo $output;

	// Save this heavy processing code for later use.
	set_transient( JUIZ_SPS_SLUG . '-changelog', $output, 60*60*24*2 );
}
}

if ( ! function_exists( 'juiz_sps_section_text_skin_shop' ) ) {
function juiz_sps_section_text_skin_shop() {
	echo '<p class="juiz_sps_section_intro" id="jsps-skin-shop-intro">' . esc_html__( 'Premium skins and modules, made with the same care for accessibility and privacy: no tracker, no script added to your pages. One-time purchase, updates for life. They fund the free plugin, thank you!', 'juiz-social-post-sharer' ) . '</p>';

}
}

if ( ! function_exists( 'juiz_sps_setting_skin_shop' ) ) {
function juiz_sps_setting_skin_shop() {
	// Since 3.0.0: no "coming soon" promo form here anymore, the shop is open.
	echo '<section id="jsps-extras" class="jsps-skins-list">';

	/**
	 * Prints content at the top of the Extras tab of the settings, like the Nobs Extras panel (key, purchases).
	 * This place is inside the settings form: controls must belong to their own form,
	 * printed with {@link jsps_settings_after_form}, through the HTML `form` attribute.
	 *
	 * @hook jsps_extras_panel
	 *
	 * @since  3.0.0 First version
	 */
	do_action( 'jsps_extras_panel' );

	echo '
		<h3 class="jsps-h3-like">' . esc_html__( 'Available extras', 'juiz-social-post-sharer' ) . '</h3>
		' . jsps_get_sale_terms_markup() . '

		<noscript>
			<p class="jsps-no-script-info">' . esc_html__( 'Sorry, for performance issue, this listing needs JavaScript activated.', 'juiz-social-post-sharer') . '</p>
			<p>' . sprintf( __( 'You can still visit the %sofficial website%s for further information.', 'juiz-social-post-sharer' ), '<a href="' . jsps_get_public_website( '', array('source' => 'wp-plugin', 'medium' => 'settings', 'campaign' => 'no-js' ) ) . '">', '</a>' ) . '</p>	
		</noscript>

		<div id="jsps-skin-list-drop" aria-live="polite">
			<span class="jsps-spinner" aria-hidden="true"></span><span class="screen-reader-text">' . esc_html__( 'Loading the shop…', 'juiz-social-post-sharer' ) . '</span>
		</div>
		' . jsps_get_lightbox_markup() . '
	</section>';
}
}

// The page layout/form
if ( ! function_exists( 'juiz_sps_settings_page' ) ) {
	function juiz_sps_settings_page() {
	?>

	<div id="juiz-sps" class="wrap jsps-settings">
		<header class="jsps-header">
			<h1>
				<img src="<?php echo esc_url( JUIZ_SPS_PLUGIN_ASSETS . 'admin/nobs-logo-light.svg' ); ?>" width="249" height="48" alt="Nobs • Share Buttons">
				<span class="jsps-version"><?php echo esc_html( JUIZ_SPS_VERSION ); ?></span>
			</h1>
			<div class="jsps-header-actions">
				<a href="<?php echo esc_url( jsps_get_welcome_url() ); ?>"><?php esc_html_e( 'What’s new', 'juiz-social-post-sharer' ); ?></a>
				<a href="<?php echo esc_url( jsps_get_public_website( 'doc/', array( 'source' => 'wp-plugin', 'medium' => 'header', 'campaign' => 'settings' ) ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Documentation', 'juiz-social-post-sharer' ); ?><span class="screen-reader-text"> <?php esc_html_e( '(opens a new tab)', 'juiz-social-post-sharer' ); ?></span></a>
				<span class="jsps-unsaved" hidden><span class="jsps-unsaved-dot" aria-hidden="true"></span><?php esc_html_e( 'Unsaved changes', 'juiz-social-post-sharer' ); ?></span>
				<button type="submit" form="jsps-settings-form" class="jsps-save"><?php esc_html_e( 'Save Changes' ); ?></button>
			</div>
		</header>

		<div class="jsps-tabs-slot"></div>

		<?php // WordPress puts its notices ("Settings saved"…) right after this mark, not in the header. ?>
		<hr class="wp-header-end">

		<div class="jsps-tab-head" hidden></div>

		<?php echo jsps_get_preview_band(); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in the function. ?>

		<div class="jsps-layout">
			<div class="jsps-main-body">
				<?php if ( isset( $_GET['message'] ) && $_GET['message'] === '1337' ) { // phpcs:ignore WordPress.Security.NonceVerification ?>
				<div class="error settings-error">
					<p>
						<strong><?php echo sprintf( __( 'You must chose at least one %stype of content%s.', 'juiz-social-post-sharer' ), '<a href="#post">', '</a>' ); ?></strong><br>
						<em><?php _e( 'Is you don\'t want to use this plugin more longer, go to Plugins section and deactivate it.', 'juiz-social-post-sharer' ); ?></em></p>
				</div>
				<?php } ?>

				<form method="post" action="options.php" id="jsps-settings-form">
					<?php
						settings_fields( JUIZ_SPS_SETTING_NAME );
						do_settings_sections( JUIZ_SPS_SLUG );
					?>
					<p class="jsps-form-end"><?php submit_button( __( 'Save Changes' ), 'primary', 'jsps_submit', false ); ?></p>
				</form>

				<?php
				/**
				 * Prints content right after the settings form, like the forms used by the
				 * controls of {@link jsps_extras_panel} (a form can't be inside another one).
				 *
				 * @hook jsps_settings_after_form
				 *
				 * @since  3.0.0 First version
				 */
				do_action( 'jsps_settings_after_form' );
				?>
			</div><!-- .jsps-main-body -->

			<?php echo jsps_get_support_block(); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in the function. ?>
		</div><!-- .jsps-layout -->

		<?php
		// The buttons of every network, cloned by the live previews (admin.js).
		echo jsps_get_preview_template(); // phpcs:ignore WordPress.Security.EscapeOutput -- markup of the front buttons.
		?>
		<script type="application/json" id="jsps-skins-css"><?php echo wp_json_encode( jsps_get_skins_css_urls() ); ?></script>

		<div class="nobs-modal-container" tabindex="-1" role="modal" aria-hidden="true" aria-labelledby="nobs-modal-title">
			<div class="nobs-modal">
				<div class="nobs-modal-icon"></div>
				<div class="nobs-modal-title" id="nobs-modal-title"></div>
				<div class="nobs-modal-content"></div>
				<div class="nobs-modal-actions">
					<button id="nobs-modal-close" class="button" aria-hidden="true"><?php _e('Close'); ?></button>
					<button id="nobs-modal-primary" class="button button-primary" id="close" aria-hidden="true"></button>
				</div>
			</div>
		</div>
	</div><!-- .wrap -->

	<?php
	} // Eo juiz_sps_settings_page()
} // Eo If function_exists()