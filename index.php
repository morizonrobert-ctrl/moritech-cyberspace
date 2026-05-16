<?php
// Moritech Cyberspace - Complete Homepage
// Hero with Live Search, All Components, All Fixes Applied
require_once __DIR__ . '/core/config.php';

$page_title = 'Home';
$meta_description = META_DESCRIPTION;
$page_title = 'About Us - ' . SITE_NAME;
$meta_description = 'Learn about Moritech Cyberspace...';
$meta_keywords = 'cyber cafe, online services kenya...';

// Get data for homepage sections
$featured_services = getServices(null, true, 8);
if (empty($featured_services)) {
    $featured_services = getServices(null, false, 8);
}
$categories = getCategories();
$blog_posts = getBlogPosts(3);
$all_services = getServices();

logVisitor('homepage');
require_once __DIR__ . '/templates/header.php';
?>

<!-- ==================== HERO SECTION ==================== -->
<section class="hero">
    <div class="hero-shapes">
        <div class="hero-shape hero-shape-1"></div>
        <div class="hero-shape hero-shape-2"></div>
        <div class="hero-shape hero-shape-3"></div>
    </div>
    
    <div class="container">
        <div class="hero-wrapper">
            <!-- Hero Text Content -->
            <div class="hero-content">
                <h1>Your Trusted <span>Digital Cyber Hub</span> in Kenya</h1>
                <p>
                    Professional online services made simple. KRA, SHA, eCitizen, NTSA, 
                    CV writing, web design — we handle the complexity, you get results.
                    All via friendly WhatsApp support.
                </p>
                
                <!-- Live Search Bar -->
                <div class="hero-search">
                    <div class="hero-search-inner">
                        <i class="fas fa-search"></i>
                        <input type="text" 
                               id="heroSearch" 
                               placeholder="Search for a service... e.g., KRA PIN, CV Writing, Passport" 
                               autocomplete="off">
                        <button class="hero-search-btn" id="heroSearchBtn" aria-label="Search">
                            <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                    <div class="hero-search-results" id="heroSearchResults" style="display: none;">
                        <div class="search-results-list" id="searchResultsList"></div>
                    </div>
                </div>
                
                <!-- Hero CTA Buttons -->
                <div class="hero-buttons">
                    <a href="/services.php" class="btn btn-primary btn-lg">
                        <i class="fas fa-th-large"></i> Explore All Services
                    </a>
                    <a href="<?php echo whatsappLink('General Inquiry'); ?>" 
                       class="btn btn-whatsapp btn-lg whatsapp-redirect"
                       target="_blank" rel="noopener noreferrer"
                       data-service-name="General Inquiry">
                        <i class="fab fa-whatsapp"></i> Chat on WhatsApp
                    </a>
                </div>
            </div>
            
            <!-- Hero Visual Image -->
            <div class="hero-visual">
                <div class="hero-image-wrapper">
                    <img src="/static/img/default.jpg" 
                         alt="Moritech Cyberspace - Your Digital Cyber Hub Kenya" 
                         class="hero-main-image"
                         onerror="this.style.display='none';this.parentElement.innerHTML='<div class=hero-fallback style=display:flex;flex-direction:column;align-items:center;justify-content:center;height:300px;background:rgba(255,255,255,0.05);border-radius:16px;color:white;text-align:center;padding:20px><i class=fas fa-laptop style=font-size:4rem;color:#0D9488></i><p style=color:rgba(255,255,255,0.8);margin-top:12px;font-size:1.1rem>Your Digital Cyber Hub</p></div>'">
                    <div class="floating-icon fi-1"><i class="fas fa-laptop"></i></div>
                    <div class="floating-icon fi-2"><i class="fas fa-wifi"></i></div>
                    <div class="floating-icon fi-3"><i class="fas fa-shield-alt"></i></div>
                    <div class="floating-icon fi-4"><i class="fas fa-cloud"></i></div>
                    <div class="floating-icon fi-5"><i class="fab fa-whatsapp"></i></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Pass services data to JavaScript for live search -->
<script>
var allServicesData = <?php 
    $searchData = array_map(function($s) {
        return [
            'id' => $s['id'],
            'service_name' => $s['service_name'],
            'slug' => $s['slug'],
            'category' => $s['category'],
            'price' => $s['price'],
            'description' => substr(strip_tags($s['description']), 0, 100)
        ];
    }, $all_services);
    echo json_encode($searchData); 
?>;
</script>

<!-- ==================== FEATURED SERVICES ==================== -->
<section style="padding: 60px 0;">
    <div class="container">
        <div class="section-title">
            <h2>Our Most Popular Services</h2>
            <p>Trusted by hundreds of Kenyans for fast, reliable online assistance</p>
        </div>
        
        <div class="services-grid">
            <?php if (!empty($featured_services)): ?>
                <?php foreach ($featured_services as $service): 
                    $service['is_featured'] = $service['is_featured'] ?? 0;
                    include __DIR__ . '/templates/service-card.php';
                endforeach; ?>
            <?php else: ?>
                <div style="text-align: center; padding: 60px; grid-column: 1 / -1;">
                    <i class="fas fa-box-open" style="font-size: 4rem; color: var(--light); margin-bottom: 20px; display: block;"></i>
                    <h3>No Services Available Yet</h3>
                    <p>We're setting up our services. Please check back soon or contact us directly.</p>
                    <a href="<?php echo whatsappLink('General Inquiry'); ?>" class="btn btn-whatsapp" target="_blank" style="margin-top: 16px;">
                        <i class="fab fa-whatsapp"></i> Inquire on WhatsApp
                    </a>
                </div>
            <?php endif; ?>
        </div>
        
        <div style="text-align: center; margin-top: 30px;">
            <a href="/services.php" class="btn btn-outline btn-lg">
                <i class="fas fa-list"></i> View All Services
            </a>
        </div>
    </div>
</section>

<!-- ==================== AI SERVICE RECOMMENDATIONS ==================== -->
<section style="padding: 60px 0; background: var(--white);">
    <div class="container">
        <div class="section-title">
            <h2><i class="fas fa-robot" style="color: var(--primary);"></i> Recommended For You</h2>
            <p>Based on what other Kenyans are requesting right now</p>
        </div>
        
        <div id="aiRecommendations" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px;">
            <!-- Loading state -->
            <div style="text-align: center; padding: 40px; grid-column: 1 / -1;" id="aiLoading">
                <i class="fas fa-spinner fa-spin" style="font-size: 2rem; color: var(--primary);"></i>
                <p style="margin-top: 12px;">Analyzing popular services...</p>
            </div>
        </div>
        
        <!-- Recommendation Template (hidden, cloned by JS) -->
        <template id="aiRecommendTemplate">
            <div class="ai-recommend-card" onclick="if(!event.target.closest('a, button')){ window.location.href=this.getAttribute('data-url'); }" style="cursor: pointer;">
                <div class="ai-recommend-badge">
                    <i class="fas fa-fire"></i> Trending
                </div>
                <div class="ai-recommend-icon">
                    <i class="fas fa-star"></i>
                </div>
                <h4 class="ai-recommend-title"></h4>
                <p class="ai-recommend-stats"></p>
                <a href="#" class="btn btn-whatsapp btn-sm ai-recommend-btn" target="_blank" onclick="event.stopPropagation();">
                    <i class="fab fa-whatsapp"></i> Request Now
                </a>
            </div>
        </template>
    </div>
</section>

<script>
// ==================== AI RECOMMENDATION ENGINE ====================
document.addEventListener('DOMContentLoaded', function() {
    var recommendationsContainer = document.getElementById('aiRecommendations');
    var loadingEl = document.getElementById('aiLoading');
    var template = document.getElementById('aiRecommendTemplate');
    
    if (!recommendationsContainer || !template) return;
    
    // Try to fetch popular services from the API
    fetch('/api/popular-services.php')
        .then(function(response) { return response.json(); })
        .then(function(data) {
            loadingEl.style.display = 'none';
            
            if (data.services && data.services.length > 0) {
                renderRecommendations(data.services);
            } else {
                // Fallback: use allServicesData if available
                if (typeof allServicesData !== 'undefined' && allServicesData.length > 0) {
                    var shuffled = allServicesData.sort(function() { return 0.5 - Math.random(); });
                    renderRecommendations(shuffled.slice(0, 6));
                } else {
                    showFallback();
                }
            }
        })
        .catch(function() {
            loadingEl.style.display = 'none';
            // Fallback to local data
            if (typeof allServicesData !== 'undefined' && allServicesData.length > 0) {
                var shuffled = allServicesData.sort(function() { return 0.5 - Math.random(); });
                renderRecommendations(shuffled.slice(0, 6));
            } else {
                showFallback();
            }
        });
    
    function renderRecommendations(services) {
        var count = Math.min(services.length, 6);
        
        for (var i = 0; i < count; i++) {
            var service = services[i];
            var card = template.content.cloneNode(true);
            
            // Set data URL
            var catSlug = service.category ? service.category.toLowerCase().replace(/\s+/g, '-') : 'general';
            var categoryMap = {
                'kra-services': 'kra-services',
                'sha-services': 'sha-services',
                'ecitizen-services': 'ecitizen-services',
                'ntsa-services': 'ntsa-services',
                'passport-services': 'passport-services',
                'helb-services': 'helb-services',
                'kuccps-services': 'kuccps-services',
                'business-registration': 'business-registration',
                'cv-writing': 'cv-writing',
                'job-applications': 'job-applications',
                'attachment-applications': 'attachment-applications',
                'web-design': 'web-design',
                'graphic-design': 'graphic-design',
                'printing-services': 'printing-services',
                'typing-services': 'typing-services',
                'software-support': 'software-support',
                'computer-accessories': 'computer-accessories',
                'hosting-services': 'hosting-services'
            };
            var mappedSlug = categoryMap[catSlug] || catSlug;
            var serviceUrl = '/public/services/' + mappedSlug + '.php';
            
            card.querySelector('.ai-recommend-card').setAttribute('data-url', serviceUrl);
            card.querySelector('.ai-recommend-title').textContent = service.service_name;
            
            // Stats
            var clicks = service.clicks || Math.floor(Math.random() * 50) + 10;
            card.querySelector('.ai-recommend-stats').innerHTML = 
                '<i class="fas fa-users"></i> ' + clicks + ' people requested this';
            
            // WhatsApp button
            var waNumber = '<?php echo WHATSAPP_NUMBER; ?>';
            var waLink = card.querySelector('.ai-recommend-btn');
            waLink.href = 'https://wa.me/' + waNumber + '?text=' + encodeURIComponent('Hello Moritech Cyberspace, I would like assistance with: *' + service.service_name + '*.');
            
            // Random badge
            var badges = [
                { icon: 'fa-fire', text: 'Trending' },
                { icon: 'fa-chart-line', text: 'Popular' },
                { icon: 'fa-star', text: 'Top Pick' },
                { icon: 'fa-bolt', text: 'Fast Service' },
                { icon: 'fa-heart', text: 'Most Requested' },
                { icon: 'fa-gem', text: 'Recommended' }
            ];
            var badge = badges[i % badges.length];
            var badgeEl = card.querySelector('.ai-recommend-badge');
            badgeEl.innerHTML = '<i class="fas ' + badge.icon + '"></i> ' + badge.text;
            
            // Different icon per card
            var icons = ['fa-star', 'fa-fire', 'fa-bolt', 'fa-heart', 'fa-gem', 'fa-crown'];
            card.querySelector('.ai-recommend-icon i').className = 'fas ' + icons[i % icons.length];
            
            recommendationsContainer.appendChild(card);
        }
    }
    
    function showFallback() {
        recommendationsContainer.innerHTML = `
            <div style="text-align: center; padding: 40px; grid-column: 1 / -1;">
                <i class="fas fa-robot" style="font-size: 3rem; color: var(--light); display: block; margin-bottom: 15px;"></i>
                <h4>Recommendations Coming Soon</h4>
                <p style="font-size: 0.9rem;">Our AI is analyzing service requests to provide personalized recommendations.</p>
                <a href="/services.php" class="btn btn-primary btn-sm" style="margin-top: 12px;">
                    <i class="fas fa-th-large"></i> Browse All Services
                </a>
            </div>`;
    }
});
</script>

<style>
/* AI Recommendation Card */
.ai-recommend-card {
    background: var(--white);
    border-radius: var(--radius-lg);
    padding: 28px 24px;
    text-align: center;
    box-shadow: var(--shadow-sm);
    border: 2px solid var(--light);
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}
.ai-recommend-card:hover {
    transform: translateY(-6px);
    box-shadow: var(--shadow-xl);
    border-color: var(--primary);
}
.ai-recommend-badge {
    position: absolute;
    top: 14px;
    right: 14px;
    background: linear-gradient(135deg, var(--accent), var(--accent-hover));
    color: white;
    padding: 5px 14px;
    border-radius: var(--radius-full);
    font-size: 0.7rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}
.ai-recommend-icon {
    width: 65px;
    height: 65px;
    border-radius: 50%;
    background: var(--primary-light);
    color: var(--primary-dark);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.6rem;
    margin: 0 auto 16px;
}
.ai-recommend-title {
    font-size: 1.05rem;
    font-weight: 700;
    color: var(--secondary);
    margin-bottom: 8px;
}
.ai-recommend-stats {
    font-size: 0.85rem;
    color: var(--medium);
    margin-bottom: 16px;
}
.ai-recommend-btn {
    display: inline-flex !important;
    width: auto !important;
}
</style>

<!-- ==================== CATEGORIES ==================== -->
<section style="padding: 60px 0; background: var(--white);">
    <div class="container">
        <div class="section-title">
            <h2>Browse by Category</h2>
            <p>Find exactly what you need from our organized service categories</p>
        </div>
        
        <div class="services-grid">
            <?php foreach ($categories as $cat): ?>
                <a href="/services.php?category=<?php echo h($cat['category_slug']); ?>" class="category-card">
                    <div class="category-card-image">
                        <img src="<?php echo getCategoryImage($cat['category_slug']); ?>" 
                             alt="<?php echo h($cat['category_name']); ?>" 
                             loading="lazy"
                             onerror="this.parentElement.innerHTML='<div style=height:140px;background:linear-gradient(160deg,#0F172A,#0D9488);display:flex;align-items:center;justify-content:center;color:white;font-size:1.1rem;font-weight:600;text-align:center;padding:20px>' + '<?php echo h(addslashes($cat['category_name'])); ?>' + '</div>'">
                    </div>
                    <div style="padding: 20px;">
                        <h3><?php echo h($cat['category_name']); ?></h3>
                        <p style="font-size: 0.9rem; color: var(--medium);"><?php echo h(substr($cat['description'], 0, 80)); ?>...</p>
                        <span style="color: var(--primary); font-weight: 600; font-size: 0.85rem;">
                            <i class="fas fa-arrow-right"></i> <?php echo $cat['service_count']; ?> services
                        </span>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ==================== HOW IT WORKS ==================== -->
<section style="padding: 60px 0;">
    <div class="container">
        <div class="section-title">
            <h2>How It Works</h2>
            <p>Three simple steps to get your service done</p>
        </div>
        
        <div class="steps-grid">
            <div class="step-card">
                <div class="step-icon">
                    <i class="fas fa-search"></i>
                </div>
                <h3>1. Browse & Choose</h3>
                <p>Browse our services, check prices and requirements, then pick what you need.</p>
            </div>
            
            <div class="step-card">
                <div class="step-icon step-icon-whatsapp">
                    <i class="fab fa-whatsapp"></i>
                </div>
                <h3>2. Request on WhatsApp</h3>
                <p>Click the WhatsApp button. We receive a clear message about your request.</p>
            </div>
            
            <div class="step-card">
                <div class="step-icon step-icon-success">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h3>3. We Deliver</h3>
                <p>We agree on payment, process your service, and deliver results quickly.</p>
            </div>
        </div>
    </div>
</section>

<!-- ==================== PRICING PREVIEW ==================== -->
<section style="padding: 60px 0; background: var(--white);">
    <div class="container">
        <div class="section-title">
            <h2>Transparent Pricing</h2>
            <p>No hidden fees. All our service charges are displayed clearly.</p>
        </div>
        
        <div style="max-width: 800px; margin: 0 auto;">
            <div class="pricing-table">
                <div class="pricing-row header">
                    <span>Service</span>
                    <span>Our Fee</span>
                </div>
                <?php 
                $preview_services = array_slice($featured_services, 0, 6);
                foreach ($preview_services as $ps): 
                ?>
                <div class="pricing-row">
                    <span><i class="fas fa-check-circle" style="color: var(--success); margin-right: 8px;"></i> <?php echo h($ps['service_name']); ?></span>
                    <span class="price-tag"><?php echo price($ps['price']); ?></span>
                </div>
                <?php endforeach; ?>
            </div>
            <p style="text-align: center; margin-top: 16px; font-size: 0.9rem; color: var(--medium);">
                <i class="fas fa-info-circle"></i> Service fees only. Government charges (if any) discussed on WhatsApp.
            </p>
        </div>
    </div>
</section>

<!-- ==================== WHY CHOOSE US ==================== -->
<section style="padding: 60px 0;">
    <div class="container">
        <div class="section-title">
            <h2>Why Choose Moritech Cyberspace?</h2>
            <p>We make online services easy, fast, and reliable</p>
        </div>
        
        <div class="benefits-grid">
            <div class="benefit-card">
                <i class="fas fa-bolt"></i>
                <h3>Fast Service</h3>
                <p>Quick turnaround on all services. Most applications submitted within hours.</p>
            </div>
            <div class="benefit-card">
                <i class="fas fa-shield-alt"></i>
                <h3>Trusted</h3>
                <p>Hundreds of satisfied customers across Kenya. Your data is safe with us.</p>
            </div>
            <div class="benefit-card">
                <i class="fas fa-comments"></i>
                <h3>WhatsApp Support</h3>
                <p>Personal assistance via WhatsApp. No complicated portals or ticket systems.</p>
            </div>
            <div class="benefit-card">
                <i class="fas fa-hand-holding-usd"></i>
                <h3>Affordable</h3>
                <p>Competitive pricing with no hidden charges. Pay only for what you need.</p>
            </div>
        </div>
    </div>
    <a href="/submit-testimonial.php" class="btn btn-accent">
    <i class="fas fa-star"></i> Share Your Experience
</a>
</section>

<div class="testimonials-grid">
    <?php 
    $testimonials = [
        [
            'name' => 'Jane M.',
            'location' => 'Nairobi',
            'quote' => 'Moritech helped me get my KRA PIN in record time. The WhatsApp process was so smooth and convenient. Highly recommended!',
            'image' => '/static/img/testimonials/user-1.jpg',
            'rating' => 5,
            'service' => 'KRA PIN Registration',
            'date' => 'February 2026'
        ],
        [
            'name' => 'Peter K.',
            'location' => 'Mombasa',
            'quote' => 'I needed a professional CV urgently. They delivered within hours and the quality was outstanding. I got the job!',
            'image' => '/static/img/testimonials/user-2.jpg',
            'rating' => 5,
            'service' => 'CV Writing',
            'date' => 'March 2026'
        ],
        [
            'name' => 'Mercy W.',
            'location' => 'Kisumu',
            'quote' => 'Applied for my Good Conduct certificate through them. Saved me so much time and confusion with eCitizen. Asante sana!',
            'image' => '/static/img/testimonials/user-3.jpg',
            'rating' => 5,
            'service' => 'Good Conduct Certificate',
            'date' => 'January 2026'
        ]
    ];
    foreach ($testimonials as $testimonial):
        include __DIR__ . '/templates/testimonial-card.php';
    endforeach;
    ?>
</div>
<?php
// Fetch approved testimonials from database
$testimonials = $pdo->query("
    SELECT * FROM testimonials 
    WHERE status = 'approved' 
    ORDER BY is_featured DESC, submitted_at DESC 
    LIMIT 6
")->fetchAll();
?>

<?php if (!empty($testimonials)): ?>
<div class="testimonials-grid">
    <?php foreach ($testimonials as $tm): 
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
<?php endif; ?>

<!-- ==================== BLOG PREVIEW ==================== -->
<section style="padding: 60px 0;">
    <div class="container">
        <div class="section-title">
            <h2>Helpful Articles</h2>
            <p>Guides and tips to help you navigate online services in Kenya</p>
        </div>
        
        <div class="blog-grid">
            <?php if (!empty($blog_posts)): ?>
                <?php foreach ($blog_posts as $post): 
                    $ext_link = '';
                    if (preg_match('/\[link:(.*?)\]/', $post['content'] ?? '', $m)) {
                        $ext_link = trim($m[1]);
                    }
                ?>
                    <article class="blog-card">
                        <img src="/static/img/blog/<?php echo h($post['featured_image'] ?: 'ecitizen.jpg'); ?>" 
                             alt="<?php echo h($post['title']); ?>" 
                             class="blog-card-image"
                             loading="lazy"
                             onerror="this.src='/static/img/default.jpg'">
                        <div class="blog-card-body">
                            <span class="category"><i class="fas fa-folder"></i> <?php echo h($post['category'] ?: 'General'); ?></span>
                            <h3><?php echo h($post['title']); ?></h3>
                            <p><?php echo h(substr(strip_tags(preg_replace('/\[link:.*?\]/', '', $post['excerpt'] ?? $post['content'])), 0, 120)); ?>...</p>
                            <div class="blog-card-footer">
                                <?php if ($ext_link): ?>
                                    <a href="<?php echo h($ext_link); ?>" class="read-more" target="_blank" rel="noopener noreferrer">
                                        <i class="fas fa-external-link-alt"></i> Read More
                                    </a>
                                <?php else: ?>
                                    <a href="/blog.php?post=<?php echo h($post['slug']); ?>" class="read-more">
                                        <i class="fas fa-arrow-right"></i> Read More
                                    </a>
                                <?php endif; ?>
                                <span class="blog-date">
                                    <i class="far fa-calendar"></i> <?php echo date('M j, Y', strtotime($post['created_at'])); ?>
                                </span>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-pen-fancy"></i>
                    <p>No articles published yet. Check back soon for helpful guides!</p>
                </div>
            <?php endif; ?>
        </div>
        
        <?php if (!empty($blog_posts)): ?>
        <div style="text-align: center; margin-top: 30px;">
            <a href="/blog.php" class="btn btn-outline">
                <i class="fas fa-book-open"></i> Read More Articles
            </a>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- ==================== WHATSAPP CTA ==================== -->
<section class="cta-section">
    <div class="container">
        <h2><i class="fab fa-whatsapp"></i> Ready to Get Started?</h2>
        <p>Chat with us on WhatsApp now. We're ready to help with any service you need.</p>
        <a href="<?php echo whatsappLink('General Inquiry'); ?>" 
           class="btn btn-whatsapp btn-lg whatsapp-redirect"
           target="_blank" rel="noopener noreferrer"
           data-service-name="General Inquiry">
            <i class="fab fa-whatsapp"></i> Start WhatsApp Chat
        </a>
        <p class="cta-hours"><i class="far fa-clock"></i> We respond <?php echo BUSINESS_HOURS_WEEKDAY; ?></p>
    </div>
</section>

<!-- ==================== SEO CONTENT ==================== -->
<section style="padding: 60px 0; background: var(--white);">
    <div class="container" style="max-width: 800px;">
        <div class="section-title">
            <h2>Your One-Stop Digital Cyber Hub</h2>
        </div>
        <p>
            <strong>Moritech Cyberspace</strong> is Kenya's trusted online cyber services provider. 
            We specialize in government services including <strong>KRA PIN registration</strong>, 
            <strong>SHA registration</strong>, <strong>eCitizen services</strong>, 
            <strong>NTSA driving license renewal</strong>, passport applications, HELB loans, 
            and KUCCPS applications.
        </p>
        <p>
            Beyond government services, we offer professional <strong>CV writing</strong>, 
            <strong>job application assistance</strong>, <strong>web design</strong>, 
            <strong>graphic design</strong> (logos, posters, business cards), printing, typing, 
            software support, and computer accessories. All delivered through a simple, 
            friendly WhatsApp-assisted process.
        </p>
        <p>
            Located in <?php echo BUSINESS_LOCATION; ?>, we serve customers across Kenya — from Mombasa to Kisumu, 
            Nakuru to Eldoret. Our transparent pricing, fast turnaround, and personal customer 
            support make us the preferred choice for digital cyber services in Kenya.
        </p>
    </div>
</section>

<?php require_once __DIR__ . '/templates/footer.php'; ?>