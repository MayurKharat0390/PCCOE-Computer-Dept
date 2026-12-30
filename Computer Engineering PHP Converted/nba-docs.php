<?php
$nbaFiles = glob(__DIR__ . '/assets/docs/nba/*');
$nbaFiles = array_values(array_filter($nbaFiles, 'is_file'));
sort($nbaFiles, SORT_NATURAL | SORT_FLAG_CASE);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>NBA Documents | Computer Engineering | PCCOE Pune</title>
  <meta name="description" content="NBA documents and supporting records for the Computer Engineering department at PCCOE Pune.">
  <link rel="icon" href="assets/images/fav/pccoe-favicon.webp" type="image/webp" sizes="32x32">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&amp;family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/css/style.css?v=20261228-overview-order" rel="stylesheet">
</head>
<body><script>(function(){try{if(localStorage.getItem("pccoeContrastHigh")==="1"){document.body.classList.add("contrast-high");}}catch(e){}})();</script>
  <?php require __DIR__ . '/partials/site-header.php'; ?>
<?php require __DIR__ . '/partials/spotlight.php'; ?>

  <section class="page-header-banner" aria-label="Page title and hierarchy">
    <div class="container">
      <nav class="breadcrumbs-nav" aria-label="Breadcrumbs">
        <a href="index"><i class="fa-solid fa-house" aria-hidden="true"></i> Home</a>
        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
        <span class="current-page">NBA Documents</span>
      </nav>
      <h1 class="page-title">NBA Documents</h1>
    </div>
  </section>

  <main class="container py-4" id="main-content">
    <div class="row g-4">
      <aside class="col-12 col-lg-3 col-md-4" aria-label="Department navigation">
        <?php $sidebarSection = 'about'; require __DIR__ . '/partials/sidebar.php'; ?>
        <?php require __DIR__ . '/partials/video-card.php'; ?>
      </aside>
      <div class="col-12 col-lg-9 col-md-8">
        <section class="content-card overflow-hidden" aria-labelledby="nba-documents-heading">
          <h2 class="site-section-heading" id="nba-documents-heading">Available documents</h2>
          <div class="p-3 p-lg-4">
            <?php if ($nbaFiles): ?>
              <div class="list-group">
                <?php foreach ($nbaFiles as $file):
                  $filename = basename($file);
                  $label = preg_replace('/\.[^.]+$/', '', $filename);
                  $label = trim(str_replace(['_', '-'], ' ', $label));
                  $href = 'assets/docs/nba/' . rawurlencode($filename);
                ?>
                  <a class="list-group-item list-group-item-action d-flex justify-content-between align-items-center gap-3" href="<?= htmlspecialchars($href, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer">
                    <span><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></span>
                    <span class="text-nowrap">Open <i class="fa-solid fa-arrow-up-right-from-square ms-1" aria-hidden="true"></i></span>
                  </a>
                <?php endforeach; ?>
              </div>
            <?php else: ?>
              <p class="mb-0">No NBA documents are currently available.</p>
            <?php endif; ?>
          </div>
        </section>
      </div>
    </div>
  </main>

  <?php require __DIR__ . '/partials/site-footer.php'; ?>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="assets/js/main.js?v=20261217-sidebar-js"></script>
</body>
</html>
