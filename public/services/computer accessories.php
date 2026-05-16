<?php
$page_title = 'Computer Accessories - ' . SITE_NAME;
$meta_description = 'Quality computer accessories in Kenya. Flash disks, keyboards, mice, networking accessories. Available upon request.';
require_once __DIR__ . '/../../core/config.php';
$services = getServices('Computer Accessories');
if (empty($services)) { header('Location: /services.php'); exit; }
$faqs = [
    ['question' => 'What accessories do you sell?', 'answer' => 'We offer flash disks (16GB, 32GB), keyboards, mice, networking cables, and other computer accessories.'],
    ['question' => 'How do I order accessories?', 'answer' => 'Contact us on WhatsApp with your request. We\'ll confirm availability, pricing, and delivery options.'],
    ['question' => 'Do you offer warranty?', 'answer' => 'Yes, all accessories come with manufacturer warranty. Details discussed on purchase.'],
];
logVisitor('computer-accessories');
require_once __DIR__ . '/../../templates/header.php';
?>
<section class="category-banner"><div class="container"><h1>Computer Accessories</h1><p>Quality accessories at competitive prices</p></div></section>
<section style="padding: 40px 0;"><div class="container"><div class="section-title"><h2>Available Accessories</h2><p>Select an item below to request via WhatsApp</p></div><div class="services-grid"><?php foreach ($services as $service): $service['is_featured'] = $service['is_featured'] ?? 0; include __DIR__ . '/../../templates/service-card.php'; endforeach; ?></div></div></section>
<section style="padding: 40px 0; background: var(--white);"><div class="container" style="max-width: 800px;"><?php require_once __DIR__ . '/../../templates/faq-section.php'; ?></div></section>
<?php require_once __DIR__ . '/../../templates/footer.php'; ?>