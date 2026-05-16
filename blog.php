<?php
// Moritech Cyberspace - Blog Listing
require_once __DIR__ . '/core/config.php';
$page_title = 'Blog - ' . SITE_NAME;

$meta_description = 'Read helpful guides and tips about online services in Kenya. KRA, SHA, eCitizen, NTSA, passport applications and more.';

// Get all published blog posts
$blog_posts = getBlogPosts(50);
logVisitor('blog');
require_once __DIR__ . '/templates/header.php';
?>

<style>
    /* Kenya Flag Colors */
    :root {
        --kenya-black: #000000;
        --kenya-red: #BB133E;
        --kenya-green: #006600;
        --kenya-white: #FFFFFF;
    }
    
    /* Blog Banner - Kenya Flag Inspired */
    .blog-banner-kenya {
        background: linear-gradient(180deg, 
            var(--kenya-black) 0%, 
            var(--kenya-black) 25%, 
            var(--kenya-red) 25%, 
            var(--kenya-red) 50%, 
            var(--kenya-green) 50%, 
            var(--kenya-green) 75%,
            var(--kenya-white) 75%,
            var(--kenya-white) 100%
        );
        position: relative;
        padding: 50px 0;
        text-align: center;
        overflow: hidden;
    }
    
    .blog-banner-kenya::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.75);
        backdrop-filter: blur(2px);
    }
    
    .blog-banner-kenya .container {
        position: relative;
        z-index: 1;
    }
    
    .blog-banner-kenya h1 {
        color: var(--white);
        font-size: 2.5rem;
        margin-bottom: 10px;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
    }
    
    .blog-banner-kenya p {
        color: rgba(255,255,255,0.9);
        font-size: 1.1rem;
    }
    
    .blog-banner-kenya .shield-icon {
        display: block;
        font-size: 3rem;
        margin-bottom: 15px;
        animation: bounce 2s infinite;
    }
    
    @keyframes bounce {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }
    
    /* Blog Card - Kenya Border Accent */
    .blog-card-kenya {
        border-left: 4px solid var(--kenya-red);
        transition: all 0.3s ease;
    }
    
    .blog-card-kenya:hover {
        border-left-color: var(--kenya-green);
        border-left-width: 6px;
    }
    
    /* Category Chips - Kenya Colors */
    .blog-category-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 10px 20px;
        background: var(--off-white);
        border: 2px solid var(--light);
        border-radius: var(--radius-full);
        font-size: 0.9rem;
        font-weight: 500;
        color: var(--medium);
        cursor: pointer;
        transition: var(--transition-fast);
        text-decoration: none;
    }
    
    .blog-category-chip:hover {
        border-color: var(--kenya-red);
        color: var(--kenya-red);
        background: #FEF2F2;
    }
    
    .blog-category-chip.active {
        background: var(--kenya-green);
        color: var(--white);
        border-color: var(--kenya-green);
    }
    
    .blog-category-chip.all-posts {
        border-color: var(--kenya-black);
    }
    
    .blog-category-chip.all-posts.active {
        background: var(--kenya-black);
        border-color: var(--kenya-black);
    }
    
    /* Flag stripe separator */
    .flag-separator {
        height: 6px;
        background: linear-gradient(90deg, 
            var(--kenya-black) 0%, 
            var(--kenya-black) 33%, 
            var(--kenya-red) 33%, 
            var(--kenya-red) 50%, 
            var(--kenya-green) 50%, 
            var(--kenya-green) 83%,
            var(--kenya-white) 83%,
            var(--kenya-white) 100%
        );
        margin: 0 0 40px 0;
        border-radius: 3px;
    }
</style>

<!-- ==================== BLOG BANNER (KENYA FLAG THEMED) ==================== -->
<section class="blog-banner-kenya">
    <div class="container">
        <span class="shield-icon">🛡️</span>
        <h1><i class="fas fa-blog"></i> Moritech Blog</h1>
        <p>Helpful guides and tips for navigating online services in Kenya 🇰🇪</p>
    </div>
</section>

<div class="container">
    <div class="flag-separator"></div>
</div>

<!-- ==================== BLOG POSTS GRID ==================== -->
<section style="padding: 20px 0 60px;">
    <div class="container">
        
        <?php if (empty($blog_posts)): ?>
            <!-- Empty State -->
            <div style="text-align: center; padding: 60px 20px;">
                <div style="font-size: 5rem; margin-bottom: 20px;">
                    🇰🇪
                </div>
                <h2>No Articles Yet</h2>
                <p style="max-width: 400px; margin: 0 auto 24px;">We're working on helpful guides about KRA, SHA, eCitizen, and more. Check back soon!</p>
                <a href="/services.php" class="btn btn-primary">
                    <i class="fas fa-th-large"></i> Browse Services Instead
                </a>
            </div>
        <?php else: ?>
            
            <!-- Blog Search -->
            <div style="margin-bottom: 30px; max-width: 500px;">
                <div class="hero-search-inner" style="background: var(--white); border: 2px solid var(--light);">
                    <i class="fas fa-search" style="color: var(--medium); margin-right: 12px;"></i>
                    <input type="text" id="blogSearch" placeholder="Search articles..." style="border: none; outline: none; flex: 1; font-family: var(--font-main); font-size: 0.95rem; padding: 12px 0;">
                </div>
            </div>
            
            <!-- Blog Grid -->
            <div class="blog-grid" id="blogGrid">
                <?php foreach ($blog_posts as $post): 
                    $external_link = '';
                    $content_preview = strip_tags($post['excerpt'] ?? $post['content']);
                    
                    // Look for external URL pattern in content
                    if (preg_match('/\[link:(.*?)\]/', $post['content'], $matches)) {
                        $external_link = trim($matches[1]);
                    }
                    
                    // Clean content for preview
                    $content_preview = preg_replace('/\[link:.*?\]/', '', $content_preview);
                    $content_preview = substr($content_preview, 0, 150);
                    
                    // Get blog image - use featured_image from database
                    $blogImage = $post['featured_image'] ?? 'default.jpg';
                    $blogImagePath = '/static/img/blog/' . $blogImage;
                ?>
                    <article class="blog-card blog-card-kenya" data-title="<?php echo h(strtolower($post['title'])); ?>" data-category="<?php echo h(strtolower($post['category'] ?? '')); ?>">
                        <!-- Blog Image -->
                        <img src="<?php echo $blogImagePath; ?>" 
                             alt="<?php echo h($post['title']); ?>" 
                             class="blog-card-image"
                             loading="lazy"
                             onerror="this.onerror=null; this.src='/static/img/blog/default.jpg';">
                        
                        <div class="blog-card-body">
                            <!-- Kenya Flag Color Dot + Category -->
                            <div style="display:flex;align-items:center;gap:8px;margin-bottom:10px;">
                                <span style="display:inline-block;width:10px;height:10px;border-radius:50%;background:var(--kenya-red);"></span>
                                <span style="display:inline-block;width:10px;height:10px;border-radius:50%;background:var(--kenya-green);"></span>
                                <span class="category" style="margin-bottom:0;">
                                    <i class="fas fa-folder"></i> <?php echo h($post['category'] ?: 'General'); ?>
                                </span>
                            </div>
                            
                            <h3><?php echo h($post['title']); ?></h3>
                            <p><?php echo h($content_preview); ?>...</p>
                            
                            <div class="blog-card-footer">
                                <?php if ($external_link): ?>
                                    <a href="<?php echo h($external_link); ?>" class="read-more" target="_blank" rel="noopener noreferrer" style="color: var(--kenya-red);">
                                        <i class="fas fa-external-link-alt"></i> Read Full Article
                                    </a>
                                    <span style="font-size:0.7rem;color:var(--medium);">🔗 External Link</span>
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
            </div>
            
            <!-- No results message -->
            <div id="noResults" style="display: none; text-align: center; padding: 40px;">
                <div style="font-size: 3rem; margin-bottom: 15px;">🇰🇪</div>
                <h3>No Articles Found</h3>
                <p>Try a different search term or browse all posts.</p>
            </div>
            
        <?php endif; ?>
    </div>
</section>

<!-- ==================== CATEGORY FILTERS ==================== -->
<?php if (!empty($blog_posts)): ?>
<section style="padding: 40px 0; background: var(--white); border-top: 6px solid var(--kenya-green);">
    <div class="container" style="max-width: 800px;">
        <div class="section-title">
            <h2>🇰🇪 Popular Topics</h2>
            <p>Explore our articles by category</p>
        </div>
        
        <div style="display: flex; flex-wrap: wrap; gap: 12px; justify-content: center;">
            <?php
            $categories = [];
            foreach ($blog_posts as $post) {
                $cat = $post['category'] ?: 'General';
                if (!isset($categories[$cat])) $categories[$cat] = 0;
                $categories[$cat]++;
            }
            foreach ($categories as $cat => $count):
            ?>
                <a href="#" class="blog-category-chip" data-filter="<?php echo h(strtolower($cat)); ?>">
                    <i class="fas fa-tag"></i> <?php echo h($cat); ?> (<?php echo $count; ?>)
                </a>
            <?php endforeach; ?>
            
            <a href="#" class="blog-category-chip all-posts active" data-filter="all">
                <i class="fas fa-globe"></i> All Posts
            </a>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ==================== KENYA FLAG CTA SECTION ==================== -->
<section style="padding: 60px 0; background: linear-gradient(180deg, #000000 0%, #BB133E 50%, #006600 100%); text-align: center; position: relative;">
    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.7);"></div>
    <div class="container" style="position: relative; z-index: 1;">
        <div style="font-size: 3rem; margin-bottom: 15px;">🇰🇪</div>
        <h2 style="color: var(--white); margin-bottom: 15px;">
            <i class="fab fa-whatsapp"></i> Need Help With a Service?
        </h2>
        <p style="color: rgba(255,255,255,0.9); font-size: 1.1rem; max-width: 500px; margin: 0 auto 25px;">
            While you're learning from our guides, we can handle the applications for you. Chat with us on WhatsApp!
        </p>
        <a href="<?php echo whatsappLink('General Inquiry'); ?>" 
           class="btn btn-whatsapp btn-lg whatsapp-redirect"
           target="_blank" rel="noopener noreferrer"
           data-service-name="General Inquiry">
            <i class="fab fa-whatsapp"></i> Chat on WhatsApp
        </a>
    </div>
</section>

<script>
// Blog search
document.getElementById('blogSearch')?.addEventListener('input', function() {
    var query = this.value.toLowerCase().trim();
    var cards = document.querySelectorAll('.blog-card');
    var noResults = document.getElementById('noResults');
    var visible = 0;
    
    cards.forEach(function(card) {
        var title = card.getAttribute('data-title') || '';
        var category = card.getAttribute('data-category') || '';
        if (!query || title.includes(query) || category.includes(query)) {
            card.style.display = '';
            visible++;
        } else {
            card.style.display = 'none';
        }
    });
    
    if (noResults) noResults.style.display = visible === 0 && query ? 'block' : 'none';
});

// Category filter
document.querySelectorAll('.blog-category-chip').forEach(function(chip) {
    chip.addEventListener('click', function(e) {
        e.preventDefault();
        document.querySelectorAll('.blog-category-chip').forEach(function(c) { c.classList.remove('active'); });
        this.classList.add('active');
        
        var filter = this.getAttribute('data-filter');
        document.querySelectorAll('.blog-card').forEach(function(card) {
            if (filter === 'all') {
                card.style.display = '';
            } else {
                var category = card.getAttribute('data-category') || '';
                card.style.display = category === filter ? '' : 'none';
            }
        });
    });
});
</script>

<?php require_once __DIR__ . '/templates/footer.php'; ?>