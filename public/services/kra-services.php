<?php
require_once __DIR__ . '/../../core/config.php';
$page_title = 'KRA Services - ' . SITE_NAME;
$meta_description = 'Professional KRA services in Kenya. PIN registration, PIN retrieval, tax returns filing, tax compliance certificates. Fast and reliable WhatsApp support.';


$category = getCategory('kra-services');
$services = getServices('KRA Services');

if (!$category) {
    header('Location: /services.php');
    exit;
}

$faqs = [
    ['question' => 'What is a KRA PIN and why do I need it?', 'answer' => 'A KRA PIN (Personal Identification Number) is a unique identifier issued by the Kenya Revenue Authority. It is required for employment, opening a bank account, registering a business, filing tax returns, and accessing many government services.'],
    ['question' => 'How long does KRA PIN registration take?', 'answer' => 'With our assistance, KRA PIN registration typically takes 1-2 hours during business hours. We handle the entire iTax portal process for you.'],
    ['question' => 'What documents do I need for KRA PIN registration?', 'answer' => 'For individuals: National ID or Passport, phone number, and email address. For businesses: Certificate of Incorporation, director\'s ID, and business contact details.'],
    ['question' => 'Can I retrieve a lost KRA PIN?', 'answer' => 'Yes! We can retrieve your KRA PIN quickly through the iTax portal. You just need to provide your full names as they appear on your ID and your ID number.'],
    ['question' => 'How much do KRA services cost?', 'answer' => 'Our service fees range from Ksh 100 to Ksh 500 depending on the service. KRA PIN registration is Ksh 200, PIN retrieval is Ksh 100, and tax returns filing starts at Ksh 300. These are our processing fees only — no government charges apply for KRA services.'],
];

logVisitor('kra-services');
require_once __DIR__ . '/../../templates/header.php';
?>

<section class="category-banner" style="background: linear-gradient(135deg, #1B3A5C, #F47920);">
    <div class="container">
        <h1><?php echo h($category['category_name']); ?></h1>
        <p><?php echo h($category['description']); ?></p>
    </div>
</section>

<section style="padding: 40px 0;">
    <div class="container">
        <div class="section-title">
            <h2>Available KRA Services</h2>
            <p>Select a service below to request assistance via WhatsApp</p>
        </div>
        
        <div class="services-grid">
            <?php foreach ($services as $service): 
                $service['is_featured'] = $service['is_featured'] ?? 0;
                include __DIR__ . '/../../templates/service-card.php';
            endforeach; ?>
        </div>
        
        <?php if (empty($services)): ?>
            <div style="text-align: center; padding: 40px;">
                <p>No services available in this category at the moment. <a href="/contact.php">Contact us</a> for inquiries.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<section style="padding: 40px 0; background: var(--white);">
    <div class="container" style="max-width: 800px;">
        <?php
        // Pass FAQs to the FAQ component
        require_once __DIR__ . '/../../templates/faq-section.php';
        ?>
    </div>
</section>

<?php require_once __DIR__ . '/../../templates/footer.php'; ?>