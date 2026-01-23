<?php
// Pull the newest published blog post for the hero highlight
$latestPost = site()->index()
    ->listed()
    ->filterBy('template', 'blog-post')
    ->sortBy('date', 'desc', 'modified', 'desc')
    ->first();

$latestExcerpt = $latestPost ? $latestPost->excerpt()->or($latestPost->text()->excerpt(140)) : null;
?>

<section class="hero-container">
    <div class="hero-content">

    <div class="hero-left">
            <h2 class="search-title">Your Gateway to Eritrean Information</h2>
            
            <!-- Search Form -->
            <form class="search-form" action="<?= site()->url() ?>/search" method="GET">
                <input type="text" class="search-input" id="search-input" name="q" placeholder="Search Habereta..." value="<?= get('q') ?>">
                <button type="submit" class="search-button">Search</button>
            </form>
            
            <!-- Popular Searches -->
            <div class="popular-searches">
                <span class="popular-label">Popular searches:</span>
                <span class="search-tag" onclick="populateSearch('Health Services')">Health Services</span>
                <span class="search-tag" onclick="populateSearch('Tour Packages')">Tour Packages</span>
                <span class="search-tag" onclick="populateSearch('Car Rentals')">Car Rentals</span>
                <span class="search-tag" onclick="populateSearch('Flight Information')">Flight Information</span>
            </div>
        </div>
        
        <!-- Right Section - Info -->
        <div class="hero-right">
            <!-- <div class="info-item">
                <h3 class="info-title">Welcome to Habereta</h3>
                <p class="info-text">
                    Your comprehensive resource for Eritrean information including government services, tourism, business opportunities, and community resources.
                </p>
                <a href="<?= site()->url() ?>/about" class="info-link">Learn more</a>
            </div> -->

            <?php if ($latestPost): ?>
            <div class="info-item">
                <h3 class="info-title">Latest on Habereta</h3>
                <!-- <p class="info-text">
                    <a href="<?= $latestPost->url() ?>" class="info-link" style="padding: 0;">
                        <?= $latestPost->title() ?>
                    </a>
                </p> -->
                <?php if ($latestExcerpt): ?>
                <p class="info-text"><?= $latestExcerpt ?></p>
                <?php endif; ?>
                <a href="<?= $latestPost->url() ?>" class="info-link">Read full post</a>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

