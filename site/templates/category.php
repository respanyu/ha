<?php
$currentPage = $page;

$isSubcategory = $currentPage->parent()?->template()->name() === 'category';

$mainCategory = $isSubcategory ? $currentPage->parent() : $currentPage;

$postsCollection = $isSubcategory
    ? $currentPage->children()->filterBy('template', 'blog-post')->sortBy('date', 'desc')
    : $currentPage->index()->filterBy('template', 'blog-post')->sortBy('date', 'desc');

$latestPost = $postsCollection->first();

$perPage = 5;
$paginatedPosts = $postsCollection->paginate($perPage);
$pagination = $paginatedPosts->pagination();

$subcategories = $currentPage->children()->filterBy('template', 'category');

$rootCategory = $currentPage;
while ($rootCategory->parent() && $rootCategory->parent()->template() === 'category') {
    $rootCategory = $rootCategory->parent();
}

$allRootCategories = site()->children()->filterBy('template', 'category');

$recentPosts = $postsCollection->limit(5);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= $page->title() ?> - Habereta</title>
    <meta name="description" content="<?= $page->description()->or($page->title()) ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

     <link rel="icon" type="image/png" href="https://habereta.com/images/logo.png">
    <link rel="apple-touch-icon" href="https://habereta.com/images/logo.png">

    <link rel="stylesheet" href="https://habereta.com/css/header.css">
    <link rel="stylesheet" href="https://habereta.com/css/content.css">
    <link rel="stylesheet" href="https://habereta.com/css/footer.css">
    <style>
        .sidebar-section{
            padding-left:20px;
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

<div class="container">
    <div class="content-layout three-column">

        <aside class="left-sidebar">
            <section class="sidebar-section">
                <h2 class="sidebar-heading">Quick Links</h2>
                <nav class="nav-list">
                    <?php if ($isSubcategory && $mainCategory): ?>
                        <div class="nav-item">
                            <a href="<?= $mainCategory->url() ?>" class="nav-link">Back to <?= $mainCategory->title() ?></a>
                        </div>
                    <?php endif ?>
                    <div class="nav-item">
                        <a href="<?= site()->url() ?>" class="nav-link">Homepage</a>
                    </div>
                </nav>
            </section>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="main-content-area">
            <section class="main-section">
                <div class="main-content">
                    <div class="content-block">
                        <h2 class="block-title"><?= $currentPage->title() ?></h2>

                        <?php if ($postsCollection->isNotEmpty()): ?>
                            <?php foreach ($paginatedPosts as $post): ?>
                                <div class="post-entry">
                                    <h3 class="post-heading">
                                        <a href="<?= $post->url() ?>" class="post-title-link"><?= $post->title() ?></a>
                                    </h3>
                                    <div class="post-meta">
                                        <span class="post-category">
                                            <?= $post->parent()?->title() ?? 'Uncategorized' ?>
                                        </span>
                                        <span class="post-date"><?= $post->date()->toDate('M j, Y') ?></span>
                                    </div>
                                    <p class="post-excerpt">
                                        <?= $post->excerpt()->or($post->text()->excerpt(150)) ?>
                                    </p>
                                    <a href="<?= $post->url() ?>" class="read-more">Read more</a>
                                </div>
                            <?php endforeach ?>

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
                                    <?php endif ?>

                                    <?php foreach ($display as $item): ?>
                                        <?php if ($item === '...'): ?>
                                            <span class="ellipsis">&hellip;</span>
                                        <?php else: ?>
                                            <a href="<?= $pagination->pageUrl($item) ?>"
                                               class="<?= ($item === $currentPageNum) ? 'active' : '' ?>"><?= $item ?></a>
                                        <?php endif; ?>
                                    <?php endforeach ?>

                                    <?php if ($pagination->hasNextPage()): ?>
                                        <a class="next" href="<?= $pagination->nextPageUrl() ?>">Next &raquo;</a>
                                    <?php endif ?>
                                </div>
                            <?php endif ?>
                        <?php else: ?>
                            <p>No posts found in this category.</p>
                        <?php endif ?>
                    </div>
                </div>
            </section>
        </main>

        <!-- RIGHT SIDEBAR -->
        <aside class="right-sidebar">
            <?php if ($recentPosts->isNotEmpty()): ?>
                <section class="sidebar-section">
                    <h2 class="sidebar-heading">Recent Articles</h2>
                    <div class="sidebar-content">
                        <nav class="nav-list">
                            <?php foreach ($recentPosts as $recent): ?>
                                <div class="nav-item">
                                    <a href="<?= $recent->url() ?>" class="nav-link"><?= $recent->title() ?></a>
                                </div>
                            <?php endforeach ?>
                        </nav>
                    </div>
                </section>
            <?php endif ?>
        </aside>

    </div>
</div>

<?php snippet('footer') ?>

</body>
</html>
