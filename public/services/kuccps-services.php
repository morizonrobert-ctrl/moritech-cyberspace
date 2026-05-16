<?php
$page_title = 'KUCCPS Services - ' . SITE_NAME;
$meta_description = 'KUCCPS university and college placement services. Course applications, revisions, and transfers. WhatsApp support.';
require_once __DIR__ . '/../../core/config.php';
$services = getServices('KUCCPS Services');
if (empty($services)) { header('Location: /services.php'); exit; }
$faqs = [
    ['question' => 'What is KUCCPS?', 'answer' => 'KUCCPS (Kenya Universities and Colleges Central Placement Service) manages student placement to universities and colleges in Kenya.'],
    ['question' => 'When can I apply through KUCCPS?', 'answer' => 'KUCCPS opens applications after KCSE results are released. We monitor the portal and can assist you as soon as applications open.'],
    ['question' => 'Can I revise my KUCCPS course choices?', 'answer' => 'Yes! Course revision periods are announced by KUCCPS. We can help you revise your choices during the open window.'],
];
logVisitor('kuccps-services');
require_once __DIR__ . '/../../templates/header.php';
?>
<section class="category-banner"><div class="container"><h1>KUCCPS Services</h1><p>University and college placement assistance</p></div></section>
<section style="padding: 40px 0;"><div class="container"><div class="section-title"><h2>Available KUCCPS Services</h2><p>Select a service below to request assistance via WhatsApp</p></div><div class="services-grid"><?php foreach ($services as $service): $service['is_featured'] = $service['is_featured'] ?? 0; include __DIR__ . '/../../templates/service-card.php'; endforeach; ?></div></div></section>
<section style="padding: 40px 0; background: var(--white);"><div class="container" style="max-width: 800px;"><?php require_once __DIR__ . '/../../templates/faq-section.php'; ?></div></section>
<?php require_once __DIR__ . '/../../templates/footer.php'; ?>