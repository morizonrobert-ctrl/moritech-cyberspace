<?php
$page_title = 'Page Not Found - ' . SITE_NAME;
require_once __DIR__ . '/core/config.php';
require_once __DIR__ . '/templates/header.php';
?>
<section style="padding: 100px 0; text-align: center;">
    <div class="container">
        <h1 style="font-size: 6rem; color: var(--primary-orange);">404</h1>
        <h2>Page Not Found</h2>
        <p style="font-size: 1.2rem; margin-bottom: 30px;">Sorry, the page you're looking for doesn't exist or has been moved.</p>
        <a href="/" class="btn btn-primary btn-lg">Back to Homepage</a>
    </div>
</section>
<?php require_once __DIR__ . '/templates/footer.php'; ?>