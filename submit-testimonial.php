<?php
// Moritech Cyberspace - Submit Testimonial
// Users can share their experience with Moritech services
require_once __DIR__ . '/core/config.php';

$page_title = 'Share Your Experience - ' . SITE_NAME;
$meta_description = 'Tell us about your experience with Moritech Cyberspace. Your feedback helps us improve and helps others find reliable online services.';

$message = '';
$message_type = '';
$form_visible = true;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $location = trim($_POST['location'] ?? 'Kenya');
    $service_used = trim($_POST['service_used'] ?? '');
    $quote = trim($_POST['quote'] ?? '');
    $rating = intval($_POST['rating'] ?? 5);
    
    // Validation
    $errors = [];
    if (empty($name)) {
        $errors[] = 'Please enter your name.';
    }
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }
    if (empty($quote) || strlen($quote) < 20) {
        $errors[] = 'Please write at least 20 characters about your experience.';
    }
    if ($rating < 1 || $rating > 5) {
        $rating = 5;
    }
    
    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("
                INSERT INTO testimonials (name, email, location, service_used, quote, rating, status) 
                VALUES (?, ?, ?, ?, ?, ?, 'pending')
            ");
            $stmt->execute([$name, $email, $location, $service_used, $quote, $rating]);
            
            $message = '
                <div style="text-align: center;">
                    <i class="fas fa-check-circle" style="font-size: 4rem; color: var(--success); margin-bottom: 16px;"></i>
                    <h3>Thank You for Your Feedback!</h3>
                    <p style="max-width: 500px; margin: 0 auto 20px;">
                        Your testimonial has been submitted successfully. It will appear on our website 
                        after a quick review. We appreciate you taking the time to share your experience!
                    </p>
                    <div style="display: flex; gap: 12px; justify-content: center; flex-wrap: wrap;">
                        <a href="/" class="btn btn-primary">
                            <i class="fas fa-home"></i> Back to Home
                        </a>
                        <a href="https://wa.me/' . WHATSAPP_NUMBER . '" class="btn btn-whatsapp" target="_blank">
                            <i class="fab fa-whatsapp"></i> Chat on WhatsApp
                        </a>
                    </div>
                </div>';
            $message_type = 'success';
            $form_visible = false;
            
        } catch (PDOException $e) {
            $message = 'Failed to submit your testimonial. Please try again or contact us on WhatsApp.';
            $message_type = 'error';
        }
    } else {
        $message = '<i class="fas fa-exclamation-triangle"></i> ' . implode('<br>', $errors);
        $message_type = 'error';
    }
}

// Get approved testimonials to show below the form
$approved_testimonials = $pdo->query("
    SELECT * FROM testimonials 
    WHERE status = 'approved' 
    ORDER BY is_featured DESC, submitted_at DESC 
    LIMIT 3
")->fetchAll();

// Get services for dropdown
$services = getServices();

logVisitor('submit-testimonial');
require_once __DIR__ . '/templates/header.php';
?>

<!-- ==================== PAGE BANNER ==================== -->
<section class="category-banner" style="padding: 50px 0;">
    <div class="container">
        <h1><i class="fas fa-star"></i> Share Your Experience</h1>
        <p>Tell us how Moritech Cyberspace helped you. Your feedback matters to us and helps other Kenyans!</p>
    </div>
</section>

<!-- ==================== MAIN CONTENT ==================== -->
<section style="padding: 40px 0;">
    <div class="container" style="max-width: 750px;">
        
        <!-- Message -->
        <?php if ($message): ?>
            <div class="alert alert-<?php echo $message_type; ?> show" style="margin-bottom: 24px; padding: 20px; border-radius: var(--radius-lg);">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <?php if ($form_visible): ?>
        
        <!-- Info Cards Row -->
        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 16px; margin-bottom: 30px;">
            <div style="text-align: center; padding: 16px; background: var(--white); border-radius: var(--radius-md); border: 1px solid var(--light);">
                <i class="fas fa-shield-alt" style="font-size: 1.5rem; color: var(--primary); margin-bottom: 8px;"></i>
                <p style="font-size: 0.8rem; margin: 0; color: var(--medium);">Your email stays private</p>
            </div>
            <div style="text-align: center; padding: 16px; background: var(--white); border-radius: var(--radius-md); border: 1px solid var(--light);">
                <i class="fas fa-clock" style="font-size: 1.5rem; color: var(--primary); margin-bottom: 8px;"></i>
                <p style="font-size: 0.8rem; margin: 0; color: var(--medium);">Takes less than 2 minutes</p>
            </div>
            <div style="text-align: center; padding: 16px; background: var(--white); border-radius: var(--radius-md); border: 1px solid var(--light);">
                <i class="fas fa-check-circle" style="font-size: 1.5rem; color: var(--success); margin-bottom: 8px;"></i>
                <p style="font-size: 0.8rem; margin: 0; color: var(--medium);">Reviewed within 24 hours</p>
            </div>
        </div>
        
        <!-- Testimonial Form -->
        <div style="background: var(--white); border-radius: var(--radius-lg); padding: 40px 32px; box-shadow: var(--shadow-md); border: 1px solid var(--light);">
            
            <div style="text-align: center; margin-bottom: 28px;">
                <div style="font-size: 2.5rem; margin-bottom: 8px;">⭐</div>
                <h2>Your Feedback</h2>
                <p style="color: var(--medium); margin: 0;">We'd love to hear about your experience</p>
            </div>
            
            <form method="POST" action="/submit-testimonial.php">
                
                <!-- Row: Name + Email -->
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    <div class="form-group">
                        <label><i class="fas fa-user"></i> Full Name *</label>
                        <input type="text" name="name" required 
                               placeholder="e.g., Jane Muthoni" 
                               value="<?php echo h($_POST['name'] ?? ''); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-envelope"></i> Email Address *</label>
                        <input type="email" name="email" required 
                               placeholder="your@email.com"
                               value="<?php echo h($_POST['email'] ?? ''); ?>">
                        <p class="form-hint">Your email will not be published.</p>
                    </div>
                </div>
                
                <!-- Row: Location + Service -->
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    <div class="form-group">
                        <label><i class="fas fa-map-marker-alt"></i> Your Location</label>
                        <input type="text" name="location" 
                               placeholder="e.g., Nairobi, Mombasa, Kisumu"
                               value="<?php echo h($_POST['location'] ?? ''); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-cog"></i> Service You Used</label>
                        <select name="service_used">
                            <option value="">-- Select Service (Optional) --</option>
                            <?php foreach ($services as $srv): ?>
                                <option value="<?php echo h($srv['service_name']); ?>" 
                                    <?php echo ($_POST['service_used'] ?? '') === $srv['service_name'] ? 'selected' : ''; ?>>
                                    <?php echo h($srv['service_name']); ?>
                                </option>
                            <?php endforeach; ?>
                            <option value="Other" <?php echo ($_POST['service_used'] ?? '') === 'Other' ? 'selected' : ''; ?>>Other / Multiple Services</option>
                        </select>
                    </div>
                </div>
                
                <!-- Rating -->
                <div class="form-group">
                    <label><i class="fas fa-star"></i> Your Rating</label>
                    <div class="star-rating-input">
                        <?php $current_rating = intval($_POST['rating'] ?? 5); ?>
                        <input type="hidden" name="rating" id="ratingValue" value="<?php echo $current_rating; ?>">
                        <?php for ($i = 5; $i >= 1; $i--): ?>
                            <input type="radio" id="star<?php echo $i; ?>" name="rating_display" 
                                   value="<?php echo $i; ?>" 
                                   <?php echo $current_rating === $i ? 'checked' : ''; ?>
                                   onchange="document.getElementById('ratingValue').value = this.value; updateStarLabels(<?php echo $i; ?>);">
                            <label for="star<?php echo $i; ?>" title="<?php echo $i; ?> star<?php echo $i > 1 ? 's' : ''; ?>">
                                <i class="fas fa-star"></i>
                            </label>
                        <?php endfor; ?>
                        <span id="ratingLabel" style="margin-left: 12px; font-size: 0.9rem; color: var(--medium);">
                            <?php 
                            $labels = [1 => 'Poor', 2 => 'Fair', 3 => 'Good', 4 => 'Very Good', 5 => 'Excellent'];
                            echo $labels[$current_rating] ?? 'Excellent';
                            ?>
                        </span>
                    </div>
                </div>
                
                <!-- Testimonial Text -->
                <div class="form-group">
                    <label><i class="fas fa-quote-right"></i> Your Experience *</label>
                    <textarea name="quote" rows="6" required 
                              placeholder="Tell us about your experience with Moritech Cyberspace...&#10;&#10;• What service did you use?&#10;• How was the process?&#10;• How was the communication on WhatsApp?&#10;• Would you recommend us to others?&#10;&#10;(Minimum 20 characters)"
                              style="min-height: 160px; line-height: 1.6;"><?php echo h($_POST['quote'] ?? ''); ?></textarea>
                    <p class="form-hint">
                        <span id="charCount" style="color: var(--error);">0</span> / 20 characters minimum • 
                        <span id="wordCount">0</span> words
                    </p>
                </div>
                
                <!-- Submit -->
                <button type="submit" class="btn btn-primary btn-lg btn-block">
                    <i class="fas fa-paper-plane"></i> Submit Testimonial
                </button>
                
                <p style="text-align: center; margin-top: 16px; font-size: 0.85rem; color: var(--medium);">
                    <i class="fas fa-lock"></i> By submitting, you agree that your testimonial may be displayed on our website.
                </p>
            </form>
        </div>
        
        <?php endif; ?>
        
        <!-- Recent Approved Testimonials -->
        <?php if (!empty($approved_testimonials)): ?>
        <div style="margin-top: 40px;">
            <div class="section-title">
                <h2>Recent Testimonials</h2>
                <p>See what others are saying about Moritech Cyberspace</p>
            </div>
            
            <div class="testimonials-grid">
                <?php foreach ($approved_testimonials as $tm): 
                    $testimonial = [
                        'name' => $tm['name'],
                        'location' => $tm['location'],
                        'quote' => $tm['quote'],
                        'image' => $tm['image'] ?: '/static/img/testimonials/default-user.jpg',
                        'rating' => $tm['rating'],
                        'service' => $tm['service_used'],
                        'date' => date('F Y', strtotime($tm['submitted_at']))
                    ];
                    include __DIR__ . '/templates/testimonial-card.php';
                endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
        
    </div>
</section>

<script>
// Character counter
var quoteField = document.querySelector('textarea[name="quote"]');
var charCount = document.getElementById('charCount');
var wordCount = document.getElementById('wordCount');

if (quoteField) {
    quoteField.addEventListener('input', function() {
        var count = this.value.length;
        var words = this.value.trim() ? this.value.trim().split(/\s+/).length : 0;
        
        if (charCount) {
            charCount.textContent = count;
            charCount.style.color = count >= 20 ? 'var(--success)' : 'var(--error)';
        }
        if (wordCount) {
            wordCount.textContent = words;
        }
    });
    // Trigger on load
    quoteField.dispatchEvent(new Event('input'));
}

// Star rating labels
function updateStarLabels(rating) {
    var labels = ['', 'Poor', 'Fair', 'Good', 'Very Good', 'Excellent'];
    var labelEl = document.getElementById('ratingLabel');
    if (labelEl) {
        labelEl.textContent = labels[rating] || 'Excellent';
    }
}
</script>

<style>
.form-hint {
    font-size: 0.8rem;
    color: var(--medium);
    margin-top: 4px;
}

/* Star Rating Input */
.star-rating-input {
    display: flex;
    flex-direction: row-reverse;
    justify-content: flex-end;
    align-items: center;
    gap: 4px;
}

.star-rating-input input[type="radio"] {
    display: none;
}

.star-rating-input label {
    cursor: pointer;
    font-size: 2rem;
    color: var(--light);
    transition: color 0.2s ease, transform 0.2s ease;
}

.star-rating-input label:hover,
.star-rating-input label:hover ~ label,
.star-rating-input input[type="radio"]:checked ~ label {
    color: #F59E0B;
}

.star-rating-input label:hover {
    transform: scale(1.2);
}

/* Testimonials grid for bottom section */
.testimonials-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 20px;
}

@media (max-width: 768px) {
    .star-rating-input label {
        font-size: 1.6rem;
    }
}

@media (max-width: 480px) {
    .star-rating-input label {
        font-size: 1.4rem;
    }
}
</style>

<?php require_once __DIR__ . '/templates/footer.php'; ?>