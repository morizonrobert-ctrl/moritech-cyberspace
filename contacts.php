<?php
require_once __DIR__ . '/core/config.php';
$page_title = 'Contact Us - ' . SITE_NAME;
$meta_description = 'Get in touch with Moritech Cyberspace. WhatsApp, phone, email, or visit us in Nairobi CBD. We would love to hear from you.';

require_once __DIR__ . '/templates/header.php';
logVisitor('contact');

$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $message = trim($_POST['message'] ?? '');
    
    if ($name && $email && $message) {
        try {
            $stmt = $pdo->prepare("INSERT INTO contact_inquiries (name, email, phone, message, submitted_at) VALUES (?, ?, ?, ?, NOW())");
            $stmt->execute([$name, $email, $phone, $message]);
            $success_message = 'Thank you! Your message has been received. We will get back to you shortly.';
        } catch (PDOException $e) {
            $error_message = 'Sorry, something went wrong. Please try again or contact us directly on WhatsApp.';
            error_log("Contact form error: " . $e->getMessage());
        }
    } else {
        $error_message = 'Please fill in all required fields (name, email, and message).';
    }
}
?>

<section class="category-banner">
    <div class="container">
        <h1>Contact Us</h1>
        <p>We'd love to hear from you</p>
    </div>
</section>

<section class="contact-section">
    <div class="container">
        <div class="contact-grid">
            <!-- Contact Info -->
            <div>
                <h2 style="margin-bottom: 24px;">Get In Touch</h2>
                
                <div class="contact-info-item">
                    <div class="contact-icon">💬</div>
                    <div>
                        <h4>WhatsApp</h4>
                        <p><?php echo BUSINESS_PHONE; ?></p>
                        <a href="<?php echo whatsappLink('General Inquiry'); ?>" class="btn btn-whatsapp btn-sm" target="_blank" rel="noopener" style="margin-top: 8px;">Chat Now</a>
                    </div>
                </div>
                
                <div class="contact-info-item">
                    <div class="contact-icon">📞</div>
                    <div>
                        <h4>Phone</h4>
                        <p><?php echo BUSINESS_PHONE; ?></p>
                    </div>
                </div>
                
                <div class="contact-info-item">
                    <div class="contact-icon">✉️</div>
                    <div>
                        <h4>Email</h4>
                        <p><?php echo ADMIN_EMAIL; ?></p>
                    </div>
                </div>
                
                <div class="contact-info-item">
                    <div class="contact-icon">📍</div>
                    <div>
                        <h4>Location</h4>
                        <p><?php echo BUSINESS_LOCATION; ?></p>
                    </div>
                </div>
                
                <div class="contact-info-item">
                    <div class="contact-icon">🕐</div>
                    <div>
                        <h4>Operating Hours</h4>
                        <p>Monday - Friday: <?php echo BUSINESS_HOURS_WEEKDAY; ?><br>
                        Saturday: <?php echo BUSINESS_HOURS_SATURDAY; ?><br>
                        Sunday: <?php echo BUSINESS_HOURS_SUNDAY; ?></p>
                    </div>
                </div>
                
                <div style="margin-top: 30px; padding: 20px; background: var(--primary-orange-light); border-radius: var(--radius-md);">
                    <h4 style="color: var(--primary-orange);">💡 Feedback</h4>
                    <p style="font-size: 0.9rem;">We would love to hear about your experience with our services. Your feedback helps us improve!</p>
                </div>
            </div>
            
            <!-- Contact Form -->
            <div>
                <div class="contact-form">
                    <h2 style="margin-bottom: 16px;">Send a Message</h2>
                    
                    <?php if ($success_message): ?>
                        <div class="alert alert-success show"><?php echo $success_message; ?></div>
                    <?php endif; ?>
                    
                    <?php if ($error_message): ?>
                        <div class="alert alert-error show"><?php echo $error_message; ?></div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <div class="form-group">
                            <label for="name">Full Name *</label>
                            <input type="text" id="name" name="name" required placeholder="Enter your full name">
                        </div>
                        <div class="form-group">
                            <label for="email">Email Address *</label>
                            <input type="email" id="email" name="email" required placeholder="Enter your email">
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone" placeholder="07XX XXX XXX">
                        </div>
                        <div class="form-group">
                            <label for="message">Your Message *</label>
                            <textarea id="message" name="message" required placeholder="How can we help you?"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/templates/footer.php'; ?>