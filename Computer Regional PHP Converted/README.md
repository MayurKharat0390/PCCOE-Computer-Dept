# Computer Regional PHP Converted

PHP version of the redesigned Computer Regional department pages. The page files stay at the web root, with PHP components in `partials/`, result data in `results/`, and all site resources in this folder's own `assets/` directory (`css/`, `images/`, `js/`, and `pdf/`).

The site resources were copied into this directory so this draft does not depend on the adjacent workspace assets directory or the live Computer Regional host for its CSS, scripts, images, or PDFs. Navigation links to the main PCCOE website and third-party services remain external by design.

Run from a PHP-enabled web server. PHP files will not execute when opened with `file://`. Check the site on a local/staging server before uploading.

Raster image references use WebP files in `assets/images/`. Original JPG, JPEG, PNG, and GIF files are retained alongside them as source copies. Any unreadable image remains linked in its original format for now. The ICO favicon is unchanged.

Images are grouped by site section under `assets/images/`. Satisfaction index files are nested by academic year and semester; activity images are grouped by academic year; faculty, academic results, research, branding, and UI images each have their own section folders. Original files and WebP versions stay together.
