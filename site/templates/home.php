<?php
$recentPosts = site()
    ->index()
    ->filterBy('template', 'blog-post')
    ->sortBy('date', 'desc', 'modified', 'desc');

$paginatedPosts = $recentPosts->paginate(5);
$pagination = $paginatedPosts->pagination();

$latestPost = $paginatedPosts->first();
$listPosts = $paginatedPosts->offset(1);

$relatedPosts = $paginatedPosts;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to Habereta</title>
    <meta name="description" content="<?= $page->description()->or('Your Gateway to Eritrean Information') ?>">

    <link rel="icon" type="image/png" href="https://habereta.com/images/logo.png">
    <link rel="apple-touch-icon" href="https://habereta.com/images/logo.png">

    <link rel="stylesheet" href="https://habereta.com/css/header.css">
    <link rel="stylesheet" href="https://habereta.com/css/content.css">
    <link rel="stylesheet" href="https://habereta.com/css/footer.css">
    <style>
.post-entry {
    max-width: 500px;
}
.post-heading {
    margin: 0 0 6px 0;
}
.post-title-link {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    text-overflow: ellipsis;
}
.post-meta {
    display: flex;
    gap: 10px;
    align-items: center;
    margin-bottom: 6px;
}
.post-excerpt {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    text-overflow: ellipsis;
}
.weather-widget {
    display: flex;
    flex-direction: column;
    gap: 0;
}

.weather-item {
    padding: 6px 0;
    border-bottom: 1px solid #eaedf2;
}

.weather-item:first-child {
    padding-top: 0;
}

.weather-item:last-child {
    border-bottom: none;
    padding-bottom: 0;
}

.weather-info {
    display: flex;
    align-items: flex-start;
    gap: 8px;
}

.weather-icon {
    font-size: 18px;
    line-height: 1;
}

.weather-details {
    flex: 1;
}

.weather-city-temp {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2px;
}

.weather-city {
    font-weight: 600;
    color: #333;
    font-size: 13px;
}

.weather-temp {
    font-size: 14px;
    font-weight: 600;
    color: #2971d6;
}

.weather-desc {
    font-size: 11px;
    color: #666;
    line-height: 1.2;
}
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
</head>
<body>
    <?php snippet('header') ?>
    
    <?php snippet('hero') ?>

    <!-- Main Content - 3 Column Layout -->
    <div class="container">
        <div class="content-layout three-column">
            <aside class="left-sidebar">
                <section class="sidebar-section">
                    <h2 class="sidebar-heading">Category Navigation</h2>
                    <div class="sidebar-content">
                        <nav class="nav-list">
                            <?php
                            $recentSubcategories = site()->index()
                                ->listed()
                                ->filterBy('template', 'category')
                                ->filter(function ($p) {
                                    return $p->parent() && $p->parent()->template()->name() === 'category';
                                })
                                ->sortBy('modified', 'desc')
                                ->limit(5);
                            ?>
                            <?php if ($recentSubcategories->isNotEmpty()): ?>
                                <?php foreach ($recentSubcategories as $sub): ?>
                                <div class="nav-item">
                                    <a href="<?= $sub->url() ?>" class="nav-link"><?= $sub->title() ?></a>
                                </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="nav-item">
                                    <span class="nav-link" style="color: #888;">No subcategories yet</span>
                                </div>
                            <?php endif; ?>
                        </nav>
                    </div>
                </section>
            </aside>

            <!-- Main Content -->
            <main class="main-content-area">
                <section class="main-section">
                    <div class="main-content">
                        <div class="content-block">
                            <h2 class="block-title">Latest Updates</h2>

                            <?php if ($latestPost): ?>
                            <div class="post-entry">
                                <h3 class="post-heading"><a href="<?= $latestPost->url() ?>" class="post-title-link"><?= $latestPost->title() ?></a></h3>
                                <div class="post-meta">
                                    <span class="post-category"><?= ($latestPost->parent() ? $latestPost->parent()->title() : 'Uncategorized') ?></span>
                                    <span class="post-date"><?= $latestPost->date()->isNotEmpty() ? $latestPost->date()->toDate('M j, Y') : date('M j, Y') ?></span>
                                </div>
                                <p class="post-excerpt">
                                    <?= $latestPost->excerpt()->or($latestPost->text()->excerpt(120)) ?>
                                </p>
                                <a href="<?= $latestPost->url() ?>" class="read-more">Read more</a>
                            </div>
                            <?php endif; ?>

                            <?php if ($listPosts->isNotEmpty()): ?>
                                <?php foreach ($listPosts as $post): ?>
                                <div class="post-entry">
                                    <h3 class="post-heading"><a href="<?= $post->url() ?>" class="post-title-link"><?= $post->title() ?></a></h3>
                                    <div class="post-meta">
                                         <span class="post-category"><?= ($post->parent() ? $post->parent()->title() : 'Uncategorized') ?></span>
                                        <span class="post-date"><?= $post->date()->isNotEmpty() ? $post->date()->toDate('M j, Y') : date('M j, Y') ?></span>
                                    </div>
                                    <p class="post-excerpt">
                                        <?= $post->excerpt()->or($post->text()->excerpt(110)) ?>
                                    </p>
                                    <a href="<?= $post->url() ?>" class="read-more">Read more</a>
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
                                        <a class="prev" href="<?= $pagination->prevPageUrl() ?>">&laquo; Prev</a>
                                    <?php endif; ?>
                                    <?php foreach ($display as $item): ?>
                                        <?php if ($item === '...'): ?>
                                            <span class="ellipsis">&hellip;</span>
                                        <?php else: ?>
                                            <a href="<?= $pagination->pageUrl($item) ?>" class="<?= ($item === $currentPageNum) ? 'active' : '' ?>"><?= $item ?></a>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                    <?php if ($pagination->hasNextPage()): ?>
                                        <a class="next" href="<?= $pagination->nextPageUrl() ?>">Next &raquo;</a>
                                    <?php endif; ?>
                                </div>
                                <?php endif; ?>
                            <?php else: ?>
                                <p>No blog posts found.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </section>
            </main>

            <!-- Right Sidebar -->
            <aside class="right-sidebar">
                <?php snippet('weather') ?>
                
                <section class="sidebar-section">
                    <h2 class="sidebar-heading">Quick Access</h2>
                    <div class="sidebar-content">
                        <nav class="nav-list">
                            <?php
                            $recentCategoriesTop = site()->children()
                                ->listed()
                                ->filterBy('template', 'category')
                                ->sortBy('modified', 'desc')
                                ->limit(5);
                            ?>
                            <?php if ($recentCategoriesTop->isNotEmpty()): ?>
                                <?php foreach ($recentCategoriesTop as $cat): ?>
                                <div class="nav-item">
                                    <a href="<?= $cat->url() ?>" class="nav-link"><?= $cat->title() ?></a>
                                </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="nav-item">
                                    <span class="nav-link" style="color: #888;">No categories yet</span>
                                </div>
                            <?php endif; ?>
                        </nav>
                    </div>
                </section>
            </aside>
        </div>
    </div>

    <?php snippet('footer') ?>
</body>
</html>

