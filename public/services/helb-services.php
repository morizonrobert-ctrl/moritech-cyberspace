<?php
require_once __DIR__ . '/../../core/config.php';
$page_title = 'HELB Services - ' . SITE_NAME;
$meta_description = 'Higher Education Loans Board services. HELB loan applications, repayment statements, compliance certificates. WhatsApp assistance.';

$services = getServices('HELB Services');
if (empty($services)) { header('Location: /services.php'); exit; }
$faqs = [
    ['question' => 'Who qualifies for HELB loans?', 'answer' => 'Kenyan students enrolled in recognized universities and colleges, both public and private, who demonstrate financial need.'],
    ['question' => 'What documents are needed for HELB application?', 'answer' => 'National ID, admission letter, parents\' details, KRA PIN, and guarantor details.'],
    ['question' => 'How do I get my HELB repayment statement?', 'answer' => 'We can retrieve your HELB repayment statement showing your loan balance and payment history. Fee is Ksh 150.'],
];
logVisitor('helb-services');
require_once __DIR__ . '/../../templates/header.php';
?>
<section class="category-banner"><div class="container"><h1>HELB Services</h1><p>Student loan applications and management made easy</p></div></section>
<section style="padding: 40px 0;"><div class="container"><div class="section-title"><h2>Available HELB Services</h2><p>Select a service below to request assistance via WhatsApp</p></div><div class="services-grid"><?php foreach ($services as $service): $service['is_featured'] = $service['is_featured'] ?? 0; include __DIR__ . '/../../templates/service-card.php'; endforeach; ?></div></div></section>
<section style="padding: 40px 0; background: var(--white);"><div class="container" style="max-width: 800px;"><?php require_once __DIR__ . '/../../templates/faq-section.php'; ?></div></section>
<?php require_once __DIR__ . '/../../templates/footer.php'; ?>