<?php

declare(strict_types=1);

use App\Security;

/**
 * Gabarit principal du site Flexarion.
 * Variables attendues : $pageTitle, $pageDescription, $activeRoute, $cspNonce, $content.
 */
$navRoute = $activeRoute === 'wordle' ? 'jeu' : $activeRoute;
$navItems = [
    ['key' => 'accueil',  'href' => '/',         'label' => 'Accueil',   'class' => ''],
    ['key' => 'studio',   'href' => '/studio',   'label' => 'Le Studio', 'class' => ''],
    ['key' => 'jeu',      'href' => '/jeu',      'label' => 'Le Jeu',    'class' => 'nav-link--blood'],
    ['key' => 'annonces', 'href' => '/annonces', 'label' => 'Annonces',  'class' => ''],
    ['key' => 'devlogs',  'href' => '/devlogs',  'label' => 'Devlogs',   'class' => ''],
    ['key' => 'contact',  'href' => '/contact',  'label' => 'Contact',   'class' => ''],
];

ob_start();
?>
  <a class="skip-link" href="#contenu">Aller au contenu</a>

  <header class="site-header">
    <div class="container site-header__inner">
      <a class="logo-brand" href="/" aria-label="Flexarion — accueil">
        <picture>
          <source srcset="/assets/img/logo-flexarion.webp" type="image/webp">
          <img class="logo-img" src="/assets/img/logo-flexarion-sm.jpg" alt="Flexarion" width="224" height="60" fetchpriority="high" decoding="async">
        </picture>
      </a>

      <nav class="nav-desktop" aria-label="Navigation principale">
        <ul>
          <?php foreach ($navItems as $item): ?>
            <?php
              $classes = trim('nav-link ' . $item['class']);
              $current = ($navRoute === $item['key']) ? ' aria-current="page"' : '';
            ?>
            <li><a class="<?= Security::e($classes) ?>" href="<?= $item['href'] ?>"<?= $current ?>><?= Security::e($item['label']) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </nav>

      <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="mobile-menu" aria-label="Ouvrir le menu">
        <svg class="icon icon-open" aria-hidden="true"><use href="#i-menu"/></svg>
        <svg class="icon icon-close" aria-hidden="true"><use href="#i-x"/></svg>
      </button>
    </div>

    <nav id="mobile-menu" class="nav-mobile" aria-label="Navigation mobile">
      <ul>
        <?php foreach ($navItems as $item): ?>
          <?php
            $classAttr = $item['class'] !== '' ? ' class="' . Security::e($item['class']) . '"' : '';
            $current = ($navRoute === $item['key']) ? ' aria-current="page"' : '';
          ?>
          <li><a<?= $classAttr ?> href="<?= $item['href'] ?>"<?= $current ?>><?= Security::e($item['label']) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </nav>
  </header>

  <main id="contenu" tabindex="-1">
<?= $content ?>
  </main>

  <footer class="site-footer">
    <div class="container site-footer__inner">
      <div class="site-footer__brand">
        <a class="logo-brand logo-brand--sm" href="/" aria-label="Flexarion — accueil">
          <picture>
            <source srcset="/assets/img/logo-flexarion.webp" type="image/webp">
            <img class="logo-img" src="/assets/img/logo-flexarion-sm.jpg" alt="Flexarion" width="168" height="45" loading="lazy" decoding="async">
          </picture>
        </a>
        <small>© <?= date('Y') ?> Flexarion — Tous droits réservés.</small>
      </div>
      <nav class="footer-nav" aria-label="Plan du site">
        <ul>
          <?php foreach ($navItems as $item): ?>
            <?php $current = ($navRoute === $item['key']) ? ' aria-current="page"' : ''; ?>
            <li><a href="<?= $item['href'] ?>"<?= $current ?>><?= Security::e($item['label']) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </nav>
      <ul class="socials">
        <li><a href="https://www.tiktok.com/@flexarion__studio" target="_blank" rel="noopener noreferrer" aria-label="TikTok (nouvel onglet)"><svg class="icon" aria-hidden="true"><use href="#i-tiktok"/></svg></a></li>
        <li><a href="https://www.youtube.com/@MysticalKnight-l9w" target="_blank" rel="noopener noreferrer" aria-label="YouTube (nouvel onglet)"><svg class="icon" aria-hidden="true"><use href="#i-youtube"/></svg></a></li>
        <li><a href="https://www.instagram.com/flexarion_studio/" target="_blank" rel="noopener noreferrer" aria-label="Instagram (nouvel onglet)"><svg class="icon" aria-hidden="true"><use href="#i-instagram"/></svg></a></li>
        <li><a href="https://www.twitch.tv/flexarion_studio/about" target="_blank" rel="noopener noreferrer" aria-label="Twitch (nouvel onglet)"><svg class="icon" aria-hidden="true"><use href="#i-twitch"/></svg></a></li>
      </ul>
    </div>
  </footer>

  <button class="to-top" type="button" aria-label="Revenir en haut de la page">
    <svg class="icon" aria-hidden="true"><use href="#i-arrow-up"/></svg>
  </button>
<?php
$bodyHtml = ob_get_clean();

preg_match_all('/href="#i-([a-z0-9-]+)"/', $bodyHtml, $matches);
$usedIcons = $matches[1] ?? [];
if ($activeRoute === 'contact') {
    $usedIcons = array_merge($usedIcons, ['circle-check', 'circle-alert']);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= Security::e($pageTitle) ?></title>
  <meta name="description" content="<?= Security::e($pageDescription) ?>">
  <meta name="keywords" content="<?= Security::e($pageKeywords) ?>">
  <meta name="robots" content="<?= Security::e($robotsMeta) ?>">
  <meta name="google-site-verification" content="7XLqY0Jd9aXP0d6MUeKYHNRb3oMgO7QJDVEXa4S5FDY">
  <link rel="canonical" href="<?= Security::e($canonicalUrl) ?>">
  <meta name="theme-color" content="#030000">
  <meta property="og:type" content="website">
  <meta property="og:locale" content="fr_FR">
  <meta property="og:site_name" content="Flexarion">
  <meta property="og:title" content="<?= Security::e($pageTitle) ?>">
  <meta property="og:description" content="<?= Security::e($pageDescription) ?>">
  <meta property="og:url" content="<?= Security::e($canonicalUrl) ?>">
  <meta property="og:image" content="<?= Security::e($origin) ?>/assets/img/logo-flexarion.jpg">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?= Security::e($pageTitle) ?>">
  <meta name="twitter:description" content="<?= Security::e($pageDescription) ?>">
  <meta name="twitter:image" content="<?= Security::e($origin) ?>/assets/img/logo-flexarion.jpg">
<?php
$schema = [
    '@context' => 'https://schema.org',
    '@type' => 'Organization',
    'name' => 'Flexarion',
    'description' => 'Flexarion, studio indépendant français de jeux vidéo RPG dark fantasy et de magie.',
    'url' => $origin . '/',
    'logo' => $origin . '/assets/img/logo-flexarion.webp',
    'founder' => [
        ['@type' => 'Person', 'name' => 'Thomas Serra'],
        ['@type' => 'Person', 'name' => 'Brandon Zea Baez'],
    ],
    'sameAs' => [
        'https://www.tiktok.com/@flexarion__studio',
        'https://www.youtube.com/@MysticalKnight-l9w',
        'https://www.instagram.com/flexarion_studio/',
        'https://www.twitch.tv/flexarion_studio/about',
    ],
    'address' => [
        '@type' => 'PostalAddress',
        'addressLocality' => 'Aix-en-Provence',
        'postalCode' => '13100',
        'addressCountry' => 'FR',
    ],
];
if ($activeRoute === 'jeu') {
    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'VideoGame',
        'name' => 'Mystical Knight',
        'author' => ['@type' => 'Organization', 'name' => 'Flexarion'],
        'genre' => ['Souls-like', 'RPG', 'Dark fantasy', 'Science-fiction'],
        'playMode' => ['SinglePlayer', 'CoOp', 'MultiPlayer'],
        'isAccessibleForFree' => true,
        'keywords' => 'Flexarion, RPG, Magie, RPG dark fantasy, jeu de magie, studio indépendant, Mystical Knight, souls-like',
        'inLanguage' => 'fr',
        'url' => $origin . '/jeu',
    ];
}
if ($activeRoute === 'wordle') {
    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'VideoGame',
        'name' => 'Wordle RPG — Flexarion',
        'description' => 'Wordle français sur le thème du RPG et de la magie : devinez le mot du jour de 5 lettres en 6 essais.',
        'author' => ['@type' => 'Organization', 'name' => 'Flexarion'],
        'genre' => ['Wordle', 'Jeu de mots', 'RPG', 'Magie'],
        'gamePlatform' => 'Navigateur web',
        'applicationCategory' => 'Game',
        'isAccessibleForFree' => true,
        'inLanguage' => 'fr',
        'keywords' => $pageKeywords,
        'url' => $origin . '/wordle',
    ];
}
?>
  <script type="application/ld+json" nonce="<?= Security::e($cspNonce) ?>"><?= json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
  <link rel="icon" href="/assets/img/favicon.svg" type="image/svg+xml">
  <link rel="preload" href="/assets/fonts/rajdhani-500-latin.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="preload" href="/assets/fonts/rajdhani-600-latin.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="preload" href="/assets/fonts/rajdhani-700-latin.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="preload" href="/assets/fonts/cinzel-latin.woff2" as="font" type="font/woff2" crossorigin>
  <style nonce="<?= Security::e($cspNonce) ?>"><?= file_get_contents(__DIR__ . '/../assets/css/style.css') ?></style>
  <script nonce="<?= Security::e($cspNonce) ?>">document.documentElement.classList.add("js")</script>
  <script src="/assets/js/main.js" defer></script>
</head>
<body>
  <?= render_svg_sprite($usedIcons) ?>
<?= $bodyHtml ?>
</body>
</html>
