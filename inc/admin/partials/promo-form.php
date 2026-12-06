<?php if ( ! defined( 'ABSPATH' ) ) {
	die( 'Cheatin&#8217; uh?' );
}

/**
 * The Extras teaser, under the skins of the settings.
 *
 * @since 2.0.0
 * @since 3.0.0 A link to the Extras tab instead of the "coming soon" newsletter form.
 */
function jsps_promo_form() {
	/**
	 * Decides if it displays promotion sections within the admin, or not.
	 * 
	 * @hook jsps_admin_show_promotion
	 * 
	 * @since  2.0.0 First version
	 * 
	 * @param  {boolean} $show_promo=true   `true` or `false` weither you want to display promo or not
	 * @return {boolean}                    Returns the value of `$show_promo`
	 *
	 */
	if ( apply_filters( 'jsps_admin_show_promotion', true ) ) {

?>
<div class="jsps-shop-promotion jsps-extras-teaser">
	<p class="jsps-shop-promo-text">
		<span class="jsps-promo-big-text"><?php esc_html_e( 'More skins', 'juiz-social-post-sharer' ); ?></span>
		<span class="jsps-promo-text"><?php esc_html_e( 'Premium button skins, bought once, updated for life.', 'juiz-social-post-sharer' ); ?></span>
	</p>
	<p class="jsps-shop-promo-link">
		<a class="button" href="<?php echo esc_url( jsps_get_settings_url() . '#jsps-extras' ); ?>"><?php esc_html_e( 'See the Extras tab', 'juiz-social-post-sharer' ); ?></a>
	</p>
</div>
<?php
	}
}
