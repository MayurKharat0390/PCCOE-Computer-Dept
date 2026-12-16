# Computer Engineering PHP Conversion Draft

This folder is an isolated PHP migration draft based on the neighboring `Computer Engineering` HTML pages. The original HTML files have not been changed.

## What is here

- Root `.php` pages copied from the department HTML pages. `index.php` is the draft homepage.
- `partials/site-header.php` and `partials/site-footer.php` are included by pages using `require __DIR__`, so common shell updates live in one place. The header marks the current navigation route server-side.
- `partials/sidebar.php` renders contextual navigation and active-link state; `partials/video-card.php` renders the shared campus video.
- Shared header, footer, sidebar, video, and active-navigation rendering no longer depends on `site-components.js`.
- `data/faculty-data.js` is copied for the faculty directory.
- `assets/` contains the local stylesheet, shared JavaScript, and the media/PDF files referenced by the converted pages, including the documents used by the local NBA portal. The full 2+ GB live asset dump was not copied.
- `nba-docs.php` serves the copied NBA PDFs locally.

## Local setup assumptions

The draft now keeps its required local assets inside this folder. Serve it from a PHP-enabled web server with `Computer Engineering PHP Converted` as its document root. Opening the files directly from disk will not execute PHP includes.

## Before using on the live server

1. Confirm the PHP version and server rewrite/routing rules. The draft links currently use `.php` filenames for a straightforward local check; the live site may prefer clean routes and requires routing decisions.
2. Verify every image, PDF, stylesheet, and script path on the PHP server.
3. Update Open Graph URLs/canonical metadata to the chosen public routes before production deployment.
4. Connect and validate the contact form on the server. The copied form is only markup; it has no PHP mail handler or persistence layer.
5. Verify faculty and admin directory rendering, navigation/sidebar active states, page titles, and mobile layout in a PHP environment.
6. Review content freshness and accessibility before replacing any production page.

This is a migration prototype, not a production-ready deployment. No production URLs or original HTML pages were changed.
