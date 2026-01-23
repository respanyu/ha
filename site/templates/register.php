<?php
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page->title()->or('Create Account') ?> - Habereta</title>
    <meta name="description" content="Create your Habereta account to access more features.">

    <link rel="icon" type="image/png" href="https://habereta.com/images/logo.png">
    <link rel="apple-touch-icon" href="https://habereta.com/images/logo.png">

    <link rel="stylesheet" href="https://habereta.com/css/header.css">
    <link rel="stylesheet" href="https://habereta.com/css/content.css">
    <link rel="stylesheet" href="https://habereta.com/css/footer.css">
    <link rel="stylesheet" href="https://habereta.com/css/auth.css">

</head>
<body>
    <?php snippet('header') ?>
    <?php snippet('hero') ?>

    <div class="container">
        <div class="auth-layout">
            <div class="auth-container">
                <div class="auth-card">
                    <div class="auth-header">
                        <h1 class="auth-title">Create Account</h1>
                        <p class="auth-subtitle">Join Habereta and access exclusive features</p>
                    </div>

                    <form method="POST" action="<?= url('register') ?>">
                        <div class="form-group">
                            <label class="form-label" for="email">Email Address</label>
                            <input type="email" id="email" name="email" class="form-input" placeholder="your@email.com" required autocomplete="username">
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="password">Password</label>
                            <input type="password" id="password" name="password" class="form-input" placeholder="Create a strong password" required autocomplete="new-password">
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="password_confirmation">Confirm Password</label>
                            <input type="password" id="password_confirmation" name="password_confirmation" class="form-input" placeholder="Re-enter your password" required autocomplete="new-password">
                        </div>

                        <button type="submit" class="submit-button">Create Account</button>
                    </form>

                    <div class="auth-footer">
                        <p>Already have an account? <a href="<?= url('login') ?>">Login</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php snippet('footer') ?>
</body>
</html>
