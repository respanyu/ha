<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Page Not Found - Habereta</title>
    <meta name="description" content="The page you are looking for could not be found.">


    <link rel="icon" type="image/png" href="https://habereta.com/images/logo.png">
    <link rel="apple-touch-icon" href="https://habereta.com/images/logo.png">

    <link rel="stylesheet" href="https://habereta.com/css/header.css">
    <link rel="stylesheet" href="https://habereta.com/css/content.css">
    <link rel="stylesheet" href="https://habereta.com/css/footer.css">
    <style>
        .error-container {
            text-align: center;
            padding: 60px 20px;
        }
        .error-code {
            font-size: 120px;
            font-weight: bold;
            color: #e74c3c;
            margin-bottom: 20px;
            line-height: 1;
        }
        .error-title {
            font-size: 32px;
            margin-bottom: 20px;
            color: #333;
        }
        .error-message {
            font-size: 18px;
            color: #666;
            margin-bottom: 40px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }
        .error-actions {
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
        }
        .error-btn {
            display: inline-block;
            padding: 12px 24px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s;
        }
        .error-btn:hover {
            background-color: #0056b3;
        }
        .error-btn.secondary {
            background-color: #6c757d;
        }
        .error-btn.secondary:hover {
            background-color: #545b62;
        }
    </style>
</head>
<body>
    <?php http_response_code(404); ?>
    <?php snippet('header') ?>

    <!-- Main Content -->
    <div class="container">
        <div class="content-layout single-column">
            <main class="main-content-area">
                <section class="main-section">
                    <div class="main-content">
                        <div class="error-container">
                            <div class="error-code">404</div>
                            <h1 class="error-title">Page Not Found</h1>
                            <p class="error-message">
                                Sorry, the page you are looking for doesn't exist or has been moved.
                                Please check the URL or try searching for what you're looking for.
                            </p>

                            <div class="error-actions">
                                <a href="<?= site()->url() ?>" class="error-btn">Go Home</a>
                                <a href="javascript:history.back()" class="error-btn secondary">Go Back</a>
                                <?php if(page('search')): ?>
                                <a href="<?= page('search')->url() ?>" class="error-btn secondary">Search Site</a>
                                <?php endif; ?>
                            </div>

                            <?php if($page->text()->isNotEmpty()): ?>
                                <div style="margin-top: 40px; text-align: left; max-width: 600px; margin-left: auto; margin-right: auto;">
                                    <?= $page->text()->kirbytext() ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </section>
            </main>
        </div>
    </div>

    <?php snippet('footer') ?>
</body>
</html>