<?php

namespace AGU\GigManager\Feed;

defined( 'ABSPATH' ) || exit;

/**
 * Registers the GigManager RSS and iCal feeds.
 *
 * Feeds are reachable at:
 *   - /feed/gigmanager-rss/   (or ?feed=gigmanager-rss)
 *   - /feed/gigmanager-ical/  (or ?feed=gigmanager-ical)
 *
 * Both accept the same request parameters as the shortcode: scope, sort,
 * limit, and artist.
 *
 * @since 1.1.0
 */
class Feeds {

	/**
	 * Feed name for the RSS feed.
	 *
	 * @since 1.1.0
	 *
	 * @var string
	 */
	const RSS_FEED = 'gigmanager-rss';

	/**
	 * Feed name for the iCal feed.
	 *
	 * @since 1.1.0
	 *
	 * @var string
	 */
	const ICAL_FEED = 'gigmanager-ical';

	/**
	 * Option flag that asks CPT_Registry to flush the rewrite rules.
	 *
	 * @since 1.1.1
	 *
	 * @var string
	 */
	const FLUSH_OPTION = 'gigmanager_flush_rewrites';

	/**
	 * Transient that limits how often a missing-rules flush is re-requested.
	 *
	 * @since 1.1.1
	 *
	 * @var string
	 */
	const RETRY_TRANSIENT = 'gigmanager_feed_flush_retry';

	/**
	 * Hook into WordPress.
	 *
	 * @since 1.1.0
	 *
	 * @return void
	 */
	public function hook(): void {
		add_action( 'init', [ $this, 'register_feeds' ] );
	}

	/**
	 * Register the feed endpoints and schedule a rewrite flush when needed.
	 *
	 * @since 1.1.0
	 *
	 * @return void
	 */
	public function register_feeds(): void {
		add_feed( self::RSS_FEED, [ $this, 'render_rss' ] );
		add_feed( self::ICAL_FEED, [ $this, 'render_ical' ] );

		$this->maybe_schedule_flush();
	}

	/**
	 * Render the RSS feed.
	 *
	 * @since 1.1.0
	 *
	 * @return void
	 */
	public function render_rss(): void {
		( new Rss_Feed() )->render();
	}

	/**
	 * Render the iCal feed.
	 *
	 * @since 1.1.0
	 *
	 * @return void
	 */
	public function render_ical(): void {
		( new Ical_Feed() )->render();
	}

	/**
	 * Build the public URL for one of the GigManager feeds.
	 *
	 * Uses get_feed_link() so both pretty (/feed/gigmanager-rss/) and plain
	 * (?feed=gigmanager-rss) permalink structures are handled.
	 *
	 * @since 1.1.0
	 *
	 * @param string               $feed The feed name — self::RSS_FEED or self::ICAL_FEED.
	 * @param array<string, mixed> $args Optional. Query arguments (scope, sort, limit, artist).
	 *
	 * @return string
	 */
	public static function get_feed_url( string $feed, array $args = [] ): string {
		$url = get_feed_link( $feed );

		$args = array_filter(
			$args,
			static function ( $value ) {
				return '' !== $value && null !== $value;
			}
		);

		return empty( $args ) ? $url : add_query_arg( $args, $url );
	}

	/**
	 * Build the URL of the single-show .ics download.
	 *
	 * @since 1.1.1
	 *
	 * @param int $show_id The show post ID.
	 *
	 * @return string
	 */
	public static function get_show_ical_url( int $show_id ): string {
		return self::get_feed_url( self::ICAL_FEED, [ 'show' => $show_id ] );
	}

	/**
	 * Flag a rewrite-rule flush when the feed rewrite rules are missing.
	 *
	 * The feed rules are added on `init`, but WordPress only stores them when
	 * the rewrite rules are flushed. Instead of trusting a one-time flush that
	 * may have been missed (a lost flag, an object cache, no admin page load),
	 * this checks the stored rules for the real condition and re-flags the
	 * flush until the rules are present. The flush itself is done by
	 * CPT_Registry::maybe_flush_rewrite_rules() on `admin_init`.
	 *
	 * @since 1.1.0
	 * @since 1.1.1 Checks the stored rewrite rules instead of the plugin version.
	 *
	 * @return void
	 */
	protected function maybe_schedule_flush(): void {
		// Plain permalinks use ?feed=... and need no rewrite rules.
		if ( '' === (string) get_option( 'permalink_structure' ) ) {
			return;
		}

		// A flush is already pending.
		if ( get_option( self::FLUSH_OPTION ) ) {
			return;
		}

		$rules = get_option( 'rewrite_rules' );

		// Empty means WordPress will generate the rules (including ours) on demand.
		if ( ! is_array( $rules ) || $this->has_feed_rules( $rules ) ) {
			return;
		}

		// Something else may strip the feed rules after every flush (a plugin
		// that disables feeds, say). Retry at most once an hour so that cannot
		// turn into a flush on every admin request.
		if ( get_transient( self::RETRY_TRANSIENT ) ) {
			return;
		}

		set_transient( self::RETRY_TRANSIENT, 1, HOUR_IN_SECONDS );
		update_option( self::FLUSH_OPTION, true );
	}

	/**
	 * Whether the stored rewrite rules include the GigManager feeds.
	 *
	 * @since 1.1.1
	 *
	 * @param array<string, string> $rules The stored rewrite rules.
	 *
	 * @return bool
	 */
	protected function has_feed_rules( array $rules ): bool {
		foreach ( array_keys( $rules ) as $regex ) {
			if ( str_contains( (string) $regex, self::ICAL_FEED ) ) {
				return true;
			}
		}

		return false;
	}
}
