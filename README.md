# Dated Service Notice

A town office, library or small business can post a temporary change to its hours and set the last day it should appear. Staff can edit the text and date wherever the notice is placed.

[Open a working example in WordPress Playground](https://playground.wordpress.net/?blueprint-url=https%3A%2F%2Fraw.githubusercontent.com%2FLycheen97%2Fdated-service-notice%2Fmain%2Fdemo.json)

Install the two plugin files together in `wp-content/plugins/dated-service-notice/` and activate **Dated Service Notice** in WordPress. Add a Shortcode block or an Elementor Shortcode widget and enter the following.

```text
[dated_service_notice through="2026-12-24"]The town office closes at noon on December 24. The book drop stays open.[/dated_service_notice]
```

The notice stays visible through December 24 in the time zone selected under **Settings → General**. At local midnight WordPress stops rendering it. A small footer script also removes expired notices from cached pages and tabs that are still open. Visitors with JavaScript disabled see the version supplied by the site's page cache until it refreshes.

Use plain text and a date in `YYYY-MM-DD` format. An empty message, an invalid date or a past date produces no notice. Multiple notices can share a page and expire independently.

Code licensed under GPL-2.0-or-later.
