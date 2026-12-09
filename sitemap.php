<?php require 'inc/config.php'; header('Content-Type: application/xml'); echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<?php foreach (array_keys($PAGES) as $s): ?><url><loc><?= SITE_URL . ($s==='home'?'/':'/'.$s) ?></loc></url>
<?php endforeach; ?></urlset>
