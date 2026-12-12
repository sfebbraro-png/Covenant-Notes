<?php
// Only the form needs a session and a per-reader token.
$signup = isset($_GET['signup']) || isset($_GET['sub_error']) || isset($_GET['subscribed']);
if ($signup) {
    require __DIR__.'/lib/bootstrap.php';
    header('Cache-Control: private, no-store');
    header('X-Robots-Tag: noindex');
} else {
    date_default_timezone_set('America/New_York');
    require __DIR__.'/lib/db.php';
    require __DIR__.'/lib/helpers.php';
    header('Cache-Control: public, max-age=0, s-maxage=300, stale-while-revalidate=60');
}
$posts=db()->query("SELECT slug,title,category,scripture,excerpt,published_at FROM posts WHERE status='published' ORDER BY published_at DESC,id DESC")->fetchAll();
$current=array_shift($posts);
if ($current) {
    $stmt=db()->prepare('SELECT body FROM posts WHERE slug=?');
    $stmt->execute([$current['slug']]);
    $minutes=reading_time_minutes($stmt->fetchColumn());
}
$books='https://www.amazon.com/stores/author/B0HJ7L22ZV/allbooks';
?>
<!doctype html>
<html lang="en">
<head>
<?php require __DIR__ . '/lib/google-analytics.php'; ?>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<?php
$home_seo_title = trim(setting('home_seo_title'));
$home_title = $home_seo_title !== '' ? $home_seo_title : setting('site_title') . ' | Essays & Devotionals';
?>
<title><?= e($home_title) ?></title>
<meta name="description" content="<?= e(setting('meta_description')) ?>">
<link rel="canonical" href="<?= e(site_url('/')) ?>">
<meta property="og:type" content="website">
<meta property="og:site_name" content="<?= e(setting('site_title')) ?>">
<meta property="og:title" content="<?= e($home_title) ?>">
<meta property="og:description" content="<?= e(setting('meta_description')) ?>">
<meta property="og:url" content="<?= e(site_url('/')) ?>">
<meta property="og:image" content="<?= e(site_url(asset_path('/assets/og.jpg'))) ?>">
<meta property="og:image:type" content="image/jpeg">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="<?= e(setting('site_title')) ?>">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= e($home_title) ?>">
<meta name="twitter:description" content="<?= e(setting('meta_description')) ?>">
<meta name="twitter:image" content="<?= e(site_url(asset_path('/assets/og.jpg'))) ?>">
<script type="application/ld+json"><?= json_encode(array(
    '@context' => 'https://schema.org',
    '@graph' => array(
        array(
            '@type' => 'WebSite',
            '@id' => site_url('/#website'),
            'url' => site_url('/'),
            'name' => setting('site_title'),
            'description' => setting('meta_description'),
            'publisher' => array('@id' => site_url('/#organization')),
            'author' => array('@id' => site_url('/about') . '#person'),
        ),
        array(
            '@type' => 'Person',
            '@id' => site_url('/about') . '#person',
            'name' => setting('author_name'),
            'url' => site_url('/about'),
            'image' => site_url(asset_path('/assets/steve-febbraro.jpg')),
            'sameAs' => array_values(array_filter(array(setting('substack_url'), 'https://www.amazon.com/stores/author/B0HJ7L22ZV/allbooks'))),
        ),
        array(
            '@type' => 'Organization',
            '@id' => site_url('/#organization'),
            'name' => setting('site_title'),
            'url' => site_url('/'),
            'logo' => array(
                '@type' => 'ImageObject',
                'url' => site_url(asset_path('/assets/covenant-blog-logo.png')),
            ),
            'sameAs' => array_values(array_filter(array(setting('substack_url')))),
        ),
    ),
), JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?></script>
<link rel="alternate" type="application/rss+xml" title="<?= e(setting('site_title')) ?>" href="/feed.php">
<link rel="stylesheet" href="<?= e(asset_path('/assets/valley.css')) ?>">
<link rel="icon" href="/favicon.ico" sizes="any">
<link rel="icon" type="image/png" sizes="192x192" href="/assets/favicon-192.png">
<link rel="icon" type="image/png" sizes="512x512" href="/assets/favicon-512.png">
<link rel="apple-touch-icon" sizes="180x180" href="/assets/apple-touch-icon.png">
</head>
<body id="top">
<a class="skip" href="#devotional">Skip to writing</a>
<svg width="0" height="0" style="position:absolute" aria-hidden="true"><defs>
<symbol id="book" viewBox="0 0 54 46">
<g fill="none" stroke="currentColor" stroke-width="1.9" stroke-linejoin="round" stroke-linecap="round">
<path d="M27 39Q18 31 6 32V12Q17 12 27 21Q37 12 48 12V32Q36 31 27 39V21M2 17V37Q15 35 27 42Q39 35 52 37V17"/>
<path d="M27 2V16M21 7H33" stroke="#a87431" stroke-width="2.6"/></g></symbol>
<symbol id="arrow" viewBox="0 0 24 24"><path d="M2 12h19m-7-7 7 7-7 7" fill="none" stroke="currentColor" stroke-width="1.6"/></symbol>
</defs></svg>
<header><nav class="wrap" aria-label="Main">
<a class="brand" href="#top"><svg aria-hidden="true"><use href="#book"/></svg>The Covenant Blog</a>
<div id="links"><a href="#devotional">Latest</a><a href="#archive">Archive</a><a href="#books">Books</a><a href="#about">About Steve</a></div>
<a class="btn" href="#newsletter"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="m3 6 9 7 9-7"/></svg>Subscribe</a>
<button id="toggle" hidden aria-controls="links" aria-expanded="false" aria-label="Menu">☰</button>
</nav></header>
<main>
<section class="hero">
<img src="/assets/valley.webp" alt="" fetchpriority="high">
<div class="wrap">
<div class="label">By Steve Febbraro</div>
<h1>Reformed Devotionals<br><em>&amp; Christian Essays</em></h1>
<p>“The Bible is the school of the Holy Spirit.” <span>— John Calvin</span></p>
<div class="actions"><a class="btn" href="#devotional">Read the latest <svg><use href="#arrow"/></svg></a><a class="text" href="#archive">Browse the archive</a></div>
</div></section>
<div class="wrap feature" id="devotional">
<?php if ($current): ?>
<article>
<div class="label">Latest <?= e($current['category']) ?></div>
<h2><a href="<?= e(post_path($current['slug'])) ?>"><?= e($current['title']) ?></a></h2>
<div class="meta"><?= e(format_date($current['published_at'])) ?> &nbsp;·&nbsp; <?= $minutes ?> min read <?php if($current['scripture']): ?> &nbsp;·&nbsp; <strong><?= e($current['scripture']) ?></strong><?php endif ?></div>
<p><?= e($current['excerpt']) ?></p>
<a class="more" href="<?= e(post_path($current['slug'])) ?>">Continue reading <svg><use href="#arrow"/></svg></a>
</article>
<?php endif ?>
<aside id="about">
<div class="person"><img src="/assets/steve-febbraro.jpg" alt="Steve Febbraro" width="84" height="84"><div><div class="label">About the writer</div><h2>Steve Febbraro</h2></div></div>
<p>At forty, I read the entire Bible. I finished it and realized I still didn’t know God.</p>
<p>That discovery shapes what I write here and what I teach in Bible study in Virginia Beach.</p>
<a class="more" href="/about">More about me <svg><use href="#arrow"/></svg></a>
</aside></div>
<section id="archive" class="wrap block">
<div class="heading"><h2>From the archive</h2><div class="filters" hidden>
<button aria-pressed="true">All</button><button aria-pressed="false">Devotionals</button><button aria-pressed="false">Essays</button></div></div>
<?php foreach($posts as $post): ?>
<a class="row" data-type="<?= strtolower($post['category'])==='essay'?'Essays':'Devotionals' ?>" href="<?= e(post_path($post['slug'])) ?>">
<span class="meta"><?= e(format_date($post['published_at'])) ?></span>
<span><?= e($post['title']) ?></span><svg><use href="#arrow"/></svg></a>
<?php endforeach ?>
<p id="empty" hidden>No entries in this category yet.</p>
<button hidden class="more" id="expand">Show all writing ↓</button>
</section>
<section id="books"><div class="wrap shelf"><div>
<div class="label">Books by Steve</div><h2>Eight books on the Christian life</h2>
<p>Explore my books on 1 Peter, Psalm 23, and the Christian life. <em>The Lord Is My Shepherd</em> is free as an ebook.</p>
<a class="more" href="<?= $books ?>">See all eight on Amazon ↗</a></div>
<a class="covers" href="<?= $books ?>">
<?php foreach(['eight-essays'=>'Eight Essays on the Christian Life','1-peter'=>'1 Peter, Living Stones, Living Hope','fear-final-word'=>'Fear Didn’t Get the Final Word','the-bible-is-upside-down'=>'The Bible Is Upside Down'] as $file=>$title): ?>
<img loading="lazy" src="/assets/valley-<?= $file ?>.webp" alt="<?= e($title) ?>">
<?php endforeach ?>
</a></div></section>
<section id="newsletter"><div class="wrap" id="subscribe">
<h2>Letters from Steve</h2>
<?php if(isset($_GET['subscribed'])): ?><p>Thank you for subscribing.</p>
<?php else: ?>
<p>Receive new devotionals and essays by email.</p>
<?php if($signup): ?>
<?php if(isset($_GET['sub_error'])): ?><p role="alert">Please enter a valid email address.</p><?php endif ?>
<form method="post" action="/subscribe.php"><?= newsletter_fields() ?>
<input type="email" name="email" required autocomplete="email" placeholder="Your email address" aria-label="Your email address">
<button class="btn">Subscribe</button></form>
<?php else: ?><a class="btn" href="/?signup=1#subscribe">Join the newsletter <svg><use href="#arrow"/></svg></a><?php endif ?>
<?php endif ?>
</div></section>
</main>
<footer class="wrap"><span>© <?= date('Y') ?> Steve Febbraro</span><a href="<?= e(setting('substack_url')) ?>">Substack ↗</a><a href="/feed.php">RSS</a><a href="#top">Back to top ↑</a></footer>
<script>
const menu=document.querySelector('#toggle'), links=document.querySelector('#links');
menu.hidden=false;
document.querySelector('nav').classList.add('ready');
function setMenu(open){
  links.classList.toggle('open',open);
  menu.setAttribute('aria-expanded',String(open));
}
menu.onclick=()=>setMenu(!links.classList.contains('open'));
links.onclick=()=>setMenu(false);
document.addEventListener('keydown',e=>{
 if(e.key==='Escape' && links.classList.contains('open')){setMenu(false);menu.focus()}
});
const filters=document.querySelector('.filters'), rows=[...document.querySelectorAll('.row')], expand=document.querySelector('#expand');
function showRows(filter,all=false){
 let count=0;
 for(const row of rows){
   const match=filter==='All'||row.dataset.type===filter;
   if(match) count++;
   row.hidden=!match||(!all && count>5);
 }
 document.querySelector('#empty').hidden=count!==0;
 expand.hidden=count<=5;
 expand.textContent=all?'Show fewer ↑':'Show all ('+count+') ↓';
 expand.onclick=()=>{showRows(filter,!all); if(all) filters.querySelector('[aria-pressed=true]').focus()};
}
filters.hidden=false;
for(const button of filters.children) button.onclick=()=>{
 for(const other of filters.children) other.setAttribute('aria-pressed',String(button===other));
 showRows(button.textContent);
};
showRows('All');
</script>
</body></html>
