=== LW Tracking Change Journal ===
Contributors: lwitsolutions
Tags: google tag manager, analytics, consent mode, tracking, monitoring
Requires at least: 6.5
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 0.4.0
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A journal of the tracking tags and consent mode defaults in your public pages, checked after plugin, theme and core updates.

== Description ==

Tracking rarely breaks on purpose. A plugin update brings its own Google tag, a theme switch drops the Tag Manager
snippet, a consent tool update changes the consent mode defaults, and often the first sign is a dip in the reports days
later.

LW Tracking Change Journal schedules a check of the pages you choose through WP-Cron one minute after every plugin,
theme or WordPress update, after a plugin is activated, deactivated or deleted, after a theme switch, and once a day.
WP-Cron runs with the next page view, so on sites with little traffic a check can start later. Each check compares the
result with the previous check and writes a journal under Tools > Tracking Journal:

* **Tags:** Google Tag Manager containers, Google Analytics 4, Google Ads, Google tag and Universal Analytics IDs, Meta Pixel, Microsoft Clarity, Microsoft Advertising UET, Hotjar, LinkedIn Insight Tag, TikTok Pixel, Pinterest Tag, Matomo, Plausible, Fathom and Umami, including the pixel and measurement IDs that PixelYourSite passes to its script.
* **How each tag is included:** loaded, configured or preloaded directly, as a noscript fallback, or held back until consent or a loader script (as consent tools and script delay features do), and from which host the loader comes.
* **Duplicates:** a container or measurement ID loaded or configured more than once on the same page, which can count hits twice.
* **Google consent mode defaults** set in the page.
* **Context:** each entry lists the plugins, themes and WordPress versions that changed since the previous check, so a removed tag sits next to the update that removed it.

Checks after a change are written to the journal also when nothing changed, as a record that the update left
tracking intact. Daily checks are written only when something changed. The journal can be exported as CSV. An
optional email tells the site administrator when a check finds a change on a checked page: in tracking tags or
consent defaults, or a page that stops loading or answers with another HTTP status.

= Privacy =

The plugin loads pages of this site only, without cookies, the way a first-time visitor receives them, and follows
redirects only within this site. It stores tag names, IDs, loader host names, consent defaults, HTTP status codes and
the versions of plugins, themes and WordPress.
It stores no page content and no visitor data, sets no cookies and contacts no external service. Uninstalling removes
all stored data, on multisite on every site.

= Limits =

* The check reads the HTML the server delivers. Tags that a Tag Manager container or another script adds later in the browser are not visible; for a container, its ID and how it is loaded are recorded.
* Pages behind a login, and content that differs per visitor, are checked as a visitor without cookies sees them.
* A page that redirects to another host is not loaded from there; the journal records the redirect status (for example 301) instead.
* Up to ten pages per site and 200 journal entries.
* Each page is read up to 3 MB. When a check takes longer than a minute, the remaining pages that were checked before keep their previous result, and the journal says so. If the site cannot load its own home page (some hosts block such loopback requests), the journal shows the error.

== Installation ==

1. Upload the lw-tracking-change-journal folder to wp-content/plugins, or install the ZIP, and activate it.
2. Open Tools > Tracking Journal. The first check is scheduled a few seconds after activation and runs with the next page view; "Check now" runs one at once.
3. Under Settings, add the pages that load different tags, for example a checkout or a landing page.

= How to use =

1. Go to Tools > Tracking Journal. By default the home page and the latest post are checked. Under "Settings" at the bottom of the screen, enter up to ten pages of this site in "Pages to check", one address or path per line, and click "Save settings". A changed page list is checked right away.
2. Optional: tick the email checkbox in the same form. The email goes to the administration email address from Settings > General when a check finds a change on a checked page.
3. Click "Check now". The pages are loaded without cookies, and the screen reloads with the result. The first check is the baseline that later checks compare with.
4. "Tags now" lists the tags of each checked page with their IDs, how each tag is included, and the Google consent mode defaults. "Tags per page" shows each tag per page as "Active", "Waiting" (waits for consent or a loader script) or "More than once".
5. "Journal" lists every check with the plugin, theme and WordPress changes since the previous check and the tracking changes. Search it, filter it by kind of change, use "Only entries with changes", "Copy as text" for one entry or "Export as CSV" for all of them. "Delete journal" removes the entries after a confirmation.

== Frequently Asked Questions ==

= Why does the check add a query argument to the address? =

The argument trcj-check makes the address unique, so page caches that store pages by their full address serve a fresh
page and the check sees what WordPress renders after an update. Caches that ignore query arguments may still serve a
cached copy. WordPress ignores the argument.

= Do the checks show up in my statistics? =

The checks are real page requests that the server sends to its own pages, with the user agent of WordPress and the
argument trcj-check, and without cookies. Statistics tools in the browser do not see them, because no script runs.
Statistics that count requests on the server can count them; filter by the argument trcj-check if needed.

= The checks do not run. What can I do? =

Scheduled checks run through WP-Cron. If WP-Cron is switched off with DISABLE_WP_CRON, a system cron job has to call
wp-cron.php. Some hosts block requests from the site to itself; the journal then shows the error of the home page.
"Check now" shows the result at once.

= A tag from my Tag Manager container is missing. Why? =

Tags inside a container are loaded by the container in the browser and are not part of the page HTML. The journal
records the container ID and how it is loaded. Changes inside the container are versioned in Google Tag Manager itself.

= What does "waits for consent or a loader script" mean? =

The code is in the page, but marked so that the browser does not run it on load, for example with type="text/plain"
or a data-src attribute. Consent tools and script delay features work this way. A change from waiting to loading
directly is recorded.

= What does uninstalling remove? =

All options, scheduled checks and short-lived screen notices of the plugin, on multisite on every site. Nothing else is stored.

== Screenshots ==

1. The journal: a Tag Manager plugin activated and deactivated, an update without tracking change, a theme switch that removed a Google Analytics tag, and a consent tool update that lets the Meta Pixel load without waiting for consent.
2. Tools > Tracking Journal: the tags each checked page loads now, how they are included, and the consent mode defaults.

== Changelog ==

= 0.4.0 =
* Renamed to LW Tracking Change Journal; the slug, text domain and screen address are now lw-tracking-change-journal. The email subject uses the new name.
* Screen texts describe that scheduled checks run through WP-Cron and how long a check usually takes.
* The count of pages not loaded uses singular and plural correctly.
* Uninstalling on multisite removes the data of every site.
* Readme: new "How to use" section and two new questions.

= 0.3.2 =
* Settings: the long label of the email checkbox wraps with a hanging indent next to the box.

= 0.3.1 =
* Journal: "Copy as text" always sits at the right end of the entry heading, also in entries marked "Tracking changed".

= 0.3.0 =
* New table "Tags per page": one row per tag and one column per checked page, so a page where a tag is missing, waits or runs twice stands out.
* Journal activity: switch between 7 and 30 days, tooltips on hover and keyboard focus, and a day with entries filters the journal.
* The journal can be searched with highlighted hits (press "/" to search) and filtered by kind of change: added, removed, consent, problems, plugins and themes.
* Each journal entry can be copied as plain text, for example for a ticket.
* "Check now" shows the pages being loaded and the seconds since the start; the overview numbers count up once.
* With reduced motion, charts and numbers appear at once.
* No change to what is checked, stored or sent.

= 0.2.0 =
* Overview with key figures of the last check (pages, tags, tags waiting for consent, duplicates) and a bar chart of the journal entries of the last 30 days.
* Checked pages appear as cards with an HTTP status badge; every tag has a state badge, and how it is included is shown as labels.
* Consent mode defaults are shown value by value, granted and denied in colour.
* The journal is a timeline with an icon for each kind of check and of change, marks entries with tracking changes and can show only those.
* "Check now" shows that the check runs; the page list counts the entered pages.
* Deleting the journal sits in its own box with an explanation; empty states explain what comes next; on small screens each table cell carries its column name.
* No change to what is checked, stored or sent.

= 0.1.1 =
* Checks follow redirects only within this site. A redirect to another host is recorded with its status and not requested.
* The email setting and the email text name every change that triggers the email. Deleting the journal asks for confirmation in a dialog of the page instead of a browser prompt.
* Form input is sanitized where it is read. Uninstalling also removes the short-lived screen notices.

= 0.1.0 =
* First version: tag and consent default detection, checks after updates and daily, journal with component changes, CSV export, optional email.
