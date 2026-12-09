<?php
/**
 * GigManager — Add to calendar link partial.
 *
 * Shared by the list, table, and classic templates so the per-show calendar
 * link only needs to be customized in one place.
 *
 * This template can be overridden by copying it to
 * {your-theme}/gigmanager/calendar-link.php
 *
 * @version 1.1.1
 *
 * @since   1.1.1
 *
 * @var array $show           The show data.
 * @var bool  $calendar_links Whether the "Display Add to Calendar Links" setting is enabled.
 */

use AGU\GigManager\Feed\Feeds;

defined( 'ABSPATH' ) || exit;

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template loaded via Loader::load() with extract(), variables are local scope.

if ( empty( $calendar_links ) || empty( $show['id'] ) ) {
	return;
}
?>
<a class="gigmanager-btn gigmanager-btn--calendar"
   href="<?php echo esc_url( Feeds::get_show_ical_url( (int) $show['id'] ) ); ?>" rel="nofollow">
	<?php esc_html_e( 'Add to calendar', 'gigmanager' ); ?>
</a>
