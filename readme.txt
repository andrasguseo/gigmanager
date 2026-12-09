=== GigManager ===
Contributors: aguseo
Donate link: https://paypal.me/guseo
Tags: gig management, concert listings, tour dates, music events, event calendar
Requires at least: 6.7
Tested up to: 7.2
Requires PHP: 8.0
Stable tag: 1.1.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Manage and display live shows, tour dates, artists, and venues. A gig management plugin for musicians, bands, and performers.

== Description ==

**GigManager** is a WordPress plugin for managing and displaying live shows. Whether you are a musician, a band, a DJ, a comedian, a speaker... or any kind of performer, GigManager helps you manage and display your live shows using simple shortcodes.

The plugin uses native WordPress custom post types for Shows, Artists, Venues, and Tours, giving you a familiar editing experience with full support for revisions, trash, and bulk actions.

= Features =

* **Show management** — Create shows with date, time, artist, venue, tour, ticket URL, external link, notes, and status (sold out or canceled).
* **Artists, Venues, and Tours** — Manage reusable artist, venue, and tour records linked to your shows.
* **Shortcode** — Display upcoming, past, or all shows anywhere on your site with the `[gigmanager_shows]` shortcode.
* **Three display templates** — Choose from list (card-style), table, or classic (two-row) layouts.
* **Sidebar widget** — Show a compact list of upcoming shows in any widget area.
* **Add to calendar links** — Each show in your listings gets an "Add to calendar" link that downloads a single .ics file, so a fan can save one date without subscribing to the whole feed.
* **RSS and iCal feeds** — Publish your shows as an RSS feed or a subscribable calendar (.ics) that fans can add to Google Calendar, Apple Calendar, or Outlook.
* **Customize to your liking** — You can override any of the templates. Paste them into your theme's `gigmanager/` directory to customize the output.
* **Customizable labels** — Rename "Show", "Artist", "Tour", and more from the settings page with ease.
* **CSV import and export** — Bulk import artists, venues, tours, and shows via CSV. Export your data at any time.
* **Sticky defaults** — Optionally pre-fill artist, venue, and tour fields based on your last entry.
* **Onboarding** — A dashboard widget guides you through initial setup.

= Shortcode Usage =

`[gigmanager_shows]`

Parameters:

* `scope` — `upcoming` (default), `past`, `today`, or `all`
* `artist` — Filter by artist slug or ID
* `limit` — Maximum number of shows to display
* `sort` — `ASC` (default for upcoming) or `DESC`
* `template` — `list` (default), `table`, or `classic`

Examples:

Show the last 10 events with the table template:
`[gigmanager_shows scope="past" limit="10" template="table"]`

Show upcoming shows for the artist with the slug "the-foo-bars":
`[gigmanager_shows artist="the-foo-bars" scope="upcoming"]`


== Installation ==

1. Upload the plugin zip file via the *Plugins ‣ Add New* screen.
2. Activate the plugin through the **Plugins** menu in WordPress.
3. Go to **GigManager → Settings** and select a page where your shows will be displayed.
4. Add the `[gigmanager_shows]` shortcode to that page.
5. Start adding artists, venues, and shows.

== Frequently Asked Questions ==

= Can I customize the front-end templates? =

Yes. Copy any template file from `plugins/gigmanager/templates/` into your theme at `your-theme/gigmanager/` and modify it as needed.

= What timezone does the plugin use? =

GigManager uses your site's timezone as configured in **Settings → General → Timezone**.

= Can I use this for multiple artists? =

Yes. You can create as many artists as you need and filter shows by artist using the shortcode's `artist` parameter.

= Can I move my data between sites? =

Yes. Use the built-in CSV export on one site and the CSV import on another to move your artists, venues, tours, and shows.

= Do you offer RSS or calendar feeds? =

Yes. GigManager publishes two feeds:

* RSS: `https://your-site.com/feed/gigmanager-rss/`
* iCal (.ics): `https://your-site.com/feed/gigmanager-ical/`

Both accept the same filters as the shortcode via query parameters — `scope`, `artist`, `limit`, and `sort`. For example, upcoming shows for one artist as a calendar: `https://your-site.com/feed/gigmanager-ical/?artist=the-foo-bars`. Fans can subscribe to the iCal feed in Google Calendar, Apple Calendar, or Outlook to see your tour dates automatically.

"RSS | iCal" links appear below your show listings by default, and inherit whatever filters the listing uses. You can turn them off with the "Display Feed Links" setting on the General tab. To restyle them, copy `templates/feed-links.php` into your theme's `gigmanager/` directory — all three display templates pull in that one file.

= Can I style the ticket and More Info links in the classic template as buttons? =

Yes. The classic template keeps them as plain links by default, but they carry the same `gigmanager-btn` classes as the list and table templates. To get the button look, add this under **Appearance → Customize → Additional CSS**:

```
.gigmanager-classic .gigmanager-btn,
.gigmanager-classic .gigmanager-btn:hover {
	display: inline-block;
	padding: 0.35em 0.85em;
	border: 1px solid currentColor;
	border-radius: 3px;
	font-size: 0.85em;
	font-weight: 600;
	text-decoration: none;
	white-space: nowrap;
}
.gigmanager-classic .gigmanager-btn--ticket,
.gigmanager-classic .gigmanager-btn--ticket:hover {
	background: #1d2327;
	border-color: #1d2327;
	color: #fff;
}
```

= Can fans add a single show to their calendar? =

Yes. Each show in your listings has an "Add to calendar" link that downloads an .ics file for that one date. You can turn the links off with the "Display Add to Calendar Links" setting on the General tab. The file comes from `https://your-site.com/feed/gigmanager-ical/?show=123`, where `123` is the show's post ID. To restyle the link, copy `templates/calendar-link.php` into your theme's `gigmanager/` directory — all three display templates pull in that one file.

= My feed links go to a 404 page. How do I fix it? =

Go to **Settings → Permalinks** and click **Save Changes** without changing anything. That rebuilds WordPress's rewrite rules so the feed URLs resolve. You only need to do it once, after installing or updating the plugin.

== Screenshots ==

1. Front-end display using the list template.
2. Front-end display using the table template.
3. Front-end display using the classic template.
4. Show list in the admin.
5. Adding a new show.
6. Settings page.
7. CSV import screen.

== Changelog ==

= [1.1.1] 2026-12-09 =
* Fix - Feed URLs could return a 404 after updating. The plugin now checks that the feed rewrite rules exist and refreshes them itself, so sites already affected are repaired without resaving permalinks.
* Feature - Add an "Add to calendar" link to each show in the list, table and classic templates, downloading a single-show .ics file.
* Feature - Add a "Display Add to Calendar Links" setting on the General tab to turn those links on or off.
* Feature - Templates now carry a `@version` header, and a Site Health test flags theme overrides (in `{your-theme}/gigmanager/`) that are older than the plugin's template or have no version header.
* Tweak - The classic template's ticket and "More Info" links now carry the same `gigmanager-btn` classes as the list and table templates, so they can be styled as buttons. They still look like plain links by default.
* Tweak - Fix the spacing between buttons in the classic template so they no longer runs into the text that follows.
* Template - `list.php`, `table.php`, `classic.php` and the new `calendar-link.php` are now version 1.1.1. If your theme overrides any of them, compare your copy with the plugin's.

= [1.1.0] 2026-09-17 =
* Feature - Add an RSS feed of shows at `/feed/gigmanager-rss/`.
* Feature - Add a subscribable iCal (.ics) feed of shows at `/feed/gigmanager-ical/`.
    * Both feeds support the same `scope`, `artist`, `limit`, and `sort` parameters as the shortcode.
* Feature - Add "RSS | iCal" links below the show listings, matching the filters of the listing they appear under.
* Feature - Add a "Display Feed Links" setting on the General tab to turn those links on or off.

= [1.0.0] 2026-05-25 =
* Initial release.

== Upgrade Notice ==

= 1.1.1 =
Adds an "Add to calendar" link to every show and fixes feed URLs that returned a 404 after updating to 1.1.0.

= 1.1.0 =
Adds RSS and iCal feeds for your shows. After updating, go to Settings → Permalinks and click Save Changes once, or the feed URLs will return a 404.

= 1.0.0 =
Initial release of GigManager.
