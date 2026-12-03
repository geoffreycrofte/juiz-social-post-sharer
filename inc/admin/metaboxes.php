<?php if ( ! defined( 'ABSPATH' ) ) {
	die( 'Cheatin&#8217; uh?' );
}

/**
 * Section for Metabox
 */
if ( ! function_exists( 'juiz_sps_metaboxes' ) ) {
	/**
	 * Add Metaboxes to allow user to choose to display buttons on certain post.
	 * 
	 * @return void
	 * @author Geoffrey Crofte
	 * @since  1.3.0
	 */
	function juiz_sps_metaboxes(){
		$options = jsps_get_option();
		$pts	 = get_post_types( array( 'public'=> true, 'show_ui' => true, '_builtin' => true ) );
		$cpts	 = get_post_types( array( 'public'=> true, 'show_ui' => true, '_builtin' => false ) );

		if ( is_array( $options['juiz_sps_display_in_types'] ) ) {
			foreach ( $pts as $pt ) {
				if ( in_array( $pt, $options['juiz_sps_display_in_types'] ) ) {
					add_meta_box( 'jsps_hide_buttons', __( 'Sharing buttons', 'juiz-social-post-sharer' ), 'jsps_hide_buttons_f', $pt, 'side', 'default' );
				}
			}
			foreach ( $cpts as $cpt ) {
				if ( in_array( $cpt, $options['juiz_sps_display_in_types'] ) ) {
					add_meta_box( 'jsps_hide_buttons', __( 'Sharing buttons', 'juiz-social-post-sharer' ), 'jsps_hide_buttons_f', $cpt, 'side', 'default' );
				}
			}
		}
	}
	add_action( 'add_meta_boxes', 'juiz_sps_metaboxes' );
}
// build the metabox
if ( ! function_exists( 'jsps_hide_buttons_f' ) ) {
	function jsps_hide_buttons_f( $post ){
		$checked = ( get_post_meta( $post->ID, '_jsps_metabox_hide_buttons', true) == 'on') ? ' checked="checked"' : '';
		wp_nonce_field( 'jsps_save_metabox', 'jsps_metabox_nonce' );
		echo '<input id="jsps_metabox_hide_buttons" type="checkbox"' . $checked . ' name="jsps_metabox_hide_buttons" /> <label for="jsps_metabox_hide_buttons">' . esc_html__( 'Hide sharing buttons for this post.', 'juiz-social-post-sharer' ) . '</label>';

		jsps_counters_metabox_fields( $post );
	}
}

if ( ! function_exists( 'jsps_can_edit_counters' ) ) {
	/**
	 * Whether the current user can edit the share counters of a post.
	 *
	 * @param  (int) $post_id The post ID.
	 * @return (boolean)
	 *
	 * @since  2.6.0
	 */
	function jsps_can_edit_counters( $post_id ) {
		/**
		 * Capability needed to edit the share counters of a post, in the "Sharing buttons" box of the editor.
		 * The user must be able to edit the post too. Return '' to disable the counters edition.
		 *
		 * @hook jsps_edit_counters_capability
		 *
		 * @since  2.6.0 First version
		 * @param  {string} $capability=edit_others_posts The capability.
		 * @return {string} The capability, or '' to disable the counters edition.
		 */
		$capability = (string) apply_filters( 'jsps_edit_counters_capability', 'edit_others_posts' );

		return '' !== $capability && current_user_can( $capability ) && current_user_can( 'edit_post', $post_id );
	}
}

if ( ! function_exists( 'jsps_counters_metabox_fields' ) ) {
	/**
	 * Share counters fields of the "Sharing buttons" box: the networks active in the settings,
	 * and the ones already counted for this post.
	 *
	 * @param  (WP_Post) $post The edited post.
	 * @return void
	 *
	 * @since  2.6.0
	 */
	function jsps_counters_metabox_fields( $post ) {
		if ( ! jsps_can_edit_counters( $post->ID ) ) {
			return;
		}

		$options  = jsps_get_option();
		$counters = jsps_get_post_counters( $post->ID );
		$networks = jsps_get_displayable_networks(
			isset( $options['juiz_sps_networks'] ) ? $options['juiz_sps_networks'] : array(),
			isset( $options['juiz_sps_order'] ) ? $options['juiz_sps_order'] : array()
		);

		$fields = '';
		foreach ( $networks as $slug => $network ) {
			$count = isset( $counters[ $slug ] ) ? (int) $counters[ $slug ] : 0;

			if ( 0 === $count && empty( $network['visible'] ) ) {
				continue;
			}

			$id      = 'jsps_counter_' . sanitize_key( $slug );
			$fields .= '<p class="jsps-counter-field"><label for="' . esc_attr( $id ) . '">' . esc_html( isset( $network['name'] ) ? $network['name'] : $slug ) . '</label> '
				. '<input type="number" min="0" step="1" inputmode="numeric" class="small-text" id="' . esc_attr( $id ) . '" name="jsps_counters[' . esc_attr( $slug ) . ']" value="' . esc_attr( $count ) . '">'
				. '<input type="hidden" name="jsps_counters_orig[' . esc_attr( $slug ) . ']" value="' . esc_attr( $count ) . '"></p>';
		}

		if ( '' === $fields ) {
			return;
		}

		echo '<details class="jsps-counters-edit"><summary>' . esc_html(
			sprintf(
				/* translators: %s: number of shares. */
				_n( 'Share counters (%s share)', 'Share counters (%s shares)', jsps_sum_counters( $counters ), 'juiz-social-post-sharer' ),
				number_format_i18n( jsps_sum_counters( $counters ) )
			)
		) . '</summary>';
		echo '<p class="description">' . esc_html__( 'Correct the number of shares counted for each network. Only the numbers you change are saved.', 'juiz-social-post-sharer' ) . '</p>';
		echo $fields; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
		echo '</details>';
	}
}

if ( ! function_exists( 'jsps_counters_metabox_styles' ) ) {
	/**
	 * A few styles for the share counters fields (post edition screens only).
	 *
	 * @param  (string) $hook_suffix The current admin page.
	 * @return void
	 *
	 * @since  2.6.0
	 */
	function jsps_counters_metabox_styles( $hook_suffix ) {
		if ( ! in_array( $hook_suffix, array( 'post.php', 'post-new.php' ), true ) ) {
			return;
		}

		wp_add_inline_style(
			'wp-admin',
			'#jsps_hide_buttons .jsps-counters-edit summary{cursor:pointer;margin:1em 0 .5em;font-weight:600}'
			. '#jsps_hide_buttons .jsps-counter-field{display:flex;align-items:center;justify-content:space-between;gap:.5em;margin:.5em 0}'
			. '#jsps_hide_buttons .jsps-counter-field input{width:6em;margin:0}'
		);
	}
	add_action( 'admin_enqueue_scripts', 'jsps_counters_metabox_styles' );
}

if ( ! function_exists( 'jsps_save_counters_metabox' ) ) {
	/**
	 * Saves the share counters edited in the "Sharing buttons" box.
	 * Only the changed numbers are written: shares counted meanwhile on other networks are kept.
	 *
	 * @param  (int) $post_id The post ID. The nonce, autosave and revision checks are done by the caller.
	 * @return void
	 *
	 * @since  2.6.0
	 */
	function jsps_save_counters_metabox( $post_id ) {
		if ( ! isset( $_POST['jsps_counters'] ) || ! is_array( $_POST['jsps_counters'] ) || ! jsps_can_edit_counters( $post_id ) ) {
			return;
		}

		$submitted  = wp_unslash( $_POST['jsps_counters'] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- each value is cast below.
		$original   = isset( $_POST['jsps_counters_orig'] ) && is_array( $_POST['jsps_counters_orig'] ) ? wp_unslash( $_POST['jsps_counters_orig'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$registered = jsps_get_all_registered_networks();
		$counters   = get_post_meta( $post_id, JSPS_COUNTERS_META, true );
		$counters   = is_array( $counters ) ? $counters : array();
		$changed    = false;

		foreach ( $submitted as $slug => $value ) {
			$slug = sanitize_key( (string) $slug );

			if ( ! isset( $registered[ $slug ] ) || is_array( $value ) || ! is_numeric( $value ) ) {
				continue;
			}

			$value = max( 0, (int) $value );

			if ( isset( $original[ $slug ] ) && ! is_array( $original[ $slug ] ) && (int) $original[ $slug ] === $value ) {
				continue;
			}

			$counters[ $slug ] = $value;
			$changed           = true;
		}

		if ( $changed ) {
			jsps_save_post_counters( $post_id, $counters );
			delete_transient( 'jsps-most-shared-posts' );
		}
	}
}
// save datas
if ( ! function_exists( 'jsps_save_metabox' ) ) {
	add_action( 'save_post', 'jsps_save_metabox' );
	/**
	 * Save the "hide buttons" choice.
	 * Only when the metabox itself was submitted: Quick Edit, Bulk Edit, REST,
	 * cron publishing or wp_update_post() no longer reset it to "off".
	 *
	 * @since 2.3.8 Nonce, capability, autosave and revision checks.
	 */
	function jsps_save_metabox( $post_ID ) {
		if ( ! isset( $_POST['jsps_metabox_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['jsps_metabox_nonce'] ) ), 'jsps_save_metabox' ) ) {
			return;
		}

		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_ID ) || wp_is_post_autosave( $post_ID ) ) {
			return;
		}

		if ( ! current_user_can( 'edit_post', $post_ID ) ) {
			return;
		}

		$data = isset( $_POST['jsps_metabox_hide_buttons'] ) ? 'on' : 'off';
		update_post_meta( $post_ID, '_jsps_metabox_hide_buttons', $data );

		// Since 2.6.0.
		jsps_save_counters_metabox( $post_ID );
	}
}
