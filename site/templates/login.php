<?php
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page->title()->or('Login') ?> - Habereta</title>
    <meta name="description" content="Login to your Habereta account.">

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
                        <h1 class="auth-title">Login to Habereta</h1>
                        <p class="auth-subtitle">Enter your credentials to access your account</p>
                    </div>

                    <form method="POST" action="<?= url('login') ?>">
                        <div class="form-group">
                            <label class="form-label" for="email">Email Address</label>
                            <input type="email" id="email" name="email" class="form-input" placeholder="your@email.com" required autofocus autocomplete="username">
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="password">Password</label>
                            <input type="password" id="password" name="password" class="form-input" placeholder="Enter your password" required autocomplete="current-password">
                        </div>

                        <div class="form-checkbox">
                            <input type="checkbox" id="remember" name="remember">
                            <label for="remember">Remember me</label>
                        </div>

                        <button type="submit" class="submit-button">Login</button>
                    </form>

                    <div class="auth-footer">
                        <p><a href="<?= url('forgot-password') ?>">Forgot your password?</a></p>
                        <p>Don't have an account? <a href="<?= url('register') ?>">Sign up</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php snippet('footer') ?>
</body>
</html>
