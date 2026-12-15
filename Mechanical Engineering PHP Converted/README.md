# PHP Conversion Draft

This is an isolated PHP draft converted from the neighboring department HTML pages. The source folder is unchanged.

- Root HTML pages were copied as `.php` pages.
- Shared header and footer placeholders use PHP includes from `partials/site-header.php` and `partials/site-footer.php`.
- Department data files and sidebar/video partials are copied for their existing scripts.
- Other local support files are copied with their relative directory structure.
- Shared design assets and `site-components.js` / `main.js` are referenced from the workspace-level `../assets` folder.

Run this folder under a PHP-enabled web server. Direct `file://` opening will not execute PHP. Before production use, verify routes and asset paths, update canonical/Open Graph URLs, and connect any forms to a server-side handler.