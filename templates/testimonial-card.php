<?php
// Moritech Cyberspace - Reusable Testimonial Card Component
// Pass $testimonial array with: name, location, quote, image (optional), rating (optional), service (optional)

// ==================== SAFETY CHECK ====================
if (!isset($testimonial) || !is_array($testimonial)) {
    return;
}

// Default values
$testimonial_name     = $testimonial['name'] ?? 'Happy Customer';
$testimonial_location = $testimonial['location'] ?? 'Kenya';
$testimonial_quote    = $testimonial['quote'] ?? $testimonial['text'] ?? '';
$testimonial_image    = $testimonial['image'] ?? '/static/img/testimonials/default-user.jpg';
$testimonial_rating   = $testimonial['rating'] ?? 5;
$testimonial_service  = $testimonial['service'] ?? '';
$testimonial_date     = $testimonial['date'] ?? '';

// Ensure rating is between 1-5
$testimonial_rating = max(1, min(5, intval($testimonial_rating)));

// Prepare safe strings
$nameSafe     = htmlspecialchars($testimonial_name, ENT_QUOTES, 'UTF-8');
$locationSafe = htmlspecialchars($testimonial_location, ENT_QUOTES, 'UTF-8');
$quoteSafe    = htmlspecialchars($testimonial_quote, ENT_QUOTES, 'UTF-8');
$serviceSafe  = htmlspecialchars($testimonial_service, ENT_QUOTES, 'UTF-8');

// Initials for avatar fallback
$initials = '';
$nameParts = explode(' ', $testimonial_name);
if (count($nameParts) >= 2) {
    $initials = strtoupper(substr($nameParts[0], 0, 1) . substr($nameParts[count($nameParts) - 1], 0, 1));
} else {
    $initials = strtoupper(substr($testimonial_name, 0, 2));
}
?>

<div class="testimonial-card">
    <!-- Quote Icon -->
    <div class="testimonial-quote-icon">
        <i class="fas fa-quote-right"></i>
    </div>
    
    <!-- Testimonial Text -->
    <blockquote class="testimonial-text">
        "<?php echo $quoteSafe; ?>"
    </blockquote>
    
    <!-- Rating Stars -->
    <?php if ($testimonial_rating > 0): ?>
    <div class="testimonial-rating">
        <?php for ($i = 1; $i <= 5; $i++): ?>
            <i class="fas fa-star<?php echo $i <= $testimonial_rating ? ' filled' : ''; ?>"></i>
        <?php endfor; ?>
    </div>
    <?php endif; ?>
    
    <!-- Author Info -->
    <div class="testimonial-author">
        <!-- Avatar -->
        <div class="testimonial-avatar">
            <img src="<?php echo $testimonial_image; ?>" 
                 alt="<?php echo $nameSafe; ?>" 
                 loading="lazy"
                 onerror="this.style.display='none'; this.parentElement.innerHTML='<span class=avatar-initials><?php echo $initials; ?></span>';">
        </div>
        
        <!-- Author Details -->
        <div class="testimonial-author-info">
            <h4 class="testimonial-name"><?php echo $nameSafe; ?></h4>
            <span class="testimonial-location">
                <i class="fas fa-map-marker-alt"></i> <?php echo $locationSafe; ?>
            </span>
            <?php if ($testimonial_service): ?>
                <span class="testimonial-service">
                    <i class="fas fa-check-circle"></i> <?php echo $serviceSafe; ?>
                </span>
            <?php endif; ?>
            <?php if ($testimonial_date): ?>
                <span class="testimonial-date">
                    <i class="far fa-calendar"></i> <?php echo htmlspecialchars($testimonial_date, ENT_QUOTES, 'UTF-8'); ?>
                </span>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Verified Badge -->
    <div class="testimonial-verified">
        <i class="fas fa-shield-check"></i> Verified Customer
    </div>
</div>

<style>
/* ==================== TESTIMONIAL CARD ==================== */
.testimonial-card {
    background: var(--white);
    border-radius: var(--radius-lg);
    padding: 32px 28px 24px;
    box-shadow: var(--shadow-sm);
    border: 1px solid var(--light);
    position: relative;
    transition: all 0.3s ease;
    display: flex;
    flex-direction: column;
}

.testimonial-card:hover {
    transform: translateY(-4px);
    box-shadow: var(--shadow-lg);
    border-color: var(--primary);
}

/* Quote Icon */
.testimonial-quote-icon {
    position: absolute;
    top: 16px;
    right: 20px;
    font-size: 2.5rem;
    color: var(--primary);
    opacity: 0.12;
    line-height: 1;
}

/* Testimonial Text */
.testimonial-text {
    font-size: 0.95rem;
    line-height: 1.7;
    color: var(--dark);
    font-style: italic;
    margin-bottom: 16px;
    flex-grow: 1;
    quotes: none;
}

/* Rating Stars */
.testimonial-rating {
    margin-bottom: 16px;
    display: flex;
    gap: 3px;
}

.testimonial-rating i {
    font-size: 1rem;
    color: var(--light);
    transition: color 0.2s ease;
}

.testimonial-rating i.filled {
    color: #F59E0B;
}

/* Author Section */
.testimonial-author {
    display: flex;
    align-items: center;
    gap: 14px;
    padding-top: 16px;
    border-top: 1px solid var(--light);
}

/* Avatar */
.testimonial-avatar {
    width: 56px;
    height: 56px;
    min-width: 56px;
    border-radius: 50%;
    overflow: hidden;
    background: linear-gradient(135deg, var(--primary), var(--primary-dark));
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: var(--shadow-sm);
}

.testimonial-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.avatar-initials {
    color: var(--white);
    font-size: 1.1rem;
    font-weight: 700;
    letter-spacing: 0.02em;
}

/* Author Info */
.testimonial-author-info {
    flex: 1;
    min-width: 0;
}

.testimonial-name {
    font-size: 1rem;
    font-weight: 700;
    color: var(--secondary);
    margin: 0 0 4px 0;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.testimonial-location {
    font-size: 0.8rem;
    color: var(--medium);
    display: block;
    margin-bottom: 2px;
}

.testimonial-location i {
    color: var(--error);
    font-size: 0.7rem;
}

.testimonial-service {
    font-size: 0.78rem;
    color: var(--primary-dark);
    display: block;
    margin-bottom: 2px;
    font-weight: 500;
}

.testimonial-service i {
    color: var(--success);
}

.testimonial-date {
    font-size: 0.75rem;
    color: var(--medium);
    display: block;
}

/* Verified Badge */
.testimonial-verified {
    margin-top: 12px;
    text-align: center;
    font-size: 0.75rem;
    color: var(--success);
    font-weight: 600;
    padding: 6px 12px;
    background: var(--success-light);
    border-radius: var(--radius-full);
    display: inline-flex;
    align-items: center;
    gap: 6px;
    align-self: center;
}

.testimonial-verified i {
    font-size: 0.85rem;
}

/* ==================== RESPONSIVE ==================== */
@media (max-width: 768px) {
    .testimonial-card {
        padding: 24px 20px 20px;
    }
    
    .testimonial-avatar {
        width: 48px;
        height: 48px;
        min-width: 48px;
    }
    
    .testimonial-text {
        font-size: 0.9rem;
    }
}

@media (max-width: 480px) {
    .testimonial-card {
        padding: 20px 16px 16px;
    }
    
    .testimonial-quote-icon {
        font-size: 2rem;
        top: 12px;
        right: 14px;
    }
}
</style>