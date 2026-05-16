<?php
require_once __DIR__ . '/../../core/config.php';
$page_title = 'SHA Services - ' . SITE_NAME;
$meta_description = 'Social Health Authority registration and management services in Kenya. SHA registration, updates, and assistance via WhatsApp.';


$services = getServices('SHA Services');

if (empty($services)) {
    header('Location: /services.php');
    exit;
}

$faqs = [
    ['question' => 'What is SHA and why do I need to register?', 'answer' => 'SHA (Social Health Authority) is Kenya\'s national health insurance scheme. Registration is mandatory for all Kenyan residents and provides access to affordable healthcare services at accredited facilities nationwide.'],
    ['question' => 'How long does SHA registration take?', 'answer' => 'With our assistance, SHA registration typically takes 1-2 hours during business hours. We handle the entire online application process for you.'],
    ['question' => 'What documents do I need for SHA registration?', 'answer' => 'You will need your National ID, phone number, next of kin details, and employment information (if applicable).'],
    ['question' => 'Can I update my SHA details later?', 'answer' => 'Yes! You can update your dependents, contact information, employment status, and other details. We can assist with all SHA updates.'],
    ['question' => 'How much do SHA services cost?', 'answer' => 'Our service fee for SHA registration is Ksh 150 and updates are Ksh 100. These are our processing fees only. SHA monthly contributions are separate and based on your income.'],
];

logVisitor('sha-services');
require_once __DIR__ . '/../../templates/header.php';
?>

<section class="category-banner" style="background: linear-gradient(135deg, #1B3A5C, #F47920);">
    <div class="container">
        <h1>SHA Services</h1>
        <p>Social Health Authority registration, updates, and management — fast and hassle-free</p>
    </div>
</section>

<section style="padding: 40px 0;">
    <div class="container">
        <div class="section-title">
            <h2>Available SHA Services</h2>
            <p>Select a service below to request assistance via WhatsApp</p>
        </div>
        <div class="services-grid">
            <?php foreach ($services as $service): 
                $service['is_featured'] = $service['is_featured'] ?? 0;
                include __DIR__ . '/../../templates/service-card.php';
            endforeach; ?>
        </div>
    </div>
</section>

<section style="padding: 40px 0; background: var(--white);">
    <div class="container" style="max-width: 800px;">
        <?php require_once __DIR__ . '/../../templates/faq-section.php'; ?>
    </div>
</section>

<?php require_once __DIR__ . '/../../templates/footer.php'; ?>