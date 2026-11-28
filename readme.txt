=== CleanLinks ===
Contributors: mehul0810, ankur0812
Tags: link cloaking, link branding, affiliate links, link shortener, redirect manager
Donate link: https://www.buymeacoffee.com/mehulgohil
Requires at least: 5.5
Tested up to: 7.2
Requires PHP: 8.1
Stable tag: 1.1.3
License: GPLv3
License URI: http://www.gnu.org/licenses/gpl-3.0.html

Create branded short links on your WordPress site. Group them, track clicks, and export published links to CSV.

== Description ==

Turn long affiliate links, campaign URLs, and frequently shared resources into short links on your own domain. Open **CleanLinks** in the WordPress dashboard, add a destination URL, then publish and copy your short link.

= What you can do =

* **Organize links:** Use groups to keep related links together.
* **Track clicks:** See the total clicks for each published link.
* **Export a CSV:** Download published link IDs, titles, short URLs, and destinations.
* **Set nofollow:** Optionally send an `X-Robots-Tag: nofollow` header with a redirect.

== Installation ==

1. In WordPress, go to **Plugins > Add New Plugin** and search for **CleanLinks**. If you downloaded the ZIP, choose **Upload Plugin** instead.
2. Install and activate CleanLinks.
3. Open **CleanLinks**, add a destination, then publish and copy your short link.

== Frequently Asked Questions ==

= How do I export my links? =

Go to **CleanLinks > Export** for a CSV of published links. The CSV does not include click counts, drafts, or settings. CleanLinks links and groups are not included in **Tools > Export**.

= Does CleanLinks support affiliate links? =

Yes. Paste the full affiliate URL, including its query parameters, into the destination field.

= What happens when someone follows a short link? =

A published CleanLinks link with a destination sends a permanent (301) redirect. If the published link has no destination, it sends a temporary (302) redirect to your homepage.

= What happens if I deactivate or delete CleanLinks? =

Deactivating the plugin keeps your data. Deleting it through WordPress removes CleanLinks links, groups, and settings for the current site. Back up your WordPress database before deleting if you may need to restore that data. The published-links CSV is not a full backup.

== Changelog ==

= 1.1.3 =
* Report an error instead of downloading an incomplete CSV when a batch of links cannot be read.
* Tested with WordPress 7.2 RC3.

= 1.1.2 =
* See the saved destination, publication status, and click total in the link editor. Copy a published link and see whether it was copied.
* Preserve encoded characters and repeated query parameters when redirecting. Keep the previous destination if an edit is rejected.
* Keep CleanLinks links and groups out of WordPress **Tools > Export**. Download published links from **CleanLinks > Export**.
* Remove CleanLinks links, groups, and settings for the current site when the plugin is deleted. Deactivating it does not delete the data.

= 1.1.1 =
* **Security Improvements:** Neutralize spreadsheet formula-leading values in CSV exports and remediate Composer development-tool security advisories.
* **Improved URL Handling:** Reject malformed redirect URL values without fatal errors or unintended metadata changes.
* **Bounded Export Cache Cleanup:** Stream large CSV exports in bounded batches, clean page caches as they are processed, and remove temporary files on completion or failure.
* **Click Counter Reliability:** Update redirect click counters atomically and invalidate cached counts after clicks are recorded.
* Confirm compatibility through WordPress 7.1.

= 1.1.0 =
* Count redirect clicks only for published CleanLinks to avoid analytics changes for drafts and non-public links.
* Add WordPress.org icon and banner assets for the CleanLinks plugin listing.
* Confirm release metadata compatibility through WordPress 7.0.

= 1.0.3 =
* Update blueprint.json

= 1.0.2 =
* Update blueprint.json

= 1.0.1 =
* Update blueprint.json

= 1.0.0 =
* Initial release.
* Create and manage branded links.
* One-click export to CSV.
* Built-in click tracking.
* Lightweight and SEO-friendly.

== Upgrade Notice ==

= 1.1.2 =
Use **CleanLinks > Export** for a CSV of published links. Back up the database before deleting CleanLinks if you want to keep its data.

= 1.1.0 =
Click tracking now records redirects only for published CleanLinks; draft and non-public links continue to avoid analytics side effects.

= 1.0.0 =
Initial version of CleanLinks with CSV export, link tracking, and redirect features.
