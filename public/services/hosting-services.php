<?php
$page_title = 'Hosting Services - ' . SITE_NAME;
$meta_description = 'Website hosting and domain registration in Kenya. Reliable hosting, .co.ke domains, email hosting. WhatsApp support.';
require_once __DIR__ . '/../../core/config.php';
$services = getServices('Hosting Services');
if (empty($services)) { header('Location: /services.php'); exit; }
$faqs = [
    ['question' => 'Do you offer website hosting?', 'answer' => 'Yes! We provide reliable website hosting, domain registration (.com, .co.ke, .ke), and professional email hosting.'],
    ['question' => 'How much does hosting cost?', 'answer' => 'Hosting packages vary based on storage, bandwidth, and features. Contact us on WhatsApp for current pricing and packages.'],
    ['question' => 'Can you help migrate my existing website?', 'answer' => 'Absolutely. We offer website migration services to move your site to our hosting platform seamlessly.'],
];
logVisitor('hosting-services');
require_once __DIR__ . '/../../templates/header.php';
?>
<section class="category-banner"><div class="container"><h1>Hosting Services</h1><p>Reliable hosting for your website and email</p></div></section>
<section style="padding: 40px 0;"><div class="container"><div class="section-title"><h2>Available Hosting Services</h2><p>Select a service below to request via WhatsApp</p></div><div class="services-grid"><?php foreach ($services as $service): $service['is_featured'] = $service['is_featured'] ?? 0; include __DIR__ . '/../../templates/service-card.php'; endforeach; ?></div></div></section>
<section style="padding: 40px 0; background: var(--white);"><div class="container" style="max-width: 800px;"><?php require_once __DIR__ . '/../../templates/faq-section.php'; ?></div></section>
<?php require_once __DIR__ . '/../../templates/footer.php'; ?>