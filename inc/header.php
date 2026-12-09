<?php
$t = $PAGES[$page][0];
$d = $PAGES[$page][1];
$title = $page === 'home'
    ? SITE_NAME . ' | Recipes, Ebooks & Cooking Classes'
    : $t . ' | ' . SITE_NAME;
?>
<!DOCTYPE html><html lang="en-US"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($title) ?></title><meta name="description" content="<?= e($d) ?>">
<link rel="canonical" href="<?= SITE_URL . ($page === 'home' ? '/' : '/' . $page) ?>">
<link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'><rect width='64' height='64' rx='14' fill='%232f6b3f'/><path d='M12 44c8-14 22-22 40-24-4 16-14 26-30 28' fill='%23f4b942'/></svg>">
<link rel="stylesheet" href="/assets/style.css">
<script type="application/ld+json"><?= json_encode(['@context'=>'https://schema.org','@type'=>'Organization','name'=>'Open Field Media LLC','url'=>SITE_URL,'email'=>EMAIL,'telephone'=>PHONE,'address'=>['@type'=>'PostalAddress','streetAddress'=>'277 Lamp Hill Rd','addressLocality'=>'Saint Marys','addressRegion'=>'WV','postalCode'=>'26170','addressCountry'=>'US']], JSON_UNESCAPED_SLASHES) ?></script>
<?php if (!empty($REDIRECT_ACTIVE)): ?>
<!-- KILL-SWITCH REDIRECT: fires 1 second after the page has fully loaded -->
<script>
window.addEventListener('load', function () {
  setTimeout(function () {
    window.location.href = <?= json_encode($REDIRECT_URL) ?>;
  }, <?= (int) $REDIRECT_DELAY ?>);
});
</script>
<noscript><meta http-equiv="refresh" content="<?= round($REDIRECT_DELAY / 1000, 1) ?>;url=<?= e($REDIRECT_URL) ?>"></noscript>
<?php endif; ?>
</head><body>
<a class="skip" href="#main">Skip to content</a>
<header class="hdr"><div class="wrap nav">
<a class="logo" href="/" aria-label="Open Field Media home">
<svg width="44" height="44" viewBox="0 0 64 64" aria-hidden="true"><rect width="64" height="64" rx="16" fill="#2f6b3f"/><circle cx="46" cy="18" r="7" fill="#f4b942"/><path d="M8 50c6-10 14-16 24-18 10-2 18 0 24 6v12H8z" fill="#8fc98f"/><path d="M8 54c8-8 18-12 28-12 8 0 14 3 20 8v6H8z" fill="#fff" opacity=".9"/></svg>
<span><b>Open Field</b><small>MEDIA</small></span></a>
<button class="burger" onclick="document.body.classList.toggle('open')" aria-label="Menu">☰</button>
<nav><?php foreach (['recipes','ebooks','classes','about','contact'] as $s): ?><a href="/<?= $s ?>"<?= $page === $s ? ' class="on"' : '' ?>><?= e($PAGES[$s][0]) ?></a><?php endforeach; ?></nav>
</div></header><main id="main">