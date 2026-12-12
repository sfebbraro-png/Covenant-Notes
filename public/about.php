<?php
require_once __DIR__ . '/lib/bootstrap.php';

$author_name = setting('author_name', 'Steve Febbraro');
$about_url = site_url('/about');
$about_description = 'About ' . $author_name . ', a Reformed Christian writer publishing essays and devotionals on Scripture, church life, and Christian faith.';
$substack_url = setting('substack_url');
?>
<!doctype html>
<html lang="en">
<head>
<?php require __DIR__ . '/lib/google-analytics.php'; ?>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>About <?= e($author_name) ?> | <?= e(setting('site_title')) ?></title>
<meta name="description" content="<?= e($about_description) ?>">
<link rel="canonical" href="<?= e($about_url) ?>">
<meta property="og:type" content="profile">
<meta property="og:site_name" content="<?= e(setting('site_title')) ?>">
<meta property="og:title" content="About <?= e($author_name) ?>">
<meta property="og:description" content="<?= e($about_description) ?>">
<meta property="og:url" content="<?= e($about_url) ?>">
<meta property="og:image" content="<?= e(site_url(asset_path('/assets/og.jpg'))) ?>">
<meta property="og:image:type" content="image/jpeg">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="About <?= e($author_name) ?>">
<meta name="twitter:description" content="<?= e($about_description) ?>">
<meta name="twitter:image" content="<?= e(site_url(asset_path('/assets/og.jpg'))) ?>">
<script type="application/ld+json"><?= json_encode(array(
    '@context' => 'https://schema.org',
    '@type' => 'Person',
    '@id' => $about_url . '#person',
    'name' => $author_name,
    'url' => $about_url,
    'description' => $about_description,
    'image' => site_url(asset_path('/assets/steve-febbraro.jpg')),
    'sameAs' => array_values(array_filter(array($substack_url, 'https://www.amazon.com/stores/author/B0HJ7L22ZV/allbooks'))),
), JSON_UNESCAPED_SLASHES) ?></script>
<link rel="alternate" type="application/rss+xml" title="<?= e(setting('site_title')) ?>" href="/feed.php">
<link rel="stylesheet" href="<?= e(asset_path('/assets/site.css')) ?>">
<link rel="icon" href="/favicon.ico" sizes="any">
<link rel="icon" type="image/png" sizes="192x192" href="/assets/favicon-192.png">
<link rel="icon" type="image/png" sizes="512x512" href="/assets/favicon-512.png">
<link rel="apple-touch-icon" sizes="180x180" href="/assets/apple-touch-icon.png">
</head>
<body class="approved-design approved-reading-page">
<header class="approved-header approved-reading-header">
  <nav class="approved-nav shell" aria-label="Main navigation">
    <a class="approved-brand" href="/" aria-label="<?= e(setting('site_title')) ?> home">
      <span class="approved-brand-mark" aria-hidden="true">C</span>
      <span><strong><?= e(setting('site_title')) ?></strong><small>Devotions &amp; essays by <?= e($author_name) ?></small></span>
    </a>
    <div class="approved-nav-links">
      <a href="/#devotional">Devotions / Essays</a><a href="/#archive">Archive</a><a href="/about" aria-current="page">About</a><a href="/#newsletter">Newsletter</a>
    </div>
  </nav>
</header>

<main>
  <article class="approved-author-page shell-narrow">
    <p class="approved-eyebrow">About the writer</p>
    <h1><?= e($author_name) ?></h1>
    <p class="approved-author-lede">Reformed Christian essays and devotionals for readers who want to bring ordinary life under the searching light of Scripture.</p>
    <figure style="margin:36px 0 6px">
      <img src="<?= e(asset_path('/assets/steve-febbraro.jpg')) ?>" alt="Portrait of <?= e($author_name) ?>" width="600" height="600" style="display:block;width:min(260px,72vw);height:auto;border-radius:18px;box-shadow:0 18px 45px rgba(16,37,64,.16)">
    </figure>
    <div class="approved-reading-rule"><span>&#10022;</span></div>
    <div class="approved-author-body"><?= render_body(setting('about_body')) ?></div>
    <section class="approved-books approved-books-about">
      <p class="approved-eyebrow">Books by Steve</p>
      <h2 class="approved-books-title">Eight books on the Christian life</h2>
      <div class="approved-books-grid">
        <img src="<?= e(asset_path('/assets/book-eight-essays.jpg')) ?>" alt="Cover of Eight Essays on the Christian Life by Steve Febbraro" loading="lazy">
        <img src="<?= e(asset_path('/assets/book-1-peter.jpg')) ?>" alt="Cover of 1 Peter: Living Stones, Living Hope by Steve Febbraro" loading="lazy">
        <img src="<?= e(asset_path('/assets/book-fear-final-word.jpg')) ?>" alt="Cover of Fear Didn't Get the Final Word by Steve Febbraro" loading="lazy">
        <img src="<?= e(asset_path('/assets/book-the-bible-is-upside-down.jpg')) ?>" alt="Cover of The Bible Is Upside Down by Steve Febbraro" loading="lazy">
      </div>
      <p class="approved-books-text">Steve Febbraro is the author of eight books on the Christian life, including Eight Essays on the Christian Life and The Lord Is My Shepherd, free in ebook.</p>
      <a class="approved-books-button" href="https://www.amazon.com/stores/author/B0HJ7L22ZV/allbooks" target="_blank" rel="noopener">See all 8 books on Amazon</a>
    </section>
    <?php if ($substack_url !== ''): ?>
    <p><a class="approved-text-link" href="<?= e($substack_url) ?>" target="_blank" rel="noopener">Read Steve&rsquo;s Substack <span aria-hidden="true">&#8599;</span></a></p>
    <?php endif; ?>
    <p><a class="approved-text-link" href="/">&larr; Back to the homepage</a></p>
  </article>

  <section class="approved-newsletter approved-reading-newsletter" id="newsletter">
    <div class="shell approved-newsletter-inner">
      <p class="approved-eyebrow">A devotional in your inbox</p>
      <h2><?= e(setting('newsletter_heading')) ?></h2>
      <form class="approved-newsletter-form" method="post" action="/subscribe.php">
        <?= newsletter_fields() ?><label class="approved-newsletter-label" for="newsletter-email">Email address</label><input id="newsletter-email" type="email" name="email" required placeholder="Your email address" aria-label="Email address"><button type="submit">Join the newsletter</button>
      </form>
    </div>
  </section>
</main>
</body>
</html>
