<?php
// Moritech Cyberspace - Reusable Service Card Component
// $service array MUST be defined before including this file

// ==================== SAFETY CHECK ====================
if (!isset($service) || !is_array($service) || empty($service['id'])) {
    return;
}

// Build category slug from category name
$catSlug = strtolower(str_replace(' ', '-', $service['category']));

// Map category names to their slugs
$categorySlugMap = [
    'KRA Services'          => 'kra-services',
    'SHA Services'          => 'sha-services',
    'eCitizen Services'     => 'ecitizen-services',
    'NTSA Services'         => 'ntsa-services',
    'Passport Services'     => 'passport-services',
    'HELB Services'         => 'helb-services',
    'KUCCPS Services'       => 'kuccps-services',
    'Business Registration' => 'business-registration',
    'CV Writing'            => 'cv-writing',
    'Job Applications'      => 'job-applications',
    'Attachment Applications'=> 'attachment-applications',
    'Web Design'            => 'web-design',
    'Graphic Design'        => 'graphic-design',
    'Printing Services'     => 'printing-services',
    'Typing Services'       => 'typing-services',
    'Software Support'      => 'software-support',
    'Computer Accessories'  => 'computer-accessories',
    'Hosting Services'      => 'hosting-services',
];

$catSlug = isset($categorySlugMap[$service['category']]) ? $categorySlugMap[$service['category']] : $catSlug;

// Build the link to the individual service category page
$servicePageUrl = '/public/services/' . $catSlug . '.php';

// Build image path
$imgExtensions = ['jpg', 'jpeg', 'png', 'webp'];
$imgPath = '/static/img/services/default.jpg';

foreach ($imgExtensions as $ext) {
    $checkPath = __DIR__ . '/../static/img/services/' . $service['slug'] . '.' . $ext;
    if (file_exists($checkPath)) {
        $imgPath = '/static/img/services/' . $service['slug'] . '.' . $ext;
        break;
    }
}

if ($imgPath === '/static/img/services/default.jpg') {
    foreach ($imgExtensions as $ext) {
        $checkPath = __DIR__ . '/../static/img/services/' . $catSlug . '.' . $ext;
        if (file_exists($checkPath)) {
            $imgPath = '/static/img/services/' . $catSlug . '.' . $ext;
            break;
        }
    }
}

// Prepare safe strings
$serviceNameSafe = htmlspecialchars($service['service_name'], ENT_QUOTES, 'UTF-8');
$serviceNameShort = htmlspecialchars(substr($service['service_name'], 0, 25), ENT_QUOTES, 'UTF-8');
$servicePrice = isset($service['price']) ? price($service['price']) : 'Ksh 0';
$serviceDesc = htmlspecialchars(substr($service['description'] ?? '', 0, 100), ENT_QUOTES, 'UTF-8');
$serviceReqs = !empty($service['requirements']) ? htmlspecialchars($service['requirements'], ENT_QUOTES, 'UTF-8') : '';

// Contact info
$whatsappNumber = defined('WHATSAPP_NUMBER') ? WHATSAPP_NUMBER : '254707363096';
$emailAddress = 'info@moritech.co.ke';
$phoneNumber = defined('BUSINESS_PHONE') ? BUSINESS_PHONE : '0707363096';
$whatsappMessage = urlencode("Hello Moritech Cyberspace, I would like assistance with: *{$service['service_name']}*.");
$emailSubject = urlencode("Inquiry: {$service['service_name']}");
$emailBody = urlencode("Hello Moritech Cyberspace,\r\n\r\nI would like assistance with: {$service['service_name']}\r\n\r\nPlease provide more details on requirements and process.\r\n\r\nThank you.");
?>

<div class="service-card <?php echo !empty($service['is_featured']) ? 'featured' : ''; ?>" 
     data-category="<?php echo htmlspecialchars($service['category'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
     data-href="<?php echo $servicePageUrl; ?>"
     onclick="if(!event.target.closest('a, button')){ window.location.href='<?php echo $servicePageUrl; ?>'; }"
     style="cursor: pointer;">
    
    <!-- Service Image -->
    <div class="service-card-image">
        <img src="<?php echo $imgPath; ?>" 
             alt="<?php echo $serviceNameSafe; ?>" 
             loading="lazy"
             onerror="this.style.display='none';this.parentElement.style.background='linear-gradient(160deg,#0F172A,#0D9488)';this.parentElement.style.display='flex';this.parentElement.style.alignItems='center';this.parentElement.style.justifyContent='center';this.parentElement.style.color='white';this.parentElement.style.fontWeight='600';this.parentElement.style.textAlign='center';this.parentElement.style.padding='20px';this.parentElement.innerHTML='<span>'+'<?php echo $serviceNameShort; ?>'+'</span>';">
    </div>
    
    <!-- Service Body -->
    <div class="service-card-body">
        <span class="price">
            <i class="fas fa-tag"></i> <?php echo $servicePrice; ?>
        </span>
        
        <h3>
            <a href="<?php echo $servicePageUrl; ?>" style="color: inherit; text-decoration: none;">
                <?php echo $serviceNameSafe; ?>
            </a>
        </h3>
        
        <p><?php echo $serviceDesc; ?>...</p>
        
        <?php if ($serviceReqs): ?>
            <p class="requirements">
                <i class="fas fa-list-check"></i> <strong>Requirements:</strong> <?php echo $serviceReqs; ?>
            </p>
        <?php endif; ?>
        
        <!-- Action Buttons -->
        <div class="service-actions">
            <!-- WhatsApp Button -->
            <a href="https://wa.me/<?php echo $whatsappNumber; ?>?text=<?php echo $whatsappMessage; ?>" 
               class="btn btn-whatsapp btn-block whatsapp-redirect" 
               target="_blank" 
               rel="noopener noreferrer"
               data-service-name="<?php echo $serviceNameSafe; ?>"
               data-service-id="<?php echo $service['id']; ?>"
               title="Chat on WhatsApp"
               onclick="event.stopPropagation();">
                <i class="fab fa-whatsapp"></i> WhatsApp
            </a>
            
            <!-- Email + Call Row -->
            <div class="service-actions-secondary">
                <a href="mailto:<?php echo $emailAddress; ?>?subject=<?php echo $emailSubject; ?>&body=<?php echo $emailBody; ?>" 
                   class="btn btn-email btn-sm"
                   title="Send Email"
                   onclick="event.stopPropagation();">
                    <i class="fas fa-envelope"></i> Email
                </a>
                
                <a href="tel:<?php echo str_replace(' ', '', $phoneNumber); ?>" 
                   class="btn btn-call btn-sm"
                   title="Call Now"
                   onclick="event.stopPropagation();">
                    <i class="fas fa-phone"></i> Call
                </a>
            </div>
        </div>
    </div>
</div>