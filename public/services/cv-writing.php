<?php
require_once __DIR__ . '/../../core/config.php';
$page_title = 'CV Writing Services - ' . SITE_NAME;
$meta_description = 'Professional CV writing services in Kenya. Entry-level, professional, and executive CVs tailored to your industry.';

$services = getServices('CV Writing');
if (empty($services)) { header('Location: /services.php'); exit; }
$faqs = [
    ['question' => 'What makes a good CV?', 'answer' => 'A great CV is clear, concise, tailored to the job, highlights achievements, and is professionally formatted. We craft CVs that get interviews.'],
    ['question' => 'How quickly can I get my CV?', 'answer' => 'Most CVs are delivered within 24 hours. Express delivery within 6 hours is available for urgent requests.'],
    ['question' => 'Do you offer revisions?', 'answer' => 'Yes! We include up to 2 free revisions to ensure you\'re completely satisfied with your CV.'],
];
logVisitor('cv-writing');
require_once __DIR__ . '/../../templates/header.php';
?>
<section class="category-banner"><div class="container"><h1>CV Writing Services</h1><p>Professional CVs that stand out and get you interviews</p></div></section>
<section style="padding: 40px 0;"><div class="container"><div class="section-title"><h2>Available CV Services</h2><p>Select a service below to request assistance via WhatsApp</p></div><div class="services-grid"><?php foreach ($services as $service): $service['is_featured'] = $service['is_featured'] ?? 0; include __DIR__ . '/../../templates/service-card.php'; endforeach; ?></div></div></section>
<section style="padding: 40px 0; background: var(--white);"><div class="container" style="max-width: 800px;"><?php require_once __DIR__ . '/../../templates/faq-section.php'; ?></div></section>
<?php require_once __DIR__ . '/../../templates/footer.php'; ?>