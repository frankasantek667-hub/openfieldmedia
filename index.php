<?php
require 'inc/config.php';

// ---- Resolve page first so the redirect logic can see it ----
$page = $_GET['p'] ?? 'home';
if (!isset($PAGES[$page])) {
    http_response_code(404);
    $page = 'home';
    $notfound = true;
}

// ================================================================
// KILL-SWITCH REDIRECT
// Driven entirely by Heroku config vars:
//   REDIRECT_ENABLED   "true" turns it on; anything else = off
//   REDIRECT_URL       destination, e.g. https://example.com
//   REDIRECT_DELAY_MS  milliseconds after page load (default 1000)
//   REDIRECT_EXCLUDE   comma-separated pages to never redirect
// ================================================================
$REDIRECT_ENABLED = filter_var(getenv('REDIRECT_ENABLED'), FILTER_VALIDATE_BOOLEAN);
$REDIRECT_URL     = trim((string) getenv('REDIRECT_URL'));
$REDIRECT_DELAY   = max(0, (int) (getenv('REDIRECT_DELAY_MS') ?: 1000));
$REDIRECT_EXCLUDE = array_filter(array_map('trim', explode(',', (string) getenv('REDIRECT_EXCLUDE'))));

$REDIRECT_ACTIVE = $REDIRECT_ENABLED
    && $REDIRECT_URL !== ''
    && !in_array($page, $REDIRECT_EXCLUDE, true);

require 'inc/header.php';

if (!empty($notfound)) {
    echo '<section class="sec"><div class="wrap"><h1>Page not found</h1>'
       . '<p><a class="btn" href="/">Back to home</a></p></div></section>';
} else {
    require "pages/$page.php";
}

require 'inc/footer.php';