<?php
// Moritech Cyberspace - SEO Meta Tags Component
// Include this in your header for dynamic SEO optimization
// Requires core/config.php to be loaded first

// ==================== DEFAULT VALUES ====================
$seo_title       = $page_title ?? SITE_NAME . ' - ' . SITE_TAGLINE;
$seo_description = $meta_description ?? META_DESCRIPTION;
$seo_keywords    = $meta_keywords ?? META_KEYWORDS;
$seo_image       = $og_image ?? SITE_URL . '/static/img/og-image.jpg';
$seo_url         = SITE_URL . ($_SERVER['REQUEST_URI'] ?? '/');
$seo_type        = $og_type ?? 'website';
$seo_author      = 'Moritech Cyberspace';
$seo_canonical   = $canonical_url ?? $seo_url;
$seo_robots      = $robots ?? 'index, follow';
$seo_locale      = 'en_KE';

// ==================== AUTO-DETECT FOR BLOG POSTS ====================
if (isset($post) && is_array($post)) {
    $seo_title       = ($post['meta_title'] ?? $post['title']) . ' - ' . SITE_NAME;
    $seo_description = $post['meta_description'] ?? substr(strip_tags($post['excerpt'] ?? $post['content'] ?? ''), 0, 160);
    $seo_image       = !empty($post['featured_image']) && $post['featured_image'] !== 'default.jpg' 
                        ? SITE_URL . '/static/img/blog/' . $post['featured_image'] 
                        : $seo_image;
    $seo_type        = 'article';
    $seo_url         = SITE_URL . '/blog.php?post=' . ($post['slug'] ?? '');
    
    // Article specific meta
    $article_published = $post['created_at'] ?? date('Y-m-d');
    $article_modified  = $post['updated_at'] ?? $post['created_at'] ?? date('Y-m-d');
    $article_author    = $post['author'] ?? 'Moritech Team';
    $article_category  = $post['category'] ?? 'General';
}

// ==================== AUTO-DETECT FOR SERVICES ====================
if (isset($service) && is_array($service)) {
    $seo_title       = $service['service_name'] . ' - ' . $service['category'] . ' - ' . SITE_NAME;
    $seo_description = substr(strip_tags($service['description'] ?? ''), 0, 160);
    $seo_type        = 'product';
    
    // Product specific meta
    $product_price    = $service['price'] ?? 0;
    $product_currency = CURRENCY_SYMBOL;
    $product_category = $service['category'] ?? '';
}

// ==================== TRUNCATE DESCRIPTION ====================
$seo_description = substr($seo_description, 0, 160);

// ==================== ENSURE ABSOLUTE URLs ====================
if (strpos($seo_image, 'http') !== 0) {
    $seo_image = SITE_URL . $seo_image;
}
if (strpos($seo_canonical, 'http') !== 0) {
    $seo_canonical = SITE_URL . $seo_canonical;
}
?>

<!-- ==================== PRIMARY META TAGS ==================== -->
<title><?php echo h($seo_title); ?></title>
<meta name="title" content="<?php echo h($seo_title); ?>">
<meta name="description" content="<?php echo h($seo_description); ?>">
<meta name="keywords" content="<?php echo h($seo_keywords); ?>">
<meta name="author" content="<?php echo h($seo_author); ?>">
<meta name="robots" content="<?php echo h($seo_robots); ?>">
<meta name="language" content="English">
<meta name="geo.region" content="KE">
<meta name="geo.placename" content="Kenya">
<meta name="geo.country" content="KE">

<!-- ==================== CANONICAL URL ==================== -->
<link rel="canonical" href="<?php echo h($seo_canonical); ?>">

<!-- ==================== OPEN GRAPH (Facebook, LinkedIn, etc.) ==================== -->
<meta property="og:type" content="<?php echo h($seo_type); ?>">
<meta property="og:title" content="<?php echo h($seo_title); ?>">
<meta property="og:description" content="<?php echo h($seo_description); ?>">
<meta property="og:image" content="<?php echo h($seo_image); ?>">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:url" content="<?php echo h($seo_url); ?>">
<meta property="og:site_name" content="<?php echo h(SITE_NAME); ?>">
<meta property="og:locale" content="<?php echo h($seo_locale); ?>">

<!-- ==================== ARTICLE SPECIFIC (if blog post) ==================== -->
<?php if ($seo_type === 'article'): ?>
<meta property="article:published_time" content="<?php echo h($article_published ?? ''); ?>">
<meta property="article:modified_time" content="<?php echo h($article_modified ?? ''); ?>">
<meta property="article:author" content="<?php echo h($article_author ?? ''); ?>">
<meta property="article:section" content="<?php echo h($article_category ?? ''); ?>">
<?php endif; ?>

<!-- ==================== PRODUCT SPECIFIC (if service) ==================== -->
<?php if ($seo_type === 'product'): ?>
<meta property="product:price:amount" content="<?php echo h($product_price ?? ''); ?>">
<meta property="product:price:currency" content="<?php echo h($product_currency ?? 'KES'); ?>">
<meta property="product:category" content="<?php echo h($product_category ?? ''); ?>">
<?php endif; ?>

<!-- ==================== TWITTER CARD ==================== -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?php echo h($seo_title); ?>">
<meta name="twitter:description" content="<?php echo h($seo_description); ?>">
<meta name="twitter:image" content="<?php echo h($seo_image); ?>">
<meta name="twitter:site" content="@moritechke">
<meta name="twitter:creator" content="@moritechke">

<!-- ==================== SCHEMA.ORG STRUCTURED DATA ==================== -->
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "<?php echo $seo_type === 'article' ? 'Article' : ($seo_type === 'product' ? 'Service' : 'WebSite'); ?>",
    "name": "<?php echo h($seo_title); ?>",
    "description": "<?php echo h($seo_description); ?>",
    "url": "<?php echo h($seo_url); ?>",
    "image": "<?php echo h($seo_image); ?>",
    <?php if ($seo_type === 'article'): ?>
    "author": {
        "@type": "Person",
        "name": "<?php echo h($article_author ?? 'Moritech Team'); ?>"
    },
    "datePublished": "<?php echo h($article_published ?? ''); ?>",
    "dateModified": "<?php echo h($article_modified ?? ''); ?>",
    <?php endif; ?>
    <?php if (isset($service) && is_array($service)): ?>
    "offers": {
        "@type": "Offer",
        "price": "<?php echo $service['price'] ?? 0; ?>",
        "priceCurrency": "KES",
        "availability": "https://schema.org/InStock"
    },
    <?php endif; ?>
    "publisher": {
        "@type": "Organization",
        "name": "<?php echo h(SITE_NAME); ?>",
        "url": "<?php echo h(SITE_URL); ?>",
        "logo": {
            "@type": "ImageObject",
            "url": "<?php echo h(SITE_URL); ?>/static/img/logo.png"
        },
        "contactPoint": {
            "@type": "ContactPoint",
            "telephone": "+<?php echo h(WHATSAPP_NUMBER); ?>",
            "contactType": "customer service",
            "availableLanguage": ["English", "Swahili"]
        },
        "address": {
            "@type": "PostalAddress",
            "addressLocality": "<?php echo h(BUSINESS_LOCATION); ?>",
            "addressCountry": "KE"
        }
    }
}
</script>

<!-- ==================== BREADCRUMB SCHEMA ==================== -->
<?php if (isset($breadcrumbs) && is_array($breadcrumbs)): ?>
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "BreadcrumbList",
    "itemListElement": [
        <?php 
        $count = count($breadcrumbs);
        $i = 1;
        foreach ($breadcrumbs as $name => $url): 
        ?>
        {
            "@type": "ListItem",
            "position": <?php echo $i; ?>,
            "name": "<?php echo h($name); ?>",
            "item": "<?php echo h($url); ?>"
        }<?php echo $i < $count ? ',' : ''; ?>
        <?php 
        $i++;
        endforeach; 
        ?>
    ]
}
</script>
<?php endif; ?>