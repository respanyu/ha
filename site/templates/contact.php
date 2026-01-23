<?php
$kirby = kirby();
$errors = [];
$sent = get('sent') === '1';
$old = fn(string $key): string => esc((string) get($key, ''));

if ($kirby->request()->is('POST') === true) {
    if (csrf(get('csrf')) !== true) {
        $errors['general'] = 'Your session expired. Please try again.';
    }

    if (trim((string) get('website')) !== '') {
        $errors['general'] = 'Invalid submission.';
    }

    $name = trim((string) get('name'));
    $email = trim((string) get('email'));
    $subject = trim((string) get('subject'));
    $message = trim((string) get('message'));

    if ($name === '') {
        $errors['name'] = 'Please enter your name.';
    }

    if ($email === '' || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $errors['email'] = 'Please provide a valid email.';
    }

    if ($subject === '') {
        $errors['subject'] = 'Please enter a subject.';
    }

    if ($message === '') {
        $errors['message'] = 'Please enter a message.';
    }

    if (empty($errors)) {
        try {
            $kirby->email([
                'from' => 'no-reply@habereta.com',
                'replyTo' => $email,
                'to' => $page->contactEmail()->or('info@habereta.com'),
                'subject' => 'Contact Form: ' . $subject,
                'body' => "Name: {$name}\nEmail: {$email}\nSubject: {$subject}\n\nMessage:\n{$message}"
            ]);

            go($page->url() . '?sent=1');
        } catch (Exception $error) {
            $errors['general'] = 'We could not send your message right now. Please try again later.';
        }
    }
}

$heroTitle = $page->heroTitle()->or('Contact Us');
$heroText = $page->heroText()->or("Have questions or feedback? We'd love to hear from you.");
$infoText = $page->infoText()->or('Learn more');
$contactEmail = $page->contactEmail()->or('info@habereta.com');
$contactTelegram = $page->contactTelegram()->or('+41 78 700 07 42');
$contactChannel = $page->contactChannel()->or('@habereta_com');
$officeHours = $page->officeHours()->or('We typically respond to inquiries within 24-48 hours during business days.');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page->title() ?> - Habereta</title>
    <meta name="description" content="Your Gateway to Eritrean Information">

    <link rel="icon" type="image/png" href="https://habereta.com/images/logo.png">
    <link rel="apple-touch-icon" href="https://habereta.com/images/logo.png">

    <link rel="stylesheet" href="https://habereta.com/css/header.css">
    <link rel="stylesheet" href="https://habereta.com/css/content.css">
    <link rel="stylesheet" href="https://habereta.com/css/footer.css">

    <style>
    .contact-form { max-width: 680px; }
    .form-group { margin-bottom: 16px; }
    .form-group label { display: block; margin-bottom: 6px; font-weight: 600; color: #333; }
    .form-control { width: 100%; padding: 10px 12px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px; font-family: inherit; transition: border-color 0.2s; }
    .form-control:focus { outline: none; border-color: #2971d6; box-shadow: 0 0 0 3px rgba(41, 113, 214, 0.1); }
    textarea.form-control { resize: vertical; min-height: 140px; }
    .btn-primary { background-color: #2971d6; color: #fff; padding: 12px 24px; border: none; border-radius: 4px; font-size: 15px; font-weight: 600; cursor: pointer; transition: background-color 0.2s; }
    .btn-primary:hover { background-color: #1e5bb8; }
    .contact-info { display: flex; flex-direction: column; gap: 20px; }
    .contact-item h4 { margin: 0 0 8px 0; font-size: 14px; font-weight: 600; color: #555; }
    .contact-item p { margin: 0; font-size: 14px; }
    .contact-item a { color: #2971d6; text-decoration: none; }
    .contact-item a:hover { text-decoration: underline; }
    .alert { padding: 12px 14px; border-radius: 6px; margin-bottom: 18px; font-size: 14px; }
    .alert-success { background: #ecf8ed; border: 1px solid #b7e4c7; color: #245c2d; }
    .alert-error { background: #fdf0f0; border: 1px solid #f5c2c7; color: #b42318; }
    .field-error { color: #b42318; font-size: 13px; margin-top: 4px; }
    </style>
</head>
<body>
    <?php snippet('header') ?>

    <section class="hero-container">
        <div class="hero-content">
            <div class="hero-left">
                <h2 class="search-title"><?= esc($heroTitle) ?></h2>
                <form class="search-form" action="<?= url('search') ?>" method="GET">
                    <input type="text" class="search-input" id="search-input" name="q" placeholder="Search Habereta..." value="<?= $old('q') ?>">
                    <button type="submit" class="search-button">Search</button>
                </form>
                <div class="popular-searches">
                    <span class="popular-label">Popular searches:</span>
                    <span class="search-tag" onclick="populateSearch('Visa Process')">Visa Process</span>
                    <span class="search-tag" onclick="populateSearch('Tourist Sites')">Tourist Sites</span>
                    <span class="search-tag" onclick="populateSearch('Latest News')">Latest News</span>
                    <span class="search-tag" onclick="populateSearch('Emergency Info')">Emergency Info</span>
                </div>
            </div>
            <div class="hero-right">
                <div class="info-item">
                    <h3 class="info-title">Get in Touch</h3>
                    <p class="info-text"><?= esc($heroText) ?></p>
                    <a href="<?= site()->url() ?>" class="info-link"><?= esc($infoText) ?></a>
                </div>
            </div>
        </div>
    </section>

    <div class="container">
        <div class="content-layout three-column">
            <aside class="left-sidebar">
                <section class="sidebar-section">
                    <h2 class="sidebar-heading">Contact Information</h2>
                    <div class="sidebar-content">
                        <div class="contact-info">
                            <div class="contact-item">
                                <h4>Telegram</h4>
                                <p><a href="https://t.me/+41787000742" target="_blank" rel="noopener"><?= esc($contactTelegram) ?></a></p>
                            </div>
                            <div class="contact-item">
                                <h4>Telegram Channel</h4>
                                <p><a href="https://t.me/habereta_com" target="_blank" rel="noopener"><?= esc($contactChannel) ?></a></p>
                            </div>
                            <div class="contact-item">
                                <h4>Email</h4>
                                <p><a href="mailto:<?= esc($contactEmail) ?>"><?= esc($contactEmail) ?></a></p>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="sidebar-section">
                    <h2 class="sidebar-heading">Quick Links</h2>
                    <div class="sidebar-content">
                        <nav class="nav-list">
                            <div class="nav-item"><a href="<?= site()->url() ?>" class="nav-link">Homepage</a></div>
                            <div class="nav-item"><a href="<?= site()->url() ?>/about" class="nav-link">About Us</a></div>
                            <div class="nav-item"><a href="<?= url('search') ?>" class="nav-link">Search</a></div>
                        </nav>
                    </div>
                </section>
            </aside>

            <main class="main-content-area">
                <div class="main-section">
                    <div class="main-content">
                        <h2>Send us a Message</h2>

                        <?php if ($sent === true): ?>
                            <div class="alert alert-success">Thanks for reaching out. We received your message and will get back to you shortly.</div>
                        <?php elseif (!empty($errors)): ?>
                            <div class="alert alert-error">There was a problem sending your message. Please review the fields below.</div>
                        <?php endif; ?>

                        <form action="<?= $page->url() ?>" method="POST" class="contact-form">
                            <input type="hidden" name="csrf" value="<?= csrf() ?>">
                            <div style="position: absolute; left: -9999px;">
                                <label for="website">Website</label>
                                <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
                            </div>

                            <div class="form-group">
                                <label for="name">Name <span style="color: #dc3545;">*</span></label>
                                <input type="text" id="name" name="name" class="form-control" value="<?= $old('name') ?>" required>
                                <?php if (isset($errors['name'])): ?><div class="field-error"><?= esc($errors['name']) ?></div><?php endif; ?>
                            </div>

                            <div class="form-group">
                                <label for="email">Email <span style="color: #dc3545;">*</span></label>
                                <input type="email" id="email" name="email" class="form-control" value="<?= $old('email') ?>" required>
                                <?php if (isset($errors['email'])): ?><div class="field-error"><?= esc($errors['email']) ?></div><?php endif; ?>
                            </div>

                            <div class="form-group">
                                <label for="subject">Subject <span style="color: #dc3545;">*</span></label>
                                <input type="text" id="subject" name="subject" class="form-control" value="<?= $old('subject') ?>" required>
                                <?php if (isset($errors['subject'])): ?><div class="field-error"><?= esc($errors['subject']) ?></div><?php endif; ?>
                            </div>

                            <div class="form-group">
                                <label for="message">Message <span style="color: #dc3545;">*</span></label>
                                <textarea id="message" name="message" class="form-control" rows="6" required><?= $old('message') ?></textarea>
                                <?php if (isset($errors['message'])): ?><div class="field-error"><?= esc($errors['message']) ?></div><?php endif; ?>
                            </div>

                            <button type="submit" class="btn-primary">Send Message</button>
                        </form>
                    </div>
                </div>
            </main>

            <aside class="right-sidebar">
                <section class="sidebar-section">
                    <h2 class="sidebar-heading">Office Hours</h2>
                    <div class="sidebar-content">
                        <p style="font-size: 14px; color: #666; margin: 0;"><?= esc($officeHours) ?></p>
                    </div>
                </section>
            </aside>
        </div>
    </div>

    <?php snippet('footer') ?>
</body>
</html>
