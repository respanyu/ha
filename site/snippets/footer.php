<!-- Pre-Footer Section -->
<section class="prefooter-container">
    <div class="prefooter-content">
        <div class="main-grid">


        <div class="site-info">
                <div class="site-logo">Habereta</div>

                <p class="site-description">
                    Habereta is the official information portal providing access to information about Eritrea, including government services, tourism, business opportunities, and community resources.
                </p>

                <div class="social-links">
                    <a href="https://facebook.com/habereta_com" class="social-icon" aria-label="Facebook">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path></svg>
                    </a>
                    <a href="https://twitter.com/habereta_com" class="social-icon" aria-label="Twitter">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 4s-.7 2.1-2 3.4c1.6 10-9.4 17.3-18 11.6 2.2.1 4.4-.6 6-2C3 15.5.5 9.6 3 5c2.2 2.6 5.6 4.1 9 4-.9-4.2 4-6.6 7-3.8 1.1 0 3-1.2 3-1.2z"></path></svg>
                    </a>
                    <a href="https://instagram.com/habereta_com" class="social-icon" aria-label="Instagram">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
                    </a>
                    <a href="https://youtube.com/@habereta_com" class="social-icon" aria-label="YouTube">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33z"></path><polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02"></polygon></svg>
                    </a>
                </div>
            </div>


            <div class="footer-nav-container">
                <?php
                $recentSubcategories = site()->index()
                    ->listed()
                    ->filterBy('template', 'category')
                    ->filter(function ($p) {
                        return $p->parent() && $p->parent()->template()->name() === 'category';
                    })
                    ->sortBy('modified', 'desc')
                    ->limit(16);

                $recentChunks = $recentSubcategories->chunk(4);
                ?>
                

                <?php if ($recentSubcategories->isNotEmpty()): ?>
                <div class="nav-row">
                   
                    <?php foreach ($recentChunks as $chunk): ?>
                    <div class="column">
                        <ul class="nav-list">
                            <?php foreach ($chunk as $sub): ?>
                            <li class="nav-item"><a href="<?= $sub->url() ?>"><?= $sub->title() ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php endforeach; ?>
                     <div class="column">
                        <ul class="nav-list">
                            <li class="nav-item"><a href="<?= site()->url() ?>/about">About Us</a></li>
                            <li class="nav-item"><a href="<?= site()->url() ?>/contact">Contact</a></li>
                            <li class="nav-item"><a href="<?= site()->url() ?>/faq">FAQ</a></li>
                            <li class="nav-item"><a href="<?= site()->url() ?>/privacy">Privacy</a></li>
                        </ul>
                    </div>
                </div>
                <?php endif; ?>

                <div class="address-info">
                    <p>&copy; <?= date('Y') ?> Habereta | Rue Du Maupas 42c, 1004 Lausanne, Switzerland | All rights reserved.</p>
                </div>
            </div>
        </div>
    </div>
</section>

    <script src="<?= url('assets/js/script.js') ?>" defer></script>
    <script>
    function populateSearch(text) {
        document.getElementById('search-input').value = text;
        document.getElementById('search-input').focus();
    }
</script>

