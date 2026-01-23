<!-- Navigation Overlay -->
<div class="nav-overlay"></div>


<header class="header-container">
    <div class="header-content">

    <div class="site-branding">
            <h1 class="site-name">
                <a href="<?= site()->url() ?>" style="color: inherit; text-decoration: none; display: flex; align-items: center;">
                    <img src="https://habereta.com/images/logo.png" alt="Habereta Logo" style="height: 22px; margin-right: 8px;">
                    Habereta
                </a>
            </h1>
        </div>


        <button class="mobile-menu-button" aria-expanded="false" aria-label="Toggle menu">
            <span class="mobile-menu-icon"></span>
        </button>

        <div class="nav-container">
            <ul class="main-nav">
                <?php
                $categories = site()->children()->listed()->template('category');
                
                foreach ($categories as $category): 
                ?>
                <li class="nav-item">
                    <a href="<?= $category->url() ?>" class="nav-link"><?= $category->title() ?></a>
                    <?php 
                    $subcategories = $category->children()->listed()->template('category');
                    if ($subcategories->isNotEmpty()): 
                    ?>
                    <div class="dropdown">
                        <ul class="dropdown-links">
                            <?php foreach ($subcategories as $subPage): ?>
                                <li><a href="<?= $subPage->url() ?>" class="dropdown-link"><?= $subPage->title() ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php endif; ?>
                </li>
                <?php endforeach; ?>
            </ul>
            <div class="auth-buttons">
                <a href="<?= url('login') ?>" class="auth-button login-button">Login</a>
                <a href="<?= url('register') ?>" class="auth-button signup-button">Sign Up</a>
            </div>
        </div>
    </div>
</header>

