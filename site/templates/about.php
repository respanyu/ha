<?php
$heroTitle = 'About Habereta';
$heroText = 'Learn more about Habereta, your comprehensive gateway to Eritrean information.';
$popularSearches = ['Visa Process', 'Tourist Sites', 'Latest News', 'Emergency Info'];

$quickLinks = [
    ['label' => 'Homepage', 'url' => site()->url()],
    ['label' => 'Contact Us', 'url' => site()->url() . '/contact'],
    ['label' => 'Privacy Policy', 'url' => site()->url() . '/privacy'],
    ['label' => 'Terms of Service', 'url' => site()->url() . '/terms'],
];

$exploreCategories = site()->children()->listed()->template('category');

$contentItems = [
    'intro' => "Habereta is your comprehensive online portal for Eritrean information, services, and resources. We bridge the gap between Eritrea and the world by providing easy access to essential information about government services, tourism opportunities, business ventures, and community connections.",
    'offer' => [
        'Government Services: Access information about ministries, public services, and official procedures',
        'Tourism & Travel: Discover Eritrea\'s attractions, travel guides, and cultural heritage sites',
        'Business & Investment: Explore business opportunities, directories, and investment information',
        'Immigration Services: Find visa information, residency requirements, and immigration procedures',
        'Community Resources: Connect with local groups, organizations, and community initiatives',
        'Events & Festivals: Stay updated on cultural events, festivals, and upcoming occasions',
    ],
    'vision' => 'We envision Habereta as the primary digital gateway to Eritrea, making information accessible to citizens, diaspora communities, tourists, investors, and anyone interested in learning about or connecting with Eritrea.',
    'why' => [
        'Comprehensive Coverage: All essential Eritrean information in one place',
        'User-Friendly Navigation: Easy-to-use interface with intuitive organization',
        'Regular Updates: Fresh, current information across all categories',
        'Reliable Resources: Accurate and verified information you can trust',
        'Accessible Design: Works seamlessly across all devices',
    ],
    'getStarted' => 'Browse our categories from the navigation menu above, use our search function to find specific information, or explore the latest updates on our homepage. Whether you\'re planning a visit, seeking business opportunities, or accessing government services, Habereta is here to help.',
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page->title() ?> - Habereta</title>
    <meta name="description" content="Learn more about Habereta, your comprehensive gateway to Eritrean information.">

    <link rel="icon" type="image/png" href="https://habereta.com/images/logo.png">
    <link rel="apple-touch-icon" href="https://habereta.com/images/logo.png">

    <link rel="stylesheet" href="https://habereta.com/css/header.css">
    <link rel="stylesheet" href="https://habereta.com/css/content.css">
    <link rel="stylesheet" href="https://habereta.com/css/footer.css">
</head>
<body>
    <?php snippet('header') ?>

    <section class="hero-container">
        <div class="hero-content">
            <div class="hero-left">
                <h2 class="search-title"><?= esc($heroTitle) ?></h2>
                <form class="search-form" action="<?= url('search') ?>" method="GET">
                    <input type="text" class="search-input" id="search-input" name="q" placeholder="Search Habereta..." value="<?= esc((string) get('q', '')) ?>">
                    <button type="submit" class="search-button">Search</button>
                </form>
                <div class="popular-searches">
                    <span class="popular-label">Popular searches:</span>
                    <?php foreach ($popularSearches as $item): ?>
                        <span class="search-tag" onclick="populateSearch('<?= esc($item, 'attr') ?>')"><?= esc($item) ?></span>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="hero-right">
                <div class="info-item">
                    <h3 class="info-title">Our Mission</h3>
                    <p class="info-text">Habereta serves as your comprehensive gateway to Eritrean information, connecting you with government services, tourism opportunities, business resources, and community connections.</p>
                    <a href="<?= site()->url() ?>/about" class="info-link">Explore More</a>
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
                            <?php foreach ($quickLinks as $link): ?>
                            <div class="nav-item"><a href="<?= esc($link['url']) ?>" class="nav-link"><?= esc($link['label']) ?></a></div>
                            <?php endforeach; ?>
                        </nav>
                    </div>
                </section>
            </aside>

            <main class="main-content-area">
                <section class="main-section">
                    <div class="main-content">
                        <div class="content-block">
                            <h2 class="block-title">Welcome to Habereta</h2>
                            <p style="margin-bottom: 20px; line-height: 1.6;">
                                <?= esc($contentItems['intro']) ?>
                            </p>

                            <h3 style="font-size: 20px; margin-top: 30px; margin-bottom: 15px; color: #2c5282;">What We Offer</h3>
                            <p style="margin-bottom: 15px; line-height: 1.6;">Our platform consolidates diverse information into one accessible location:</p>
                            <ul style="margin-bottom: 25px; line-height: 1.8; color: #4a5568;">
                                <?php foreach ($contentItems['offer'] as $item): ?>
                                <li><?= esc($item) ?></li>
                                <?php endforeach; ?>
                            </ul>

                            <h3 style="font-size: 20px; margin-top: 30px; margin-bottom: 15px; color: #2c5282;">Our Vision</h3>
                            <p style="margin-bottom: 20px; line-height: 1.6;">
                                <?= esc($contentItems['vision']) ?>
                            </p>

                            <h3 style="font-size: 20px; margin-top: 30px; margin-bottom: 15px; color: #2c5282;">Why Choose Habereta</h3>
                            <p style="margin-bottom: 15px; line-height: 1.6;">Habereta stands out by offering:</p>
                            <ul style="margin-bottom: 25px; line-height: 1.8; color: #4a5568;">
                                <?php foreach ($contentItems['why'] as $item): ?>
                                <li><?= esc($item) ?></li>
                                <?php endforeach; ?>
                            </ul>

                            <h3 style="font-size: 20px; margin-top: 30px; margin-bottom: 15px; color: #2c5282;">Get Started</h3>
                            <p style="margin-bottom: 20px; line-height: 1.6;">
                                <?= esc($contentItems['getStarted']) ?>
                            </p>

                            <div style="background: #f7fafc; padding: 20px; border-radius: 4px; margin-top: 30px;">
                                <p style="margin: 0; color: #2d3748; line-height: 1.6;">
                                    <strong>Contact Us:</strong> Have questions or suggestions? We're here to help.
                                    Visit our <a href="<?= site()->url() ?>/contact" style="color: #2563eb; text-decoration: none;">contact page</a> to get in touch with our team.
                                </p>
                            </div>
                        </div>
                    </div>
                </section>
            </main>

            <aside class="right-sidebar">
                <section class="sidebar-section">
                    <h2 class="sidebar-heading">Explore Categories</h2>
                    <div class="sidebar-content">
                        <nav class="nav-list">
                            <?php if ($exploreCategories->isNotEmpty()): ?>
                                <?php foreach ($exploreCategories as $cat): ?>
                                <div class="nav-item"><a href="<?= esc($cat->url()) ?>" class="nav-link"><?= esc($cat->title()) ?></a></div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="nav-item"><span class="nav-link" style="color: #888;">No categories yet</span></div>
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
