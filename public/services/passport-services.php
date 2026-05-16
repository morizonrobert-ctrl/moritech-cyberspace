<?php
require_once __DIR__ . '/../../core/config.php';
$page_title = 'Passport Services - ' . SITE_NAME;
$meta_description = 'Kenyan passport application and renewal services. We handle the eCitizen passport process for you. Fast, reliable WhatsApp support.';

$services = getServices('Passport Services');
if (empty($services)) { header('Location: /services.php'); exit; }
$faqs = [
    ['question' => 'How do I apply for a Kenyan passport?', 'answer' => 'Passport applications are done through the eCitizen portal. We assist with form filling, document upload, and application submission.'],
    ['question' => 'What are the requirements for a new passport?', 'answer' => 'You need: National ID, birth certificate, digital passport photo, recommender details (Kenyan citizen), and parent\'s ID copies.'],
    ['question' => 'How long does passport processing take?', 'answer' => 'Standard processing takes 2-4 weeks. Express processing options are available at additional government cost.'],
    ['question' => 'Can I renew an expired passport?', 'answer' => 'Yes! We assist with passport renewals. You need your old passport, National ID, and a new passport photo.'],
];
logVisitor('passport-services');
require_once __DIR__ . '/../../templates/header.php';
?>
<section class="category-banner"><div class="container"><h1>Passport Services</h1><p>New passport applications and renewals made simple</p></div></section>
<section style="padding: 40px 0;"><div class="container"><div class="section-title"><h2>Available Passport Services</h2><p>Select a service below to request assistance via WhatsApp</p></div><div class="services-grid"><?php foreach ($services as $service): $service['is_featured'] = $service['is_featured'] ?? 0; include __DIR__ . '/../../templates/service-card.php'; endforeach; ?></div></div></section>
<section style="padding: 40px 0; background: var(--white);"><div class="container" style="max-width: 800px;"><?php require_once __DIR__ . '/../../templates/faq-section.php'; ?></div></section>
<?php require_once __DIR__ . '/../../templates/footer.php'; ?>