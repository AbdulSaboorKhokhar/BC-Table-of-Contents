=== Brooklyn Click Table of Contents ===
Contributors: abdulkhokhar
Tags: table of contents, toc, headings, reading progress, scrollspy
Requires at least: 6.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.3
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A table of contents that guides readers station by station, with real reading times, green progress checks, seven styles, and five floating designs.

== Description ==

Brooklyn Click Table of Contents turns a plain list of headings into a reading journey.

Instead of a grey box of links, your readers see clear stations — 01, 02, 03 — each with the real time that section takes to read, counted from its own words. Finished stations turn green with a check and stay green, even when the reader scrolls back up. A clear **Now** marker shows the section being read. Readers always know where they are, how far they have come, and what is next — so more of them finish the article.

**Why site owners choose it**

* **Real reading times.** Counted from each section's own words at your chosen reading speed — a long section never claims to take one minute. A total time for the whole article is shown too.
* **Green progress checks.** Finished sections turn green and stay green, with a clear Now marker on the current one. Optional remembered progress survives a page refresh.
* **Seven styles, not one grey box.** Journey, Modern, Progress, Lesson Plan, Problem-First, Cards, and Minimal.
* **A style per category.** Tutorials can look like a lesson plan while news stays minimal. Categories are read live from your own site, and a post uses the style of its first matching category.
* **Five floating designs.** Journey Rail, Reading Dock, Journey Orb, Journey Bar, and Bookmark Ribbon — with size and customize settings, so readers can jump to any section from anywhere in the article. No heading text sits on the floating button.
* **Live preview, Show or Hide.** See every change on a sample article while you design, at article or phone width — or hide the preview panel for full width.
* **Nested or flat heading sequence.** Group H3–H6 under their H2 as 03.1, 03.2, or show every heading the same as H2 in one flat 01, 02, 03 sequence.
* **Per-post control.** In the editor, disable auto-insert for one post or force one style on it.
* **Optional task tags.** Learn, Try, Fix, Check, and Finish — a heading only gets a tag when its own words earn it. Off by default.

**Built to be light and correct**

* CSS and JavaScript load only on posts that actually show a table of contents, never site-wide. No jQuery on the frontend.
* Duplicate heading text, duplicate heading IDs, and headings in other languages all get working links.
* Shortcode plus auto-insert never produces two tables of contents on one post.
* Keyboard-accessible collapse button, visible focus, reduced-motion support, right-to-left friendly, and print friendly.
* Fully translatable. No account, no tracking, no external service. All settings stay on your own site.

**Placement**

* Automatic: choose post types, heading levels (H2 to H6; H1 is always excluded because it is the post title), position, and minimum headings.
* Manual: `[brooklyn_click_table_of_contents]`, with optional attributes `style="journey"` and `title="In This Guide"`.
* Skip any single heading by adding the class `no-toc` to it.

**[Live demo and full illustrated guide](http://www.brooklynclick.com/wordpress-plugins/BC-TOC-guidelines.html)** — try every design live before you install.
**Plugin home:** [BrooklynClick.com](https://www.brooklynclick.com/)
**Made by:** Abdul Khokhar — [Eduqia.com](https://www.eduqia.com/) and [BrooklynClick.com](https://www.brooklynclick.com/)

== Installation ==

1. In WordPress, go to **Plugins > Add New**, search for **Brooklyn Click Table of Contents**, install, and activate. Or upload the plugin zip under **Plugins > Add New > Upload Plugin**.
2. Go to **Brooklyn Click TOC** in the WordPress left sidebar and pick your default style. The default is Journey.
3. Open a post with at least two headings and check the table of contents.
4. Optional: open the **Categories** tab to give a category its own style, and the **Floating** tab to turn on a floating design.
5. If you use a cache plugin, purge the cache once after installing or updating so visitors get the newest design files.

Updating from an earlier version: update as normal. Your style, titles, category styles, and display choices carry over automatically.

== Settings Guide ==

**Design** — Default style (used when a post has no category or per-post style), accent colour, title, Journey title, text size, corner roundness, and section count.

**Categories** — One style per category, read live from Posts > Categories. A post uses the style of its first matching category.

**Display** — Auto-insert on/off, position (top, before first heading, after first heading, bottom), post types, heading levels H2–H6, H3–H6 sequence (nested 03.1 or flat same-as-H2), minimum headings, sticky-header offset, real reading time and reading speed, task tags, collapse button, and start collapsed.

**Floating** — Turn the floating table of contents on or off; choose Journey Rail, Reading Dock, Journey Orb, Journey Bar, or Bookmark Ribbon; set floating size (80–140%), Bookmark Ribbon width, length, colour and percent medallion, Journey Rail station dot size, Journey Bar height, side (right or left), together with the in-article table of contents or floating only, and show-after-scrolling distance.

**Advanced** — Remember reader progress in their own browser, export settings as JSON, import settings, and reset to defaults.

**Live preview** — The Show/Hide switch at the top of the dashboard shows or hides the sticky preview beside the settings. Article and Phone widths are both available.

**Per post** — In the post editor, the Table of Contents box can disable auto-insert for that post or force one style on it.

**Shortcode attributes**

* `[brooklyn_click_table_of_contents]` — table of contents with your saved settings.
* `style="journey"` — force one style: journey, modern, progress, lesson, problem, cards, or minimal.
* `title="In This Guide"` — custom title for this placement.

== Frequently Asked Questions ==

= Will Google still show jump links? =

Yes. Your headings and their links stay the same. Only the look changes.

= Why does a station stay green when I scroll back up? =

That is by design. Once a section is reached it is marked done and stays green; only the Now marker moves. Turn on "Remember my progress" in Advanced and the green checks also survive a page refresh, stored only in the reader's own browser.

= How is the reading time worked out? =

From the real words in each section, divided by the reading speed you set (200 words per minute by default). Short and long sections show different, honest times.

= Can I use a different style for each category? =

Yes. Open **Brooklyn Click TOC > Categories**. The list is read live from your own site. A post always uses the style of its first matching category.

= What is the difference between nested and flat sequence? =

Nested groups H3–H6 under their H2, numbered 03.1, 03.2, right after the H2. Flat shows every heading the same size and number style as H2, in article order: 01, 02, 03, 04. Choose in the Display tab.

= What is the sticky header offset? =

It is the space left above a heading after a reader clicks a table of contents item, so a sticky site header does not cover the heading title. The default 80px suits most themes. Increase it if titles are covered; decrease it if the gap looks too large; use 0 if your theme has no sticky header.

= Can I use a floating table of contents only, without the in-article one? =

Yes. In the Floating tab, turn floating on and choose "Floating only, no in-article TOC".

= Can I turn it off or change the style for one post only? =

Yes. Use the Table of Contents box in the post editor. The shortcode still works anywhere you place it.

= Does it work with the block editor and page builders? =

Yes. It reads the headings in the finished post content. For manual placement, put the shortcode in a Shortcode block or builder element.

= Why do I see an advertisement inside the table of contents? =

That is an auto-ad from your ad network being injected into the article, not part of this plugin. Exclude the page or the table of contents area in your ad settings (for example, an AdSense page exclusion), then purge your cache.

= The design looks old after updating. What should I do? =

Purge your cache plugin and any CDN cache once, then hard-refresh the page. The plugin versions its design files so updates load fresh files after a purge.

= Does it work on mobile? =

Yes. The list becomes one column on phones with large tap targets and no horizontal scroll. Floating designs are phone-friendly too.

= What happens when I delete the plugin? =

Deleting the plugin removes its settings and per-post choices. Deactivating keeps them.

= Where can I get help or leave a review? =

Support: [WordPress.org support forum](https://wordpress.org/support/plugin/brooklyn-click-table-of-contents/)
Reviews: [Leave a review](https://wordpress.org/support/plugin/brooklyn-click-table-of-contents/reviews/#new-post)
Live demo and full illustrated guide: [BC-TOC guidelines](http://www.brooklynclick.com/wordpress-plugins/BC-TOC-guidelines.html)

== Screenshots ==

1. Dashboard with gradient header, status cards, Live preview Show/Hide, five tabs, style cards, and live article preview.
2. Design tab: all seven styles with mini previews and Best-for chips, plus colours and titles.
3. Categories tab: a different style for each category, read live from your site.
4. Display tab: placement, heading levels, nested/flat sequence, reading time, and sticky-header offset.
5. Floating tab: five floating designs with size and customize settings.
6. Advanced tab: remembered progress, export, import, and reset.
7. Before vs After: plain table of contents compared with the Journey design and its four key benefits.
8. Journey style on an article, with stations, real times, green checks, and a Now marker.
9. Modern, Progress, Lesson Plan, and Problem-First styles.
10. Cards and Minimal styles.
11. Floating Journey Rail on the screen edge and Reading Dock with previous/next controls.
12. Floating Journey Orb and Journey Bar chapter segments sized by real reading time.
13. Floating Bookmark Ribbon with percent medallion and open panel.
14. Nested H3 sequence (03.1) compared with flat same-as-H2 sequence.
15. Phone view with one-column Journey list and floating Journey Rail.

== Changelog ==

= 1.0.3 =
* Fixed: the floating table of contents no longer appears on the homepage. The front page is never auto-inserted, even when it is a Page with headings; placing the shortcode manually still works.

= 1.0.2 =
* Five floating designs in their own Floating tab: Journey Rail, Reading Dock, Journey Orb, Journey Bar, and Bookmark Ribbon. Readers can jump to any section from anywhere in the article, with progress percent, green checks, and real times. No heading text sits on any floating button.
* Floating size slider (80-140%) plus customize settings: Bookmark Ribbon width, length, five colours and percent medallion, Journey Rail station dot size, and Journey Bar height.
* Attractive dashboard in the WordPress left sidebar as "Brooklyn Click TOC": gradient header with live status cards, copy-shortcode button, five eye-catchy tabs (Design, Categories, Display, Advanced, Floating), and rich style cards with real mini previews, Best-for chips, and a Selected badge.
* Live preview Show/Hide at the top of the dashboard: keep the sticky preview beside the settings at article and phone widths, or hide it for full width. Dashboard tabs always stay visible beside the live preview at every screen width.
* Before vs After section at the dashboard bottom with four benefit cards, review button, and credits footer.
* Real reading time per section, counted from each section's own words.
* Nested H3-H6 sequence (03.1, 03.2) or flat same-as-H2 sequence, your choice.
* Optional task tags earned by the heading's own words.
* Per-post controls, post-type selection, heading levels H2-H6, sticky-header offset, and no-toc heading class.
* Remembered progress, settings export/import/reset, and full translation support.
* Duplicate headings, duplicate heading IDs, and shortcode-plus-auto-insert cases handled correctly. Floating renders outside the article container so it truly floats in every theme.
* Frontend files load only where a table of contents shows; no frontend jQuery. Keyboard, reduced-motion, RTL, and print support. PHP 7.4 and newer.

= 1.0.0.2 =
* Compatibility update, tested with the latest WordPress release.

= 1.0.0.1 =
* First release of Brooklyn Click Table of Contents: seven styles, category styles, journey stations with progress checks, and the `[brooklyn_click_table_of_contents]` shortcode.

== Upgrade Notice ==

= 1.0.3 =
Homepage fix: floating no longer shows on the front page. Safe to update: settings, styles, and shortcode carry over. Purge your cache once after updating.
