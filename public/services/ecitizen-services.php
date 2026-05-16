<?php
require_once __DIR__ . '/../../core/config.php';
$page_title = 'eCitizen Services - ' . SITE_NAME;
$meta_description = 'eCitizen services in Kenya made easy. Good Conduct certificate, passport applications, business registration, and more via WhatsApp assistance.';

$services = getServices('eCitizen Services');
if (empty($services)) { header('Location: /services.php'); exit; }
$faqs = [
    ['question' => 'What is eCitizen?', 'answer' => 'eCitizen is the Kenyan government\'s official digital platform for accessing public services. It allows citizens to apply for documents like Good Conduct certificates, passports, business permits, and more.'],
    ['question' => 'Do I need an eCitizen account?', 'answer' => 'Yes, an eCitizen account is required for most government services. We can help you create one or assist you through the existing portal.'],
    ['question' => 'How long does a Good Conduct certificate take?', 'answer' => 'With our assistance, the application is submitted immediately. Processing by the DCI typically takes 1-2 weeks for a digital certificate.'],
    ['question' => 'What services can I access through eCitizen?', 'answer' => 'Through eCitizen you can access: Good Conduct certificates, passport applications, business registration, driving license renewal, land searches, marriage certificates, and many more.'],
    ['question' => 'How much are eCitizen service fees?', 'answer' => 'Our service fees vary by service. Good Conduct application is Ksh 300, business registration from Ksh 800. Government charges are separate and will be discussed on WhatsApp.'],
];
logVisitor('ecitizen-services');
require_once __DIR__ . '/../../templates/header.php';
?>
<section class="category-banner"><div class="container"><h1>eCitizen Services</h1><p>Government services made simple through the eCitizen portal</p></div></section>
<section style="padding: 40px 0;"><div class="container"><div class="section-title"><h2>Available eCitizen Services</h2><p>Select a service below to request assistance via WhatsApp</p></div><div class="services-grid"><?php foreach ($services as $service): $service['is_featured'] = $service['is_featured'] ?? 0; include __DIR__ . '/../../templates/service-card.php'; endforeach; ?></div></div></section>
<section style="padding: 40px 0; background: var(--white);"><div class="container" style="max-width: 800px;"><?php require_once __DIR__ . '/../../templates/faq-section.php'; ?></div></section>
<?php require_once __DIR__ . '/../../templates/footer.php'; ?>