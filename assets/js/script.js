// Mobile menu toggle
document.addEventListener('DOMContentLoaded', function() {
    const mobileMenuButton = document.querySelector('.mobile-menu-button');
    const navContainer = document.querySelector('.nav-container');
    const navOverlay = document.querySelector('.nav-overlay');
    const body = document.body;

    if (mobileMenuButton && navContainer) {
        mobileMenuButton.addEventListener('click', function() {
            const isExpanded = mobileMenuButton.getAttribute('aria-expanded') === 'true';
            
            mobileMenuButton.setAttribute('aria-expanded', !isExpanded);
            navContainer.classList.toggle('active');
            navOverlay.classList.toggle('active');
            body.classList.toggle('menu-open');
        });

        if (navOverlay) {
            navOverlay.addEventListener('click', function() {
                mobileMenuButton.setAttribute('aria-expanded', 'false');
                navContainer.classList.remove('active');
                navOverlay.classList.remove('active');
                body.classList.remove('menu-open');
            });
        }

        const navLinks = navContainer.querySelectorAll('.nav-link');
        navLinks.forEach(link => {
            link.addEventListener('click', function() {
                if (window.innerWidth <= 768) {
                    mobileMenuButton.setAttribute('aria-expanded', 'false');
                    navContainer.classList.remove('active');
                    navOverlay.classList.remove('active');
                    body.classList.remove('menu-open');
                }
            });
        });

        const navItems = navContainer.querySelectorAll('.nav-item');
        navItems.forEach(item => {
            const navLink = item.querySelector('.nav-link');
            if (navLink && item.querySelector('.dropdown')) {
                navLink.addEventListener('click', function(e) {
                    if (window.innerWidth <= 768) {
                        e.preventDefault();
                        item.classList.toggle('active');
                    }
                });
            }
        });
    }
});

