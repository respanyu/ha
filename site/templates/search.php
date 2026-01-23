<?php

use Kirby\Cms\Pages;

$query = trim(get('q', ''));
$results = new Pages();
$paginatedResults = new Pages();
$pagination = null;

if ($query !== '') {
    // Search through all blog posts
    $allPosts = site()->index()->filterBy('template', 'blog-post');
    $needle = mb_strtolower($query);

    $results = $allPosts->filter(function ($p) use ($needle) {
        $haystacks = [
            $p->title()->value(),
            $p->description()->value(),
            $p->excerpt()->value(),
            $p->text()->value(),
        ];

        $candidates = $p->parents()->filterBy('template', 'category');

        if ($p->category()->isNotEmpty() && ($selected = $p->category()->toPage())) {
            $candidates = $candidates->add($selected);
        }

        foreach ($candidates as $cat) {
            $haystacks[] = $cat->title()->value();
            $haystacks[] = $cat->slug();
        }

        foreach ($haystacks as $text) {
            if ($text !== null && stripos($text, $needle) !== false) {
                return true;
            }
        }

        return false;
    })->sortBy('date', 'desc', 'modified', 'desc');

    $paginatedResults = $results->paginate(5);
    $pagination = $paginatedResults->pagination();
}

$rootCategories = site()->children()->listed()->template('category');
$subCategories = $rootCategories->children()->listed()->template('category');

$baseSearchUrl = url('search');
$buildPageUrl = function ($pageNumber) use ($baseSearchUrl, $query) {
    return $baseSearchUrl . '?q=' . urlencode($query) . '&page=' . $pageNumber;
};
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= kirby()->session()->token() ?>">

    <title>Search Results<?= $query ? ' - ' . html($query) : '' ?> - Habereta</title>
    <meta name="description" content="Search results for: <?= html($query) ?>">

    <link rel="icon" type="image/png" href="https://habereta.com/images/logo.png">
    <link rel="apple-touch-icon" href="https://habereta.com/images/logo.png">

    <link rel="stylesheet" href="https://habereta.com/css/header.css">
    <link rel="stylesheet" href="https://habereta.com/css/content.css">
    <link rel="stylesheet" href="https://habereta.com/css/footer.css">
    
    <style>
    .pagination {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        align-items: center;
        margin: 16px 0 6px;
    }
    .pagination a {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 28px;
        padding: 6px 10px;
        border: 1px solid #d5d9e0;
        border-radius: 6px;
        background: #f8f9fb;
        color: #2a2f36;
        text-decoration: none;
        font-size: 12px;
        transition: all 0.15s ease;
    }
    .pagination a:hover {
        border-color: #2f6de0;
        color: #2f6de0;
    }
    .pagination a.active {
        background: #2f6de0;
        border-color: #2f6de0;
        color: #fff;
        font-weight: 600;
    }
    .pagination .ellipsis {
        padding: 0 6px;
        color: #9aa3af;
        font-size: 12px;
    }
    </style>

    <script src="https://habereta.com/js/script.js" defer></script>
</head>
<body>
    <?php snippet('header') ?>

    <!-- Hero Section -->
    <section class="hero-container">
        <div class="hero-content">
            <div class="hero-left">
                <h2 class="search-title">Search Results</h2>
                <form class="search-form" action="<?= url('search') ?>" method="GET">
                    <input type="text" class="search-input" id="search-input" name="q" placeholder="Search Habereta..." value="<?= html($query) ?>">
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
                        Your comprehensive resource for Eritrean information including government services, tourism, business opportunities, and community resources.
                    </p>
                    <a href="<?= site()->url() ?>" class="info-link">Learn more</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content - 3 Column Layout -->
    <div class="container">
        <div class="content-layout three-column">
            <!-- Left Sidebar -->
            <aside class="left-sidebar">
                <section class="sidebar-section">
                    <h2 class="sidebar-heading">Search Tips</h2>
                    <div class="sidebar-content">
                        <nav class="nav-list">
                            <?php if ($rootCategories->isNotEmpty()): ?>
                                <?php foreach ($rootCategories as $cat): ?>
                                    <div class="nav-item">
                                        <a href="<?= $cat->url() ?>" class="nav-link">Browse <?= $cat->title() ?></a>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="nav-item">
                                    <span class="nav-link" style="color:#999;">No categories available</span>
                                </div>
                            <?php endif; ?>
                            <div class="nav-item">
                                <a href="<?= site()->url() ?>" class="nav-link">Homepage</a>
                            </div>
                        </nav>
                    </div>
                </section>
            </aside>

            <!-- Main Content -->
            <main class="main-content-area">
                <section class="main-section">
                    <div class="main-content">
                        <div class="content-block">
                            <?php if ($query): ?>
                                <h2 class="block-title">Search results for "<?= html($query) ?>"</h2>
                                <p style="color: #666; margin-bottom: 20px;">Found <?= $results->count() ?> results</p>

                                <?php if ($paginatedResults->isNotEmpty()): ?>
                                    <?php foreach ($paginatedResults as $result): ?>
                                        <div class="post-entry">
                                            <h3 class="post-heading">
                                                <a href="<?= $result->url() ?>" class="post-title-link"><?= $result->title() ?></a>
                                            </h3>
                                            <div class="post-meta">
                                                <?php $category = $result->parent(); ?>
                                                <?php if ($category): ?>
                                                    <span class="post-category"><?= $category->title() ?></span>
                                                <?php endif; ?>
                                                <span class="post-date"><?= $result->date()->isNotEmpty() ? $result->date()->toDate('M j, Y') : date('M j, Y') ?></span>
                                            </div>
                                            <p class="post-excerpt">
                                                <?= $result->excerpt()->or($result->text()->excerpt(150)) ?>
                                            </p>
                                            <a href="<?= $result->url() ?>" class="read-more">Read more</a>
                                        </div>
                                    <?php endforeach; ?>

                                    <?php if ($pagination && $pagination->hasPages()): ?>
                                    <div class="pagination">
                                        <?php
                                        $totalPages = $pagination->pages();
                                        $currentPageNum = $pagination->page();
                                        $window = 1;
                                        $display = [];
                                        if ($totalPages >= 1) {
                                            $display[] = 1;
                                            $start = max(2, $currentPageNum - $window);
                                            $end = min($totalPages - 1, $currentPageNum + $window);
                                            if ($start > 2) {
                                                $display[] = '...';
                                            } else {
                                                for ($i = 2; $i < $start; $i++) { $display[] = $i; }
                                            }
                                            for ($i = $start; $i <= $end; $i++) {
                                                if ($i >= 2 && $i <= $totalPages - 1) { $display[] = $i; }
                                            }
                                            if ($end < $totalPages - 1) {
                                                $display[] = '...';
                                            } else {
                                                for ($i = $end + 1; $i < $totalPages; $i++) { $display[] = $i; }
                                            }
                                            if ($totalPages > 1) { $display[] = $totalPages; }
                                        }
                                        ?>
                                        <?php if ($pagination->hasPrevPage()): ?>
                                            <a class="prev" href="<?= $buildPageUrl($pagination->prevPage()) ?>">&laquo; Prev</a>
                                        <?php endif; ?>

                                        <?php foreach ($display as $item): ?>
                                            <?php if ($item === '...'): ?>
                                                <span class="ellipsis">&hellip;</span>
                                            <?php else: ?>
                                                <a href="<?= $buildPageUrl($item) ?>" class="<?= ($item === $currentPageNum) ? 'active' : '' ?>"><?= $item ?></a>
                                            <?php endif; ?>
                                        <?php endforeach; ?>

                                        <?php if ($pagination->hasNextPage()): ?>
                                            <a class="next" href="<?= $buildPageUrl($pagination->nextPage()) ?>">Next &raquo;</a>
                                        <?php endif; ?>
                                    </div>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <div style="padding: 40px 20px; text-align: center; background: #f8f9fa; border-radius: 4px;">
                                        <p style="font-size: 18px; color: #666; margin-bottom: 10px;">No results found for "<?= html($query) ?>"</p>
                                        <p style="font-size: 14px; color: #999;">Try different keywords or browse our categories from the sidebar.</p>
                                    </div>
                                <?php endif; ?>
                            <?php else: ?>
                                <h2 class="block-title">Search Habereta</h2>
                                <p style="color: #666; margin-bottom: 20px;">Enter a search term to find information across all categories.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </section>
            </main>

            <!-- Right Sidebar -->
            <aside class="right-sidebar">
                <section class="sidebar-section">
                    <h2 class="sidebar-heading">Popular Searches</h2>
                    <div class="sidebar-content">
                        <nav class="nav-list">
                            <?php if ($subCategories->isNotEmpty()): ?>
                                <?php foreach ($subCategories->sortBy('modified', 'desc')->limit(12) as $sub): ?>
                                    <div class="nav-item">
                                        <a href="<?= $sub->url() ?>" class="nav-link"><?= $sub->title() ?></a>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="nav-item">
                                    <a href="<?= url('search') ?>" class="nav-link">Search Site</a>
                                </div>
                            <?php endif; ?>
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

