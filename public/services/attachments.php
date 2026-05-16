<?php
$page_title = 'Attachment Applications - ' . SITE_NAME;
$meta_description = 'Industrial attachment and internship application assistance for Kenyan students. Professional application letters and online submissions.';
require_once __DIR__ . '/../../core/config.php';
$services = getServices('Attachment Applications');
if (empty($services)) { header('Location: /services.php'); exit; }
$faqs = [
    ['question' => 'Can you help me find an attachment placement?', 'answer' => 'We assist with the application process — writing professional application letters and submitting to companies. We do not guarantee placements.'],
    ['question' => 'What documents do I need?', 'answer' => 'University introduction letter, CV, academic transcripts, and application letter. We can help draft all of these.'],
];
logVisitor('attachment-applications');
require_once __DIR__ . '/../../templates/header.php';
?>
<section class="category-banner"><div class="container"><h1>Attachment Applications</h1><p>Professional attachment and internship application assistance</p></div></section>
<section style="padding: 40px 0;"><div class="container"><div class="section-title"><h2>Available Services</h2><p>Select a service below to request assistance via WhatsApp</p></div><div class="services-grid"><?php foreach ($services as $service): $service['is_featured'] = $service['is_featured'] ?? 0; include __DIR__ . '/../../templates/service-card.php'; endforeach; ?></div></div></section>
<section style="padding: 40px 0; background: var(--white);"><div class="container" style="max-width: 800px;"><?php require_once __DIR__ . '/../../templates/faq-section.php'; ?></div></section>
<?php require_once __DIR__ . '/../../templates/footer.php'; ?>