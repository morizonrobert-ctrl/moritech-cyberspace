<?php
$page_title = 'Job Application Services - ' . SITE_NAME;
$meta_description = 'Job application assistance in Kenya. We help you apply for jobs online, fill application forms, and submit documents.';
require_once __DIR__ . '/../../core/config.php';
$services = getServices('Job Applications');
if (empty($services)) { header('Location: /services.php'); exit; }
$faqs = [
    ['question' => 'Can you help me apply for jobs online?', 'answer' => 'Yes! We assist with filling out online job applications, uploading documents, and ensuring your application is complete and professional.'],
    ['question' => 'What do I need for a job application?', 'answer' => 'Your CV, cover letter (we can help draft one), academic certificates, and any additional documents requested by the employer.'],
    ['question' => 'Which job portals do you work with?', 'answer' => 'We assist with applications on LinkedIn, BrighterMonday, Fuzu, government job portals, and direct company websites.'],
];
logVisitor('job-applications');
require_once __DIR__ . '/../../templates/header.php';
?>
<section class="category-banner"><div class="container"><h1>Job Application Services</h1><p>Let us handle your online job applications professionally</p></div></section>
<section style="padding: 40px 0;"><div class="container"><div class="section-title"><h2>Available Services</h2><p>Select a service below to request assistance via WhatsApp</p></div><div class="services-grid"><?php foreach ($services as $service): $service['is_featured'] = $service['is_featured'] ?? 0; include __DIR__ . '/../../templates/service-card.php'; endforeach; ?></div></div></section>
<section style="padding: 40px 0; background: var(--white);"><div class="container" style="max-width: 800px;"><?php require_once __DIR__ . '/../../templates/faq-section.php'; ?></div></section>
<?php require_once __DIR__ . '/../../templates/footer.php'; ?>