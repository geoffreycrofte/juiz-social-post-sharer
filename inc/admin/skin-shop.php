<?php
if ( ! defined( 'ABSPATH' ) ) {
	die( 'Cheatin&#8217; uh?' );
}

/**
 * The Extras shop of the settings (since 3.0.0): catalog of sharebuttons.social, read by the server
 * (the visitors' and admins' browsers never call the store), cached for 12 hours.
 *
 * Purchases happen on Stripe. The Nobs Extras add-on installs what was bought, and tells
 * this shop which items are owned (`jsps_extras_owned_items` filter).
 */

/**
 * The store catalog.
 *
 * @return array|false The items, or false when the store can't be reached.
 *
 * @since  3.0.0
 */
function jsps_get_extras_catalog() {
	$transient = JUIZ_SPS_SLUG . '-extras-catalog';
	$catalog   = get_transient( $transient );

	if ( is_array( $catalog ) ) {
		return $catalog;
	}

	/**
	 * The store API URL (for tests against a local store).
	 *
	 * @hook jsps_extras_api_url
	 *
	 * @since  3.0.0 First version
	 * @param  {string} $url=https://sharebuttons.social/wp-json/nobs/v2 The store API base URL.
	 * @return {string} The store API base URL.
	 */
	$api      = untrailingslashit( (string) apply_filters( 'jsps_extras_api_url', 'https://sharebuttons.social/wp-json/nobs/v2' ) );
	$response = wp_safe_remote_get( $api . '/catalog', array( 'timeout' => 5, 'limit_response_size' => 512000 ) );
	$data     = is_wp_error( $response ) || 200 !== (int) wp_remote_retrieve_response_code( $response ) ? null : json_decode( wp_remote_retrieve_body( $response ), true );

	if ( ! is_array( $data ) || ! isset( $data['items'] ) || ! is_array( $data['items'] ) ) {
		set_transient( $transient, array(), HOUR_IN_SECONDS ); // Failure cached: no call on every visit.
		return false;
	}

	set_transient( $transient, $data['items'], 12 * HOUR_IN_SECONDS );

	return $data['items'];
}

/**
 * The shop HTML. Everything coming from the store is escaped.
 *
 * @param  array $items The catalog.
 * @return string
 *
 * @since  3.0.0 Replaces juiz_sps_get_skin_shop_markup() (2.3.8).
 */
function jsps_get_extras_shop_markup( $items ) {
	/**
	 * Slugs of the extras owned on this site. Filled by the Nobs Extras add-on.
	 *
	 * @hook jsps_extras_owned_items
	 *
	 * @since  3.0.0 First version
	 * @param  {array} $slugs=array() The owned items.
	 * @return {array} The owned items.
	 */
	$owned     = (array) apply_filters( 'jsps_extras_owned_items', array() );
	$extras_on = has_filter( 'jsps_extras_owned_items' );

	/**
	 * The email of the purchases already made, masked (`ab*****c@gmail.com`). Filled by the Nobs Extras add-on.
	 * When known, the buy buttons first remind to pay with it: the new purchase then joins the same key.
	 *
	 * @hook jsps_extras_purchase_email
	 *
	 * @since  3.0.0 First version
	 * @param  {string} $email="" The masked email, or an empty string.
	 * @return {string} The masked email, or an empty string.
	 */
	$email_hint = (string) apply_filters( 'jsps_extras_purchase_email', '' );
	$new_tab   = '<span class="screen-reader-text"> ' . esc_html__( '(opens a new tab)', 'juiz-social-post-sharer' ) . '</span>';
	$addon_url = '';
	$cards     = '';

	// Modules first, then skins (store order kept within each group).
	$modules = array();
	$others  = array();
	foreach ( $items as $item ) {
		if ( is_array( $item ) && isset( $item['type'] ) && 'module' === $item['type'] ) {
			$modules[] = $item;
		} else {
			$others[] = $item;
		}
	}

	foreach ( array_merge( $modules, $others ) as $item ) {
		if ( ! is_array( $item ) || empty( $item['slug'] ) || ! is_string( $item['slug'] ) ) {
			continue;
		}

		$get = function ( $key ) use ( $item ) {
			return isset( $item[ $key ] ) && is_scalar( $item[ $key ] ) ? (string) $item[ $key ] : '';
		};

		if ( 'manager' === $get( 'type' ) ) {
			$addon_url = $get( 'details_url' );
			continue;
		}

		$is_owned = in_array( $item['slug'], $owned, true );
		$buy_url  = esc_url( $get( 'purchase_url' ), array( 'https' ) ); // Stripe links only.
		$price    = jsps_format_extra_price( $get( 'price' ) );
		$is_module = 'module' === $get( 'type' );
		$type      = $is_module ? __( 'Module', 'juiz-social-post-sharer' ) : __( 'Skin', 'juiz-social-post-sharer' );

		if ( $is_owned ) {
			$action = '<p class="jsps-extra-owned"><span class="dashicons dashicons-yes-alt" aria-hidden="true"></span> ' . esc_html__( 'You own it', 'juiz-social-post-sharer' ) . '</p>';
		} elseif ( '' !== $buy_url ) {
			// The module card shows its price badge right beside the button: no price in its label.
			$label = $is_module
				/* translators: %s: item name */
				? sprintf( __( 'Buy %s', 'juiz-social-post-sharer' ), $get( 'name' ) )
				/* translators: 1: item name, 2: price */
				: sprintf( __( 'Buy %1$s · %2$s', 'juiz-social-post-sharer' ), $get( 'name' ), $price );

			$action = '<a class="button button-primary jsps-extra-buy" href="' . $buy_url . '" target="_blank" rel="noopener"' . ( '' !== $email_hint ? ' aria-haspopup="dialog"' : '' ) . '>' . esc_html( $label ) . $new_tab . '</a>'
				// Reassurance right where the decision is made.
				. '<p class="jsps-extra-terms">' . ( $is_module ? '' : '<span class="dashicons dashicons-yes" aria-hidden="true"></span>' )
				// No line break before the "·".
				. str_replace( ' ·', '&nbsp;·', esc_html__( 'One-time purchase · updates for life', 'juiz-social-post-sharer' ) ) . '</p>';
		} else {
			$action = '<p class="jsps-extra-soon">' . esc_html__( 'Available soon', 'juiz-social-post-sharer' ) . '</p>';
		}

		$banner = jsps_get_extra_zoom_markup( $get( 'name' ), $get( 'preview' ) );

		$cards .= '<li class="jsps-extra is-' . ( $is_module ? 'module' : 'skin' ) . '">'
			. $banner
			. '<div class="jsps-extra-content">'
			. '<div class="jsps-extra-head">'
			. '<h3 class="jsps-extra-name">' . esc_html( $get( 'name' ) ) . '</h3>'
			. ( '' !== $price && ! $is_owned ? '<p class="jsps-extra-price"><span class="screen-reader-text">' . esc_html__( 'Price:', 'juiz-social-post-sharer' ) . ' </span>' . esc_html( $price ) . '</p>' : '' )
			. '</div>'
			. '<p class="jsps-extra-meta"><span class="jsps-extra-type">' . esc_html( $type ) . '</span>'
			. '</p>'
			. '<p class="jsps-extra-excerpt">' . esc_html( $get( 'excerpt' ) ) . '</p>'
			. '</div>'
			. '<div class="jsps-extra-actions">' . $action . '</div>'
			. '</li>';
	}

	if ( '' === $cards ) {
		return '';
	}

	// How it works, until Nobs Extras is installed.
	$how = '';
	if ( ! $extras_on ) {
		$how = '<ol class="jsps-extras-how">'
			. '<li>' . esc_html__( 'Buy an extra: you receive your key by email.', 'juiz-social-post-sharer' ) . '</li>'
			. '<li>' . ( '' !== $addon_url
				/* translators: %s: link to the Nobs Extras add-on */
				? sprintf( esc_html__( 'Install the free %s add-on.', 'juiz-social-post-sharer' ), '<a href="' . esc_url( $addon_url ) . '" target="_blank" rel="noopener">Nobs Extras' . $new_tab . '</a>' )
				: esc_html__( 'Install the free Nobs Extras add-on.', 'juiz-social-post-sharer' ) ) . '</li>'
			. '<li>' . esc_html__( 'Paste your key in this tab: your extras are installed and updated.', 'juiz-social-post-sharer' ) . '</li>'
			. '</ol>';
	}

	return $how
		. '<p class="jsps-extras-vat">' . esc_html__( 'All prices include VAT.', 'juiz-social-post-sharer' ) . '</p>'
		. '<ul class="jsps-extras-list">' . $cards . '</ul>'
		. ( '' !== $email_hint ? jsps_get_buy_reminder_markup( $email_hint ) : '' );
}

/**
 * The reminder shown before a new purchase (see admin.js): pay with the email of the first one,
 * to keep a single key. Without JavaScript, the buy buttons simply open Stripe.
 *
 * @param  string $email_hint The masked purchase email.
 * @return string Escaped HTML.
 *
 * @since  3.0.0
 */
function jsps_get_buy_reminder_markup( $email_hint ) {
	return '<dialog id="jsps-buy-reminder" class="jsps-lightbox jsps-buy-reminder" aria-labelledby="jsps-buy-reminder-title" aria-describedby="jsps-buy-reminder-text">'
		. '<div class="jsps-lightbox-inner">'
		. '<h3 id="jsps-buy-reminder-title" class="jsps-lightbox-title">' . esc_html__( 'One key for all your extras', 'juiz-social-post-sharer' ) . '</h3>'
		. '<p id="jsps-buy-reminder-text">'
		/* translators: %s: masked email address, like ab*****c@gmail.com */
		. sprintf( esc_html__( 'To keep a single license key for all your purchases, pay with the same email address as for your first purchase: %s.', 'juiz-social-post-sharer' ), '<strong class="jsps-buy-reminder-email">' . esc_html( $email_hint ) . '</strong>' )
		. '</p>'
		. '<p class="jsps-buy-reminder-actions">'
		// Link and label copied from the clicked buy button.
		. '<a class="button button-primary jsps-buy-reminder-go" href="#" target="_blank" rel="noopener"></a>'
		. '<button type="button" class="button jsps-buy-reminder-cancel">' . esc_html__( 'Cancel', 'juiz-social-post-sharer' ) . '</button>'
		. '</p>'
		. '</div></dialog>';
}

/**
 * A price of the store, like "4 €" or "9.50 €".
 *
 * @param  string|float $price
 * @return string An empty string without price.
 *
 * @since  3.0.0
 */
function jsps_format_extra_price( $price ) {
	if ( '' === $price || ! is_numeric( $price ) ) {
		return '';
	}

	$price = (float) $price;

	return number_format_i18n( $price, floor( $price ) == $price ? 0 : 2 ) . ' €';
}

/**
 * The banner of an extra, as a button opening it bigger in the lightbox (#jsps-lightbox, see admin.js).
 *
 * @param  string $name    Item name.
 * @param  string $preview Banner URL.
 * @return string Escaped HTML, empty without banner.
 *
 * @since  3.0.0
 */
function jsps_get_extra_zoom_markup( $name, $preview ) {
	if ( '' === $preview ) {
		return '';
	}

	/* translators: %s: item name */
	$zoom_label = sprintf( __( 'Enlarge the preview of %s', 'juiz-social-post-sharer' ), $name );
	/* translators: %s: item name */
	$zoom_alt   = sprintf( __( 'Preview of %s', 'juiz-social-post-sharer' ), $name );

	return '<button type="button" class="jsps-extra-zoom" aria-haspopup="dialog" data-full="' . esc_url( $preview ) . '" data-title="' . esc_attr( $name ) . '" data-alt="' . esc_attr( $zoom_alt ) . '">'
		. '<img class="jsps-extra-banner" src="' . esc_url( $preview ) . '" alt="" width="772" height="250" loading="lazy" decoding="async">'
		. '<span class="jsps-extra-zoom-icon dashicons dashicons-search" aria-hidden="true"></span>'
		. '<span class="screen-reader-text">' . esc_html( $zoom_label ) . '</span></button>';
}

/**
 * The lightbox showing a banner bigger: a native modal dialog (focus kept inside, Escape closes it).
 *
 * @return string
 *
 * @since  3.0.0
 */
function jsps_get_lightbox_markup() {
	return '<dialog id="jsps-lightbox" class="jsps-lightbox" aria-labelledby="jsps-lightbox-title">'
		. '<div class="jsps-lightbox-inner">'
		. '<div class="jsps-lightbox-header">'
		. '<p id="jsps-lightbox-title" class="jsps-lightbox-title"></p>'
		. '<button type="button" class="button jsps-lightbox-close">' . esc_html__( 'Close', 'juiz-social-post-sharer' ) . '</button>'
		. '</div>'
		. '<img class="jsps-lightbox-image" src="data:," alt="">'
		. '</div></dialog>';
}

/**
 * The Extras showcase of the Welcome page: the premium skins, with a link to the Extras tab.
 * Shows the text and the link alone when the store can't be reached.
 *
 * @return string Escaped HTML.
 *
 * @since  3.0.0 Replaces the "Skin shop, coming soon" newsletter form.
 */
function jsps_get_extras_promo_markup() {
	$catalog = jsps_get_extras_catalog();
	$skins   = array();
	$prices  = array();

	foreach ( is_array( $catalog ) ? $catalog : array() as $item ) {
		if ( ! is_array( $item ) || ! isset( $item['type'] ) || 'skin' !== $item['type'] ) {
			continue;
		}
		if ( isset( $item['price'] ) && is_numeric( $item['price'] ) ) {
			$prices[] = (float) $item['price'];
		}
		if ( ! empty( $item['preview'] ) && is_string( $item['preview'] ) && isset( $item['name'] ) && is_string( $item['name'] ) ) {
			$skins[] = $item;
		}
	}

	$price = $prices ? jsps_format_extra_price( min( $prices ) ) : '';
	$text  = '' !== $price
		/* translators: %s: price, like "4 €" */
		? sprintf( __( 'Premium skins at %s each, bought once and updated for life. Made with the same care as the free plugin: accessible, no tracker, no script added to your pages.', 'juiz-social-post-sharer' ), $price )
		: __( 'Premium skins, bought once and updated for life. Made with the same care as the free plugin: accessible, no tracker, no script added to your pages.', 'juiz-social-post-sharer' );

	// The tabs of the settings are built from the h2: a heading role keeps this page out of it.
	$out = '<section class="jsps-extras-promo" aria-labelledby="jsps-extras-promo-title">'
		. '<div class="jsps-extras-promo-text">'
		. '<p class="jsps-extras-promo-kicker">' . esc_html__( 'New: the Extras shop', 'juiz-social-post-sharer' ) . '</p>'
		. '<p id="jsps-extras-promo-title" class="jsps-h2" role="heading" aria-level="2">' . esc_html__( 'Give your buttons a new look', 'juiz-social-post-sharer' ) . '</p>'
		. '<p>' . esc_html( $text ) . '</p>'
		. '<p class="jsps-extras-promo-note">' . esc_html__( 'Every purchase funds the free plugin. Thank you!', 'juiz-social-post-sharer' ) . '</p>'
		. '<p><a class="button button-primary" href="' . esc_url( jsps_get_settings_url() . '#jsps-extras' ) . '">' . esc_html__( 'Discover the Extras', 'juiz-social-post-sharer' ) . '</a></p>'
		. '</div>';

	if ( $skins ) {
		$out .= '<ul class="jsps-extras-promo-list">';
		foreach ( array_slice( $skins, 0, 6 ) as $skin ) {
			$out .= '<li>' . jsps_get_extra_zoom_markup( $skin['name'], $skin['preview'] ) . '</li>';
		}
		$out .= '</ul>' . jsps_get_lightbox_markup();
	}

	return $out . '</section>';
}

/**
 * The terms of sale of the Extras, folded under the intro of the Extras tab.
 *
 * @return string Escaped HTML.
 *
 * @since  3.0.0
 */
function jsps_get_sale_terms_markup() {
	$terms = array(
		__( 'Payment', 'juiz-social-post-sharer' )        => __( 'Stripe handles the payment as reseller (merchant of record): it charges you, applies the VAT of your country and sends your receipt. The extras are made by Crofte Studio S.à r.l.-S (Geoffrey Crofte), Luxembourg.', 'juiz-social-post-sharer' ),
		__( 'Price', 'juiz-social-post-sharer' )          => __( 'A one-time payment, VAT included, shown before you pay. No subscription, nothing to renew.', 'juiz-social-post-sharer' ),
		__( 'What you get', 'juiz-social-post-sharer' )   => __( 'The extra you bought and its updates, for as long as it is available. A license key sent by email, for 2 websites: local and development sites don’t count.', 'juiz-social-post-sharer' ),
		__( 'Delivery', 'juiz-social-post-sharer' )       => __( 'Right after the payment, through the free Nobs Extras add-on. When you buy, you agree to this immediate delivery of digital content, which ends the 14-day withdrawal period.', 'juiz-social-post-sharer' ),
		__( 'Refund', 'juiz-social-post-sharer' )         => __( 'Digital content delivered right away: purchases are not refunded. An extra doesn’t work on your website? Reply to your purchase email, we’ll find a fair solution together.', 'juiz-social-post-sharer' ),
		__( 'Personal data', 'juiz-social-post-sharer' )  => __( 'Only your email address is kept, to send your key again when you ask. Your key and your website address are only sent to sharebuttons.social, to check your purchases and count your websites.', 'juiz-social-post-sharer' ),
	);

	$list = '';
	foreach ( $terms as $term => $description ) {
		$list .= '<dt>' . esc_html( $term ) . '</dt><dd>' . esc_html( $description ) . '</dd>';
	}

	$full = '<p class="jsps-sale-terms-full"><a href="https://sharebuttons.social/terms/" target="_blank" rel="noopener">' . esc_html__( 'Read the full terms of sale', 'juiz-social-post-sharer' )
		. '<span class="screen-reader-text"> ' . esc_html__( '(opens a new tab)', 'juiz-social-post-sharer' ) . '</span></a></p>';

	return '<details class="jsps-sale-terms"><summary>' . esc_html__( 'Terms of sale', 'juiz-social-post-sharer' ) . '</summary><dl>' . $list . '</dl>' . $full . '</details>';
}

/**
 * AJAX: the shop, loaded when its tab is opened (no call to the store on other visits).
 *
 * @return void
 *
 * @since  2.0.0
 * @since  2.3.8 Admins only, remote data escaped, failures cached.
 * @since  3.0.0 Store API v2, purchase links, owned items.
 */
add_action( 'wp_ajax_juiz_sps_skin_loading', 'juiz_sps_AJAX_skin_loading' );

function juiz_sps_AJAX_skin_loading() {
	juiz_sps_check_admin_ajax( 'juiz_sps_skin_loading' );

	$catalog = jsps_get_extras_catalog();
	$markup  = is_array( $catalog ) ? jsps_get_extras_shop_markup( $catalog ) : '';

	if ( '' === $markup ) {
		wp_send_json_error( array( 'message' => esc_html__( 'The shop could not be loaded. It’s temporary, please come back later.', 'juiz-social-post-sharer' ) ) );
	}

	wp_send_json_success( array( 'html' => $markup ) );
}
