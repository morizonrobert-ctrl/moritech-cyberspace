<?php
require_once __DIR__ . '/../../core/config.php';
$page_title = 'Graphic Design Services - ' . SITE_NAME;
$meta_description = 'Professional graphic design in Kenya. Logos, business cards, posters, brochures, social media graphics. Fast, creative designs.';

$services = getServices('Graphic Design');
if (empty($services)) { header('Location: /services.php'); exit; }
$faqs = [
    ['question' => 'What graphic design services do you offer?', 'answer' => 'We design logos, business cards, posters, brochures, flyers, social media graphics, letterheads, and more.'],
    ['question' => 'How many logo concepts do I get?', 'answer' => 'Our logo package includes 3 unique concepts with up to 3 revisions on your chosen design.'],
    ['question' => 'What file formats do you deliver?', 'answer' => 'We deliver print-ready PDF, high-resolution PNG, and editable source files (AI/PSD) depending on the package.'],
];
logVisitor('graphic-design');
require_once __DIR__ . '/../../templates/header.php';
?>
<section class="category-banner"><div class="container"><h1>Graphic Design Services</h1><p>Creative designs that make your brand stand out</p></div></section>
<section style="padding: 40px 0;"><div class="container"><div class="section-title"><h2>Available Design Services</h2><p>Select a service below to request assistance via WhatsApp</p></div><div class="services-grid"><?php foreach ($services as $service): $service['is_featured'] = $service['is_featured'] ?? 0; include __DIR__ . '/../../templates/service-card.php'; endforeach; ?></div></div></section>
<section style="padding: 40px 0; background: var(--white);"><div class="container" style="max-width: 800px;"><?php require_once __DIR__ . '/../../templates/faq-section.php'; ?></div></section>
<?php require_once __DIR__ . '/../../templates/footer.php'; ?>