<?php
// Moritech Cyberspace - Reusable Pricing Table Component
// Pass $pricing_services array with: service_name, price, description (optional)
// Or it will auto-fetch featured services if not provided

if (!isset($pricing_services) || empty($pricing_services)) {
    // Auto-fetch featured services if none provided
    $pricing_services = getServices(null, true, 8);
    if (empty($pricing_services)) {
        $pricing_services = getServices(null, false, 6);
    }
}

// Pricing table settings
$show_description = $show_description ?? false;
$highlight_first = $highlight_first ?? true;
$currency = CURRENCY_SYMBOL;
?>

<div class="pricing-container">
    <?php if (!empty($pricing_title)): ?>
        <div class="section-title">
            <h2><?php echo h($pricing_title); ?></h2>
            <?php if (!empty($pricing_subtitle)): ?>
                <p><?php echo h($pricing_subtitle); ?></p>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <div class="pricing-table-wrapper">
        <div class="pricing-table">
            <!-- Table Header -->
            <div class="pricing-row pricing-header">
                <span class="pricing-col-service">
                    <i class="fas fa-cogs"></i> Service
                </span>
                <?php if ($show_description): ?>
                    <span class="pricing-col-desc">
                        <i class="fas fa-info-circle"></i> Description
                    </span>
                <?php endif; ?>
                <span class="pricing-col-price">
                    <i class="fas fa-tag"></i> Our Fee
                </span>
                <span class="pricing-col-action">
                    <i class="fab fa-whatsapp"></i> Action
                </span>
            </div>

            <!-- Table Body -->
            <?php 
            $index = 0;
            foreach ($pricing_services as $ps): 
                $index++;
                $is_first = $index === 1 && $highlight_first;
                $service_name = is_array($ps) ? ($ps['service_name'] ?? $ps['name'] ?? '') : $ps;
                $service_price = is_array($ps) ? ($ps['price'] ?? 0) : 0;
                $service_desc = is_array($ps) ? ($ps['description'] ?? '') : '';
                $service_slug = is_array($ps) ? ($ps['slug'] ?? '') : '';
            ?>
                <div class="pricing-row <?php echo $is_first ? 'pricing-highlight' : ''; ?>">
                    <span class="pricing-col-service">
                        <?php if ($is_first): ?>
                            <span class="popular-badge">Popular</span>
                        <?php endif; ?>
                        <i class="fas fa-check-circle" style="color: var(--success);"></i>
                        <strong><?php echo h($service_name); ?></strong>
                    </span>
                    
                    <?php if ($show_description): ?>
                        <span class="pricing-col-desc">
                            <?php echo h(substr($service_desc, 0, 60)); ?>...
                        </span>
                    <?php endif; ?>
                    
                    <span class="pricing-col-price">
                        <span class="price-value"><?php echo $currency . ' ' . number_format($service_price, PRICE_DECIMALS); ?></span>
                        <?php if ($is_first): ?>
                            <span class="best-value-badge">Best Value</span>
                        <?php endif; ?>
                    </span>
                    
                    <span class="pricing-col-action">
                        <a href="https://wa.me/<?php echo WHATSAPP_NUMBER; ?>?text=<?php echo urlencode("Hello Moritech Cyberspace, I would like assistance with: *{$service_name}*."); ?>" 
                           class="btn btn-whatsapp btn-sm whatsapp-redirect"
                           target="_blank" 
                           rel="noopener noreferrer"
                           data-service-name="<?php echo h($service_name); ?>">
                            <i class="fab fa-whatsapp"></i> Request
                        </a>
                    </span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <?php if (!empty($pricing_note)): ?>
        <p class="pricing-note">
            <i class="fas fa-info-circle"></i> <?php echo h($pricing_note); ?>
        </p>
    <?php endif; ?>
</div>

<style>
/* ==================== PRICING TABLE ==================== */
.pricing-container {
    max-width: 900px;
    margin: 0 auto;
}

.pricing-table-wrapper {
    background: var(--white);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-md);
    overflow: hidden;
    border: 1px solid var(--light);
}

.pricing-table {
    width: 100%;
}

.pricing-row {
    display: flex;
    align-items: center;
    padding: 16px 20px;
    border-bottom: 1px solid var(--light);
    transition: background 0.15s ease;
    gap: 12px;
}

.pricing-row:last-child {
    border-bottom: none;
}

.pricing-row:hover {
    background: var(--off-white);
}

/* Header */
.pricing-header {
    background: linear-gradient(135deg, var(--secondary), var(--secondary-light));
    color: var(--white);
    font-weight: 700;
    font-size: 0.85rem;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    padding: 16px 20px;
    position: sticky;
    top: 0;
    z-index: 2;
}

.pricing-header .pricing-col-service,
.pricing-header .pricing-col-desc,
.pricing-header .pricing-col-price,
.pricing-header .pricing-col-action {
    color: var(--white);
}

/* Highlighted Row */
.pricing-highlight {
    background: var(--primary-light);
    border-left: 4px solid var(--primary);
    position: relative;
}

.pricing-highlight:hover {
    background: #B8F0E8;
}

/* Columns */
.pricing-col-service {
    flex: 2;
    min-width: 150px;
    display: flex;
    align-items: center;
    gap: 8px;
    position: relative;
}

.pricing-col-desc {
    flex: 2;
    min-width: 120px;
    font-size: 0.85rem;
    color: var(--medium);
}

.pricing-col-price {
    flex: 1;
    min-width: 100px;
    text-align: center;
    font-weight: 700;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 4px;
}

.price-value {
    font-size: 1.1rem;
    color: var(--primary-dark);
    white-space: nowrap;
}

.pricing-col-action {
    flex: 1;
    min-width: 100px;
    text-align: right;
    display: flex;
    justify-content: flex-end;
}

/* Badges */
.popular-badge {
    position: absolute;
    top: -8px;
    left: -8px;
    background: linear-gradient(135deg, var(--accent), var(--accent-hover));
    color: var(--white);
    padding: 2px 8px;
    border-radius: var(--radius-full);
    font-size: 0.6rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    white-space: nowrap;
}

.best-value-badge {
    display: inline-block;
    background: var(--success-light);
    color: #065F46;
    padding: 2px 8px;
    border-radius: var(--radius-full);
    font-size: 0.65rem;
    font-weight: 700;
    white-space: nowrap;
}

/* Note */
.pricing-note {
    text-align: center;
    margin-top: 16px;
    font-size: 0.9rem;
    color: var(--medium);
    padding: 12px 20px;
    background: var(--off-white);
    border-radius: var(--radius-md);
}

/* ==================== RESPONSIVE ==================== */
@media (max-width: 768px) {
    .pricing-row {
        flex-wrap: wrap;
        padding: 14px 16px;
        gap: 8px;
    }
    
    .pricing-header {
        display: none; /* Hide header on mobile */
    }
    
    .pricing-col-service {
        flex: 1 1 100%;
        min-width: 100%;
    }
    
    .pricing-col-desc {
        flex: 1 1 100%;
        min-width: 100%;
        padding-left: 24px;
    }
    
    .pricing-col-price {
        flex: 1;
        text-align: left;
        flex-direction: row;
        gap: 8px;
    }
    
    .pricing-col-action {
        flex: 1;
        justify-content: flex-start;
    }
    
    .popular-badge {
        position: static;
        margin-right: 8px;
    }
}

@media (max-width: 480px) {
    .pricing-col-price {
        flex: 1 1 100%;
    }
    
    .pricing-col-action {
        flex: 1 1 100%;
        justify-content: stretch;
    }
    
    .pricing-col-action .btn {
        width: 100%;
        justify-content: center;
    }
}
</style>