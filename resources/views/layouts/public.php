<?php
$settings = $settings ?? \App\Models\Setting::get();
$locale = \App\Core\Lang::locale();
$orgName = $settings['org_name'] ?: __('common.app_name');

$metaTitle = $metaTitle ?? ($title ?? __('common.app_name')) . ' · ' . $orgName;
$metaDescription = $metaDescription ?? __('public.tagline');
$metaImage = $metaImage ?? (!empty($settings['logo_path']) ? full_upload_url($settings['logo_path']) : '');
$metaType = $metaType ?? 'website';
$metaUrl = current_url();
?><!doctype html>
<html lang="<?= e($locale) ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#FFF8E8">
<title><?= e($title ?? __('common.app_name')) ?> · <?= e($orgName) ?></title>
<meta name="description" content="<?= e($metaDescription) ?>">

<meta property="og:site_name" content="<?= e($orgName) ?>">
<meta property="og:type" content="<?= e($metaType) ?>">
<meta property="og:title" content="<?= e($metaTitle) ?>">
<meta property="og:description" content="<?= e($metaDescription) ?>">
<meta property="og:url" content="<?= e($metaUrl) ?>">
<?php if ($metaImage): ?><meta property="og:image" content="<?= e($metaImage) ?>"><?php endif; ?>
<meta name="twitter:card" content="<?= $metaImage ? 'summary_large_image' : 'summary' ?>">
<meta name="twitter:title" content="<?= e($metaTitle) ?>">
<meta name="twitter:description" content="<?= e($metaDescription) ?>">
<?php if ($metaImage): ?><meta name="twitter:image" content="<?= e($metaImage) ?>"><?php endif; ?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Noto+Sans+Thai:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= asset('css/design-system.css') ?>">
<link rel="stylesheet" href="<?= asset('css/public.css') ?>">
<script>document.documentElement.classList.add('js');</script>
<noscript><style>.public-nav-links{display:flex !important}.nav-toggle{display:none !important}</style></noscript>
</head>
<body>
<a class="skip-link" href="#main-content"><?= e(__('common.skip_to_content')) ?></a>
<?= partial('staging_banner') ?>
<nav class="public-nav">
  <div class="container nav-inner">
    <a href="<?= base_url('') ?>" class="public-brand">
      <?php if (!empty($settings['logo_path'])): ?>
        <img src="<?= upload_url($settings['logo_path']) ?>" alt="<?= e($settings['org_name']) ?>">
      <?php else: ?>
        <span class="brand-mark"><?= icon('store') ?></span>
      <?php endif; ?>
      <span><?= e($settings['org_name'] ?: __('common.app_name')) ?></span>
    </a>
    <button type="button" class="nav-toggle" id="navToggle" aria-controls="navLinks" aria-expanded="false" aria-label="<?= e(__('nav.menu')) ?>">
      <span></span><span></span><span></span>
    </button>
    <div class="public-nav-links" id="navLinks">
      <a href="<?= base_url('') ?>"><?= __('nav.home') ?></a>
      <?php $downloadCategories = \App\Models\DownloadCategory::allWithFiles(); ?>
      <?php if ($downloadCategories): ?>
        <div class="nav-dropdown">
          <button type="button" class="nav-dropdown-toggle" id="downloadsToggle" aria-controls="downloadsMenu" aria-expanded="false"><?= __('nav.downloads') ?> <span class="nav-dropdown-caret" aria-hidden="true">&#9662;</span></button>
          <div class="nav-dropdown-menu" id="downloadsMenu">
            <?php foreach ($downloadCategories as $downloadCategory): ?>
              <a href="<?= base_url('downloads/' . $downloadCategory['id']) ?>"><?= e($downloadCategory['name']) ?></a>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endif; ?>
      <a href="<?= base_url('my-booking') ?>"><?= __('nav.my_booking') ?></a>
      <a href="<?= base_url('contact') ?>"><?= __('nav.contact') ?></a>
      <div class="lang-switch">
        <a href="<?= base_url('lang/th') ?>" class="<?= $locale === 'th' ? 'is-active' : '' ?>">TH</a>
        <a href="<?= base_url('lang/en') ?>" class="<?= $locale === 'en' ? 'is-active' : '' ?>">EN</a>
      </div>
      <a href="<?= base_url('admin/login') ?>" class="text-muted"><?= __('nav.admin') ?></a>
    </div>
  </div>
</nav>

<main class="public-main" id="main-content" tabindex="-1">
  <div class="container">
    <?= partial('flash') ?>
    <?= $content ?>
  </div>
</main>

<?php if (!empty($mobileCta)): ?>
  <div class="mobile-cta" id="mobileCta" data-watch="<?= e($mobileCta['watch']) ?>" hidden>
    <a href="<?= e($mobileCta['url']) ?>" class="btn btn-primary btn-lg btn-block"><?= e($mobileCta['label']) ?></a>
  </div>
<?php endif; ?>

<?php
$footerLinks = [];
if (!empty($settings['website_url'])) {
    $footerLinks[] = ['icon' => 'globe', 'label' => __('settings.website_url'), 'url' => $settings['website_url']];
}
if (!empty($settings['facebook_url'])) {
    $footerLinks[] = ['icon' => 'facebook', 'label' => 'Facebook', 'url' => $settings['facebook_url']];
}
if (!empty($settings['line_oa_id'])) {
    $footerLinks[] = ['icon' => 'message-circle', 'label' => 'LINE', 'url' => 'https://line.me/R/ti/p/' . rawurlencode($settings['line_oa_id'])];
}
if (!empty($settings['youtube_url'])) {
    $footerLinks[] = ['icon' => 'youtube', 'label' => 'YouTube', 'url' => $settings['youtube_url']];
}
if (!empty($settings['google_maps_url'])) {
    $footerLinks[] = ['icon' => 'map-pin', 'label' => __('public.venue'), 'url' => $settings['google_maps_url']];
}
foreach (\App\Models\SocialLink::all() as $extraLink) {
    $footerLinks[] = ['icon' => 'link', 'label' => $extraLink['label'], 'url' => $extraLink['url']];
}
?>
<footer class="site-footer">
  <div class="container">
    <?php if (!empty($settings['org_address'])): ?><div class="mb-2"><?= e($settings['org_address']) ?></div><?php endif; ?>
    <?php if ($footerLinks): ?>
      <div class="footer-links">
        <?php foreach ($footerLinks as $fl): ?>
          <a href="<?= e($fl['url']) ?>" target="_blank" rel="noopener noreferrer"><?= icon($fl['icon']) ?> <?= e($fl['label']) ?></a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
    <div class="footer-links">
      <a href="<?= base_url('privacy') ?>">Privacy Policy</a>
      <a href="<?= base_url('terms') ?>">Terms of Use</a>
    </div>
    &copy; <?= date('Y') ?> <?= e($settings['org_name'] ?: __('common.app_name')) ?>
  </div>
</footer>

<div class="lightbox-overlay" id="lightbox" role="dialog" aria-modal="true" aria-labelledby="lightboxCaption" data-image-label="<?= e(__('public.gallery_title')) ?>" hidden>
  <button class="lightbox-close" type="button" aria-label="<?= e(__('common.close')) ?>">&times;</button>
  <button class="lightbox-share" type="button" aria-label="<?= e(__('public.share')) ?>" data-copied="<?= e(__('public.link_copied')) ?>">⤴ <?= __('public.share') ?></button>
  <button class="lightbox-nav lightbox-prev" type="button" aria-label="<?= e(__('common.prev')) ?>">&lsaquo;</button>
  <figure class="lightbox-figure">
    <div class="lightbox-stage"><img src="" alt="" draggable="false"></div>
    <figcaption class="lightbox-caption" id="lightboxCaption"></figcaption>
  </figure>
  <button class="lightbox-nav lightbox-next" type="button" aria-label="<?= e(__('common.next')) ?>">&rsaquo;</button>
  <div class="lightbox-thumbs" hidden></div>
</div>

<script src="<?= asset('js/app.js') ?>"></script>
<script src="<?= asset('js/public.js') ?>"></script>
</body>
</html>
