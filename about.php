<?php
require_once __DIR__ . '/core/config.php';
$page_title = 'About Us - ' . SITE_NAME;
$meta_description = 'Learn about Moritech Cyberspace, your trusted digital cyber hub in Kenya. We offer professional online services with personalized WhatsApp support.';

require_once __DIR__ . '/templates/header.php';
logVisitor('about');
?>

<section class="category-banner">
    <div class="container">
        <h1>About Moritech Cyberspace</h1>
        <p>Your trusted partner for online cyber services in Kenya</p>
    </div>
</section>

<section style="padding: 60px 0;">
    <div class="container" style="max-width: 800px;">
        <h2>Who We Are</h2>
        <p>Moritech Cyberspace is a professional digital cyber hub based in Nairobi, Kenya. We bridge the gap between complex online government services and everyday Kenyans who need them done quickly and correctly.</p>
        <p>Founded with a mission to simplify digital access, we provide personalized, WhatsApp-assisted support for a wide range of services — from KRA tax compliance and eCitizen applications to CV writing, graphic design, and web development.</p>
        
        <h2 style="margin-top: 40px;">Why Choose Us?</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 24px; margin-top: 20px;">
            <div style="background: var(--white); padding: 24px; border-radius: var(--radius-md); box-shadow: var(--shadow-sm);">
                <div style="font-size: 2rem; margin-bottom: 10px;">⚡</div>
                <h3>Fast & Reliable</h3>
                <p style="font-size: 0.9rem;">Quick turnaround on all services with clear communication throughout.</p>
            </div>
            <div style="background: var(--white); padding: 24px; border-radius: var(--radius-md); box-shadow: var(--shadow-sm);">
                <div style="font-size: 2rem; margin-bottom: 10px;">💬</div>
                <h3>WhatsApp Support</h3>
                <p style="font-size: 0.9rem;">Personal assistance via WhatsApp — no complicated portals or forms.</p>
            </div>
            <div style="background: var(--white); padding: 24px; border-radius: var(--radius-md); box-shadow: var(--shadow-sm);">
                <div style="font-size: 2rem; margin-bottom: 10px;">💰</div>
                <h3>Transparent Pricing</h3>
                <p style="font-size: 0.9rem;">All prices displayed clearly. No hidden fees or surprises.</p>
            </div>
            <div style="background: var(--white); padding: 24px; border-radius: var(--radius-md); box-shadow: var(--shadow-sm);">
                <div style="font-size: 2rem; margin-bottom: 10px;">🇰🇪</div>
                <h3>Kenyan Focused</h3>
                <p style="font-size: 0.9rem;">Services tailored specifically for Kenyan citizens and residents.</p>
            </div>
        </div>
        
        <h2 style="margin-top: 40px;">Our Mission</h2>
        <p>To empower every Kenyan with easy, affordable, and reliable access to digital services — whether government applications, career development, or business growth.</p>
    </div>
</section>

<?php require_once __DIR__ . '/templates/footer.php'; ?>