<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page->title() ?> - Habereta</title>

     <link rel="icon" type="image/png" href="https://habereta.com/images/logo.png">
    <link rel="apple-touch-icon" href="https://habereta.com/images/logo.png">

    <link rel="stylesheet" href="https://habereta.com/css/header.css">
    <link rel="stylesheet" href="https://habereta.com/css/content.css">
    <link rel="stylesheet" href="https://habereta.com/css/footer.css">
</head>
<body>
    <?php snippet('header') ?>
    
    <?php snippet('hero') ?>

    <!-- Main Content -->
    <div class="container">
        <div class="content-layout two-column">
            <main class="main-content-area">
                <section class="main-section">
                    <div class="main-content">
                        <h1><?= $page->title() ?></h1>
                        <?= $page->text()->kirbytext() ?>
                    </div>
                </section>
            </main>

            <aside class="right-sidebar">
                <?php snippet('weather') ?>
            </aside>
        </div>
    </div>

    <?php snippet('footer') ?>
</body>
</html>

