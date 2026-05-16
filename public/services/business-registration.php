<?php
require_once __DIR__ . '/../../core/config.php';
$page_title = 'Business Registration - ' . SITE_NAME;
$meta_description = 'Register your business name or company in Kenya through eCitizen. Sole proprietorship, partnerships, and limited companies.';

$services = getServices('Business Registration');
if (empty($services)) { header('Location: /services.php'); exit; }
$faqs = [
    ['question' => 'How do I register a business name in Kenya?', 'answer' => 'Business name registration is done through the eCitizen portal. We assist with name search, application, and registration certificate download.'],
    ['question' => 'What documents do I need?', 'answer' => 'ID copies of all owners, passport photos, proposed business names (at least 3 options), and KRA PIN.'],
    ['question' => 'How long does business registration take?', 'answer' => 'With our assistance, the application is submitted immediately. Approval typically takes 1-3 business days.'],
];
logVisitor('business-registration');
require_once __DIR__ . '/../../templates/header.php';
?>
<section class="category-banner"><div class="container"><h1>Business Registration</h1><p>Register your business name or company through eCitizen</p></div></section>
<section style="padding: 40px 0;"><div class="container"><div class="section-title"><h2>Available Services</h2><p>Select a service below to request assistance via WhatsApp</p></div><div class="services-grid"><?php foreach ($services as $service): $service['is_featured'] = $service['is_featured'] ?? 0; include __DIR__ . '/../../templates/service-card.php'; endforeach; ?></div></div></section>
<section style="padding: 40px 0; background: var(--white);"><div class="container" style="max-width: 800px;"><?php require_once __DIR__ . '/../../templates/faq-section.php'; ?></div></section>
<?php require_once __DIR__ . '/../../templates/footer.php'; ?>