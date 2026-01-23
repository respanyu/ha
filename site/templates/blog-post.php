<?php
$category = $page->parent();
$categoryName = $category?->title()->value() ?? 'Uncategorized';
$encodedUrl = rawurlencode($page->url());
$encodedTitle = rawurlencode($page->title());
$displayDate = $page->date()->isNotEmpty() ? $page->date()->toDate('M j, Y') : date('M j, Y');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= $kirby->session()->token() ?>">

    <title><?= $page->title() ?> - Habereta</title>
    <meta name="description" content="<?= $page->description()->or($page->excerpt()->or($page->text()->excerpt(160))) ?>">

    <link rel="icon" type="image/png" href="https://habereta.com/images/logo.png">
    <link rel="apple-touch-icon" href="https://habereta.com/images/logo.png">

    <link rel="stylesheet" href="https://habereta.com/css/header.css">
    <link rel="stylesheet" href="https://habereta.com/css/content.css">
    <link rel="stylesheet" href="https://habereta.com/css/footer.css">
    
    <script src="https://habereta.com/js/script.js" defer></script>
</head>
<body>
    <?php snippet('header') ?>

    <!-- Hero Section -->
    <section class="hero-container">
        <div class="hero-content">
            <div class="hero-left">
                <h2 class="search-title">Your Gateway to Eritrean Information</h2>
                <form class="search-form" action="<?= url('search') ?>" method="GET">
                    <input type="text" class="search-input" id="search-input" name="q" placeholder="Search Habereta..." value="">
                    <button type="submit" class="search-button">Search</button>
                </form>
                <div class="popular-searches">
                    <span class="popular-label">Popular searches:</span>
                    <span class="search-tag" onclick="populateSearch('Visa Process')">Visa Process</span>
                    <span class="search-tag" onclick="populateSearch('Tourist Sites')">Tourist Sites</span>
                    <span class="search-tag" onclick="populateSearch('Latest News')">Latest News</span>
                    <span class="search-tag" onclick="populateSearch('Emergency Info')">Emergency Info</span>
                </div>
            </div>
            <div class="hero-right">
                <div class="info-item">
                    <h3 class="info-title">Welcome to Habereta</h3>
                    <p class="info-text">
                        Discover comprehensive information about Eritrea. From tourism destinations to government services, find everything you need in one place.
                    </p>
                    <a href="<?= site()->url() ?>/about" class="info-link">Learn more about us</a>
                </div>
            </div>
        </div>
    </section>

    <div class="container">
        <div class="content-layout three-column">
            <aside class="left-sidebar">
                <section class="sidebar-section">
                    <h2 class="sidebar-heading">Quick Links</h2>
                    <div class="sidebar-content">
                        <nav class="nav-list">
                            <?php if ($category): ?>
                                <div class="nav-item">
                                    <a href="<?= $category->url() ?>" class="nav-link">Back to <?= $categoryName ?></a>
                                </div>
                            <?php endif; ?>
                            <div class="nav-item">
                                <a href="<?= site()->url() ?>" class="nav-link">Homepage</a>
                            </div>
                            <div class="nav-item">
                                <a href="<?= url('search') ?>" class="nav-link">Search</a>
                            </div>
                        </nav>
                    </div>
                </section>
            </aside>

            <main class="main-content-area">
                <article class="main-section">
                    <div class="main-content">
                        <div class="record-detail">
                            <div class="record-header" style="border-bottom: 2px solid #e0e0e0; padding-bottom: 20px; margin-bottom: 30px;">
                                <h1 class="record-title" style="font-size: 32px; margin-bottom: 20px;"><?= $page->title() ?></h1>
                                <div class="record-meta">
                                    <span class="record-type"><?= $categoryName ?></span>
                                    <span class="record-date"><?= $displayDate ?></span>
                                </div>
                            </div>

                            <div class="record-content">
                                <?= $page->text()->kirbytext() ?>
                            </div>

                            <div class="article-share">
                                <span class="share-label">Share:</span>
                                <div class="share-buttons">
                                    <a href="https://api.whatsapp.com/send?text=<?= $encodedTitle ?>+-+<?= $encodedUrl ?>" target="_blank" rel="noopener" class="share-icon share-whatsapp" aria-label="Share on WhatsApp">
                                        <img src="https://cdn.simpleicons.org/whatsapp/25D366" alt="WhatsApp">
                                    </a>
                                    <a href="https://t.me/share/url?url=<?= $encodedUrl ?>&text=<?= $encodedTitle ?>" target="_blank" rel="noopener" class="share-icon share-telegram" aria-label="Share on Telegram">
                                        <img src="https://cdn.simpleicons.org/telegram/26A5E4" alt="Telegram">
                                    </a>
                                    <a href="https://www.facebook.com/sharer/sharer.php?u=<?= $encodedUrl ?>" target="_blank" rel="noopener" class="share-icon share-facebook" aria-label="Share on Facebook">
                                        <img src="https://cdn.simpleicons.org/facebook/1877F2" alt="Facebook">
                                    </a>
                                    <a href="https://twitter.com/intent/tweet?url=<?= $encodedUrl ?>&text=<?= $encodedTitle ?>" target="_blank" rel="noopener" class="share-icon share-twitter" aria-label="Share on Twitter">
                                        <img src="https://cdn.simpleicons.org/x/000000" alt="Twitter">
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </article>
            </main>

            <aside class="right-sidebar">
                <section class="sidebar-section">
                    <h2 class="sidebar-heading">Related Topics</h2>
                    <div class="sidebar-content">
                        <nav class="nav-list">
                            <?php if ($category): ?>
                                <div class="nav-item">
                                    <a href="<?= $category->url() ?>" class="nav-link">More from <?= $categoryName ?></a>
                                </div>
                            <?php endif; ?>
                            <div class="nav-item">
                                <a href="<?= site()->url() ?>" class="nav-link">Browse Categories</a>
                            </div>
                            <div class="nav-item">
                                <a href="<?= url('search') ?>" class="nav-link">Search Site</a>
                            </div>
                        </nav>
                    </div>
                </section>
            </aside>
        </div>
    </div>

    <?php snippet('footer') ?>

    <script>
    function populateSearch(text) {
        var el = document.getElementById('search-input');
        if (el) {
            el.value = text;
            el.focus();
        }
    }
    </script>

</body>
</html>

