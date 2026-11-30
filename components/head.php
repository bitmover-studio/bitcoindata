<?php
// Title and description defaults, can be overridden by setting $title and $description before including this file
$title = $title ?? 'bitcoin data.science - Data Analysis and bitcoin';
$description = $description ?? 'Data analysis and tools for anything related to bitcoin.';
$keywords = $keywords ?? 'bitcoin, data science, analytics, blockchain, bitcointalk';
$canonical = $canonical ?? 'https://bitcoindata.science';
// Ensure local routes work from the root (even in subdirectories)
$base = '/';
?>
<meta charset="utf-8">
<title><?= htmlspecialchars($title) ?></title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="<?= htmlspecialchars($description) ?>">
<meta name="robots" content="index, follow" />
<meta name="keywords" content="<?= htmlspecialchars($keywords) ?>" />
<link rel="shortcut icon" href="<?= $base ?>img/icons/favicon.ico">
<link rel="canonical" href="<?= htmlspecialchars($canonical) ?>">
<link rel="alternate" hreflang="x-default" href="<?= htmlspecialchars($canonical) ?>" />
<link rel="apple-touch-icon" sizes="180x180" href="<?= $base ?>img/icons/apple-touch-icon.png">
<link rel="icon" type="image/png" sizes="32x32" href="<?= $base ?>img/icons/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="<?= $base ?>img/icons/favicon-16x16.png">
<link rel="manifest" href="<?= $base ?>manifest.json" />
<link rel="mask-icon" href="<?= $base ?>img/icons/safari-pinned-tab.svg" color="#111316">
<meta name="apple-mobile-web-app-title" content="bitcoin data.science">
<meta name="application-name" content="bitcoin data.science">
<meta name="msapplication-TileColor" content="#2b5797">
<meta name="theme-color" content="#111316">
<meta property="og:title" content="<?= htmlspecialchars($title) ?>" />
<meta property="og:type" content="website" />
<meta property="og:url" content="<?= htmlspecialchars($canonical) ?>" />
<meta property="og:image" content="https://bitcoindata.science/img/og-image.png" />
<meta property="og:description" content="<?= htmlspecialchars($description) ?>" />
<meta property="og:locale" content="en_US" />
<meta property="og:site_name" content="bitcoin data.science" />
<meta name="twitter:card" content="summary_large_image" />
<meta name="twitter:title" content="<?= htmlspecialchars($title) ?>" />
<meta name="twitter:description" content="<?= htmlspecialchars($description) ?>" />
<meta name="twitter:image" content="https://bitcoindata.science/img/og-image.png" />
<meta name="twitter:image:alt" content="<?= htmlspecialchars($title) ?>" />

<!-- Aplly theme to avoid (FOUC) -->
<script>
  (() => {
    const theme = localStorage.getItem('theme') || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
    document.documentElement.setAttribute('data-bs-theme', theme === 'auto' ? (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light') : theme);
  })();
</script>

<link href="<?= $base ?>modules/bootstrap.min.css" rel="stylesheet">
<script src="<?= $base ?>modules/bootstrap.bundle.min.js" defer></script>

<link href="<?= $base ?>css/style.css?v=3.17" rel="stylesheet">
<script>
  const menuData = <?= json_encode(include __DIR__ . '/menu-data.php', JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?>;
</script>
<script src="<?= $base ?>components/navbar.js?v=3.02" defer></script>
<?php
// Breadcrumbs + FAQ accordion are rendered server-side (SEO) from the page's JSON-LD
require_once __DIR__ . '/breadcrumbs.php';
bd_start_schema_render();
?>
<script src="<?= $base ?>components/footer.js?v=2.02" defer></script>
<script src="<?= $base ?>components/outbound-utm.js?v=1.00" defer></script>

<script async defer src="https://bitcoindata.science/api/simple.php/proxy.js" data-collect-dnt="true"></script>
<script async src="https://bitcoindata.science/api/simple.php/auto-events.js" data-collect="outbound,emails"
  data-use-title="true" data-full-urls="true"></script>