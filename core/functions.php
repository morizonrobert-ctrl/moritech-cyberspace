<?php
// Moritech Cyberspace - Helper Functions

/**
 * Generate WhatsApp click-to-chat URL
 */
function whatsappLink($service_name, $custom_message = '') {
    $number = WHATSAPP_NUMBER;
    $message = $custom_message ?: "Hello Moritech Cyberspace, I would like assistance with: *{$service_name}*.";
    return "https://wa.me/{$number}?text=" . urlencode($message);
}

/**
 * Log WhatsApp click
 */
function logWhatsAppClick($service_id, $service_name, $user_message = '') {
    global $pdo;
    try {
        $stmt = $pdo->prepare("INSERT INTO whatsapp_clicks (service_id, service_name, user_message, ip_address, user_agent, firebase_uid, clicked_at) VALUES (?, ?, ?, ?, ?, ?, NOW())");
        $stmt->execute([$service_id, $service_name, $user_message, $_SERVER['REMOTE_ADDR'] ?? '', $_SERVER['HTTP_USER_AGENT'] ?? '', $_SESSION['firebase_uid'] ?? 'guest']);
    } catch (PDOException $e) {
        error_log("WhatsApp log failed: " . $e->getMessage());
    }
}

/**
 * Log visitor
 */
function logVisitor($page) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("INSERT INTO visitor_logs (page_visited, ip_address, user_agent, firebase_uid, visited_at) VALUES (?, ?, ?, ?, NOW())");
        $stmt->execute([$page, $_SERVER['REMOTE_ADDR'] ?? '', $_SERVER['HTTP_USER_AGENT'] ?? '', $_SESSION['firebase_uid'] ?? 'guest']);
    } catch (PDOException $e) {
        error_log("Visitor log failed: " . $e->getMessage());
    }
}

/**
 * Get all active services
 */
function getServices($category = null, $featured_only = false, $limit = null) {
    global $pdo;
    $sql = "SELECT * FROM services WHERE status = 'active'";
    $params = [];
    if ($category) { $sql .= " AND category = ?"; $params[] = $category; }
    if ($featured_only) { $sql .= " AND is_featured = 1"; }
    $sql .= " ORDER BY display_order ASC, service_name ASC";
    if ($limit) { $sql .= " LIMIT " . intval($limit); }
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

/**
 * Get single service by slug
 */
function getService($slug) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM services WHERE slug = ? AND status = 'active' LIMIT 1");
    $stmt->execute([$slug]);
    return $stmt->fetch();
}

/**
 * Get all categories with service counts
 */
function getCategories() {
    global $pdo;
    return $pdo->query("SELECT sc.*, (SELECT COUNT(*) FROM services WHERE category = sc.category_name AND status = 'active') as service_count FROM service_categories sc WHERE sc.status = 'active' ORDER BY sc.category_name ASC")->fetchAll();
}

/**
 * Get single category by slug
 */
function getCategory($slug) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM service_categories WHERE category_slug = ? AND status = 'active' LIMIT 1");
    $stmt->execute([$slug]);
    return $stmt->fetch();
}

/**
 * Get blog posts
 */
function getBlogPosts($limit = 6, $category = null) {
    global $pdo;
    $sql = "SELECT * FROM blog_posts WHERE status = 'published'";
    $params = [];
    if ($category) { $sql .= " AND category = ?"; $params[] = $category; }
    $sql .= " ORDER BY created_at DESC LIMIT " . intval($limit);
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

/**
 * Get single blog post
 */
function getBlogPost($slug) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM blog_posts WHERE slug = ? AND status = 'published' LIMIT 1");
    $stmt->execute([$slug]);
    return $stmt->fetch();
}

/**
 * Get related services
 */
function getRelatedServices($category, $exclude_id, $limit = 4) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM services WHERE category = ? AND id != ? AND status = 'active' LIMIT ?");
    $stmt->execute([$category, $exclude_id, $limit]);
    return $stmt->fetchAll();
}

/**
 * Sanitize output
 */
function h($string) {
    return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Format price
 */
function price($amount) {
    return CURRENCY_SYMBOL . ' ' . number_format($amount, PRICE_DECIMALS);
}

/**
 * Get current page name
 */
function currentPage() {
    return basename($_SERVER['PHP_SELF'], '.php');
}

/**
 * Get category image path
 * Looks for a real JPG/PNG image in /static/img/services/
 * Falls back to default.jpg if the specific image doesn't exist
 */
/**
 * Get category image path - no DB call, just file system check
 */
function getCategoryImage($categorySlug) {
    $extensions = ['jpg', 'jpeg', 'png', 'webp'];
    $basePath = __DIR__ . '/../static/img/services/' . $categorySlug;
    
    foreach ($extensions as $ext) {
        if (file_exists($basePath . '.' . $ext)) {
            return '/static/img/services/' . $categorySlug . '.' . $ext;
        }
    }
    return '/static/img/services/default.jpg';
}

/**
 * Get category banner image path
 */
function getCategoryBanner($categorySlug) {
    $extensions = ['jpg', 'jpeg', 'png', 'webp'];
    $basePath = __DIR__ . '/../static/img/services/' . $categorySlug . '-banner';
    
    foreach ($extensions as $ext) {
        if (file_exists($basePath . '.' . $ext)) {
            return '/static/img/services/' . $categorySlug . '-banner.' . $ext;
        }
    }
    return getCategoryImage($categorySlug);
}

/**
 * Get service image path
 */
function getServiceImage($serviceSlug, $categorySlug) {
    $extensions = ['jpg', 'jpeg', 'png', 'webp'];
    $basePath = __DIR__ . '/../static/img/services/' . $serviceSlug;
    
    foreach ($extensions as $ext) {
        if (file_exists($basePath . '.' . $ext)) {
            return '/static/img/services/' . $serviceSlug . '.' . $ext;
        }
    }
    return getCategoryImage($categorySlug);
}
?>