<?php if ( ! defined( 'ABSPATH' ) ) {
	die( 'Cheatin&#8217; uh?' );
}

/**
 * Share counters storage (since 2.6.0).
 *
 * Each post stores its counters per network in the `_jsps_counters` post meta (serialized array),
 * and their sum in the `_jsps_total_shares` post meta (number), so posts can be sorted by shares in SQL.
 */

define( 'JSPS_COUNTERS_META', '_jsps_counters' );
define( 'JSPS_TOTAL_SHARES_META', '_jsps_total_shares' );

if ( ! function_exists( 'jsps_sum_counters' ) ) {
	/**
	 * Sum of the share counters of a post.
	 *
	 * @param  (mixed) $counters Array of `network => count`, anything else counts for 0.
	 * @return (int)
	 *
	 * @since  2.6.0
	 */
	function jsps_sum_counters( $counters ) {
		$sum = 0;

		foreach ( is_array( $counters ) ? $counters : array() as $count ) {
			$sum += max( 0, (int) $count );
		}

		return $sum;
	}
}

if ( ! function_exists( 'jsps_save_post_counters' ) ) {
	/**
	 * Saves the share counters of a post, and their total.
	 * Counts are positive integers, empty counts are removed. The callers check the network slugs
	 * (counters of networks removed from the plugin are kept, like before 2.6.0).
	 *
	 * @param  (int)   $post_id  The post ID.
	 * @param  (array) $counters Array of `network => count`.
	 * @return (array) The saved counters.
	 *
	 * @since  2.6.0
	 */
	function jsps_save_post_counters( $post_id, $counters ) {
		$clean = array();

		foreach ( is_array( $counters ) ? $counters : array() as $network => $count ) {
			$count   = max( 0, (int) $count );
			$network = sanitize_key( (string) $network );

			if ( $count > 0 && '' !== $network ) {
				$clean[ $network ] = $count;
			}
		}

		if ( empty( $clean ) ) {
			delete_post_meta( $post_id, JSPS_COUNTERS_META );
			delete_post_meta( $post_id, JSPS_TOTAL_SHARES_META );
		} else {
			update_post_meta( $post_id, JSPS_COUNTERS_META, $clean );
			update_post_meta( $post_id, JSPS_TOTAL_SHARES_META, jsps_sum_counters( $clean ) );
		}

		return $clean;
	}
}

if ( ! function_exists( 'jsps_maybe_backfill_share_totals' ) ) {
	/**
	 * Computes the `_jsps_total_shares` post meta of the posts counted before 2.6.0. Runs once.
	 *
	 * One query reads the counters, then totals are written by batches of multi-rows inserts.
	 *
	 * @return void
	 *
	 * @since  2.6.0
	 */
	function jsps_maybe_backfill_share_totals() {
		if ( get_option( 'jsps_share_totals_ready' ) ) {
			return;
		}

		global $wpdb;

		$rows = $wpdb->get_results( $wpdb->prepare( "SELECT post_id, meta_value FROM {$wpdb->postmeta} WHERE meta_key = %s", JSPS_COUNTERS_META ) );
		$wpdb->query( $wpdb->prepare( "DELETE FROM {$wpdb->postmeta} WHERE meta_key = %s", JSPS_TOTAL_SHARES_META ) );

		$values = array();
		$ids    = array();

		foreach ( (array) $rows as $row ) {
			$counters = is_serialized( $row->meta_value ) ? @unserialize( $row->meta_value, array( 'allowed_classes' => false ) ) : false; // phpcs:ignore

			$ids[]    = (int) $row->post_id;
			$values[] = $wpdb->prepare( '(%d, %s, %s)', $row->post_id, JSPS_TOTAL_SHARES_META, (string) jsps_sum_counters( $counters ) );
		}

		foreach ( array_chunk( $values, 500 ) as $chunk ) {
			// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared -- each value is prepared above.
			$wpdb->query( "INSERT INTO {$wpdb->postmeta} (post_id, meta_key, meta_value) VALUES " . implode( ', ', $chunk ) );
		}

		// Direct SQL: the cached post meta of these posts is outdated.
		if ( function_exists( 'wp_cache_supports' ) && wp_cache_supports( 'flush_group' ) ) {
			wp_cache_flush_group( 'post_meta' );
		} else {
			foreach ( $ids as $id ) {
				wp_cache_delete( $id, 'post_meta' );
			}
		}

		update_option( 'jsps_share_totals_ready', 1, true );
	}
	add_action( 'admin_init', 'jsps_maybe_backfill_share_totals' );
}

if ( ! function_exists( 'jsps_query_orderby_shares' ) ) {
	/**
	 * Allows to sort posts by number of shares: `orderby` set to `jsps_shares` in a WP_Query,
	 * or `?orderby=jsps_shares` in the URL of an archive. Posts never shared come last, by date.
	 *
	 * @param  (WP_Query) $query The query.
	 * @return void
	 *
	 * @since  2.6.0
	 */
	function jsps_query_orderby_shares( $query ) {
		if ( 'jsps_shares' !== $query->get( 'orderby' ) ) {
			return;
		}

		$order      = 'ASC' === strtoupper( (string) $query->get( 'order' ) ) ? 'ASC' : 'DESC';
		$meta_query = $query->get( 'meta_query' );
		$meta_query = is_array( $meta_query ) ? $meta_query : array();

		$meta_query['jsps_shares_group'] = array(
			'relation'    => 'OR',
			'jsps_shares' => array(
				'key'     => JSPS_TOTAL_SHARES_META,
				'compare' => 'EXISTS',
				'type'    => 'NUMERIC',
			),
			array(
				'key'     => JSPS_TOTAL_SHARES_META,
				'compare' => 'NOT EXISTS',
			),
		);

		$query->set( 'meta_query', $meta_query );
		$query->set( 'orderby', array( 'jsps_shares' => $order, 'date' => 'DESC' ) );
	}
	add_action( 'pre_get_posts', 'jsps_query_orderby_shares' );
}
