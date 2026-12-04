<?php
if ( ! defined( 'ABSPATH' ) ) {
	die( 'Cheatin&#8217; uh?' );
}

/**
 * Get the core array of skins.
 * 
 * @param  (array) $core_skins The skins array.
 * @return (array)             Filtered new array of Core Skins.
 *
 * @since  2.0.0
 * @author Geoffrey Crofte
 */
function jsps_get_core_skins( $core_skins = array() ) {

	/**
	 * Filters the list of Core Skins. This hook is used by the Core Plugin itself.
	 * <br> **You shouldn't use this hook**: use {@link jsps_register_custom_skin} instead.
	 * 
	 * @hook jsps_register_core_skin
	 *
 	 * @since  2.0.0 First version
 	 *
 	 * @param  {array}  cskins=array()               The list of Core Skins.
 	 * @param  {array}  cskins.slug                  Info of a skin where `slug` is its shortname.
 	 * @param  {string} cskins.slug.name             The visible name of the skin.
 	 * @param  {string} cskins.slug.demo_url_2x      The image used for the option in admin.
 	 * @param  {boolean} cskins.slug.support_compact Does it have compact mode (tinier verion) support. 
 	 * @param  {boolean} cskins.slug.support_hidden_name Does it have hidden name support. 
 	 * @param  {boolean} cskins.slug.support_svg_icons Does it style SVG icons (`.jsps-svg-icons` container, `svg.jsps-svg` icons)? Since 2.5.0.
 	 *
 	 * @return {array}                    The list of Core Skins.
	 */
	$core_skins = apply_filters( 'jsps_register_core_skin', $core_skins );
	return $core_skins;
}

/**
 * Get the custom array of skins.
 * 
 * @param  (array) $custom_skins The custom skins array.
 * @return (array)               Filtered new array of Custom Skins.
 *
 * @since  2.0.0
 * @author Geoffrey Crofte
 */
function jsps_get_custom_skins( $custom_skins = array() ) {

	/**
	 * Filters the list of Custom Skins. It's the best way to add visual themes via external plugins or themes. You can also add skins directly in your theme. Follow this tutorial to do it: {@tutorial create-buttons-skin}  
	 * 
	 * @hook jsps_register_custom_skin
	 * @tutorial create-buttons-skin
	 *
 	 * @since  2.0.0 First version
 	 *
 	 * @param  {array}  cskins=array()          The list of Custom Skins.
 	 * @param  {array}  cskins.slug             Info of a skin where `slug` is its shortname.
 	 * @param  {string} cskins.slug.name        The visible name of the skin.
 	 * @param  {string} cskins.slug.author      The Name of the author displayed in the admin.
 	 * @param  {string} cskins.slug.author_url  The URL of the author displayed in the admin.
 	 * @param  {string} cskins.slug.css_url     The CSS URL used to style the skin.
 	 * @param  {string} cskins.slug.demo_url    The image of the demo to display it in the admin.
 	 * @param  {string} cskins.slug.demo_url_2x      The image used for the option in admin.
 	 * @param  {boolean} cskins.slug.support_compact Does it have compact mode (tinier verion) support. 
 	 * @param  {boolean} cskins.slug.support_svg_icons Does it style SVG icons? With the "Automatic" icons option, skins without it keep the icon font. Since 2.5.0. Skins in a theme folder declare it with an `Icons: svg` line in the comment header of their CSS file.
 	 *
 	 * @return {array}                          The list of Core Skins.
	 */
	$custom_skins = apply_filters( 'jsps_register_custom_skin', $custom_skins );

	// TODO: check array structure to pop error.
	return $custom_skins;
}

if ( ! function_exists( 'jsps_enqueue_skin_style' ) ) {
	/**
	 * Enqueues the CSS of the buttons skin chosen in the settings,
	 * unless the settings say the theme brings its own buttons CSS.
	 *
	 * @return void
	 *
	 * @since  2.6.0 Extracted from jsps_enqueue_front_assets(), also used in the block editor.
	 */
	function jsps_enqueue_skin_style() {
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
		if ( ! apply_filters( 'juiz_sps_use_default_css', true ) ) {
			return;
		}

		$options = jsps_get_option();

		// Also deactivate buttons' CSS if option juiz_sps_css_files equal buttons or both.
		if ( ! is_array( $options ) || ! isset( $options['juiz_sps_style'] ) || ( isset( $options['juiz_sps_css_files'] ) && in_array( $options['juiz_sps_css_files'], array( 'both', 'buttons' ), true ) ) ) {
			return;
		}

		$prefix       = ( defined( 'WP_DEBUG' ) && WP_DEBUG === true ) ? '' : '.min';
		$core_skins   = jsps_get_core_skins();
		$current_slug = $options['juiz_sps_style'];

		// The theme folder is only scanned for custom skins (not on every page view).
		$all_skins = isset( $core_skins[ $current_slug ] ) ? $core_skins : $core_skins + jsps_get_custom_skins();
		$css_file  = isset( $all_skins[ $current_slug ]['css_url'] ) ? $all_skins[ $current_slug ]['css_url'] : JUIZ_SPS_SKINS_FOLDER . $current_slug . '/style' . $prefix . '.css';

		wp_enqueue_style( 'juiz_sps_styles', $css_file, false, JUIZ_SPS_VERSION, 'all' );
	}
}
