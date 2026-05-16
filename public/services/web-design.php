<?php
require_once __DIR__ . '/../../core/config.php';
$page_title = 'Web Design Services - ' . SITE_NAME;
$meta_description = 'Professional website design and development in Kenya. Business websites, e-commerce, portfolios. Affordable, mobile-responsive designs.';

$services = getServices('Web Design');
if (empty($services)) { header('Location: /services.php'); exit; }
$faqs = [
    ['question' => 'How much does a website cost?', 'answer' => 'Our website packages start at Ksh 15,000 for a 5-page professional site. Final pricing depends on features, pages, and complexity.'],
    ['question' => 'How long does it take to build a website?', 'answer' => 'A standard 5-page website typically takes 5-7 working days. More complex sites may take 2-3 weeks.'],
    ['question' => 'Do you offer website maintenance?', 'answer' => 'Yes! We provide ongoing maintenance and support. Our packages include 1 month of free support.'],
];
logVisitor('web-design');
require_once __DIR__ . '/../../templates/header.php';
?>
<section class="category-banner"><div class="container"><h1>Web Design Services</h1><p>Professional websites that grow your business</p></div></section>
<section style="padding: 40px 0;"><div class="container"><div class="section-title"><h2>Available Services</h2><p>Select a service below to request assistance via WhatsApp</p></div><div class="services-grid"><?php foreach ($services as $service): $service['is_featured'] = $service['is_featured'] ?? 0; include __DIR__ . '/../../templates/service-card.php'; endforeach; ?></div></div></section>
<section style="padding: 40px 0; background: var(--white);"><div class="container" style="max-width: 800px;"><?php require_once __DIR__ . '/../../templates/faq-section.php'; ?></div></section>
<?php require_once __DIR__ . '/../../templates/footer.php'; ?>