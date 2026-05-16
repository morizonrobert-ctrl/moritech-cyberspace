<?php
require_once __DIR__ . '/../../core/config.php';
$page_title = 'NTSA Services - ' . SITE_NAME;
$meta_description = 'NTSA services in Kenya. Driving license renewal, vehicle search, logbook verification through TIMS portal. Fast WhatsApp assistance.';

$services = getServices('NTSA Services');
if (empty($services)) { header('Location: /services.php'); exit; }
$faqs = [
    ['question' => 'What is NTSA TIMS?', 'answer' => 'TIMS (Transport Integrated Management System) is NTSA\'s online portal for driving license renewal, vehicle registration, logbook verification, and other transport services.'],
    ['question' => 'How long does driving license renewal take?', 'answer' => 'With our assistance, the online application is submitted within 1-2 hours. The physical license delivery depends on NTSA processing times.'],
    ['question' => 'What documents do I need for license renewal?', 'answer' => 'You need your National ID, current driving license, KRA PIN, and a digital passport photo.'],
    ['question' => 'Can you do a vehicle search?', 'answer' => 'Yes! We can perform NTSA vehicle searches to verify ownership, roadworthiness, and logbook details. The fee is Ksh 200.'],
];
logVisitor('ntsa-services');
require_once __DIR__ . '/../../templates/header.php';
?>
<section class="category-banner"><div class="container"><h1>NTSA Services</h1><p>Driving license renewal, vehicle searches, and more through NTSA TIMS</p></div></section>
<section style="padding: 40px 0;"><div class="container"><div class="section-title"><h2>Available NTSA Services</h2><p>Select a service below to request assistance via WhatsApp</p></div><div class="services-grid"><?php foreach ($services as $service): $service['is_featured'] = $service['is_featured'] ?? 0; include __DIR__ . '/../../templates/service-card.php'; endforeach; ?></div></div></section>
<section style="padding: 40px 0; background: var(--white);"><div class="container" style="max-width: 800px;"><?php require_once __DIR__ . '/../../templates/faq-section.php'; ?></div></section>
<?php require_once __DIR__ . '/../../templates/footer.php'; ?>