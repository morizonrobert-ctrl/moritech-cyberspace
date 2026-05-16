<?php
// Moritech Cyberspace - Reusable Blog Card Component
// $post array MUST be defined before including this file
// Required fields: id, title, slug, content, excerpt, featured_image, category, created_at

// ==================== SAFETY CHECK ====================
if (!isset($post) || !is_array($post) || empty($post['id'])) {
    return;
}

// Check for external link in content
$external_link = '';
if (preg_match('/\[link:(.*?)\]/', $post['content'] ?? '', $m)) {
    $external_link = trim($m[1]);
}

// Clean excerpt/content for preview
$content_preview = strip_tags($post['excerpt'] ?? $post['content'] ?? '');
$content_preview = preg_replace('/\[link:.*?\]/', '', $content_preview);
$content_preview = substr($content_preview, 0, 150);

// Featured image with fallback
$featured_image = !empty($post['featured_image']) && $post['featured_image'] !== 'default.jpg' 
    ? '/static/img/blog/' . $post['featured_image'] 
    : '/static/img/blog/default.jpg';

// Category with fallback
$category = !empty($post['category']) ? $post['category'] : 'General';

// Date formatting
$post_date = date('M j, Y', strtotime($post['created_at'] ?? 'now'));

// Build read more link
if ($external_link) {
    $read_more_url = $external_link;
    $read_more_target = '_blank';
    $read_more_rel = 'noopener noreferrer';
    $read_more_icon = 'fa-external-link-alt';
    $read_more_text = 'Read More';
} else {
    $read_more_url = '/blog.php?post=' . urlencode($post['slug']);
    $read_more_target = '_self';
    $read_more_rel = '';
    $read_more_icon = 'fa-arrow-right';
    $read_more_text = 'Read More';
}

// Prepare safe strings
$titleSafe = htmlspecialchars($post['title'], ENT_QUOTES, 'UTF-8');
$categorySafe = htmlspecialchars($category, ENT_QUOTES, 'UTF-8');
$previewSafe = htmlspecialchars($content_preview, ENT_QUOTES, 'UTF-8');
$slugSafe = htmlspecialchars($post['slug'], ENT_QUOTES, 'UTF-8');
?>

<article class="blog-card" 
         data-title="<?php echo strtolower($titleSafe); ?>" 
         data-category="<?php echo strtolower($categorySafe); ?>"
         onclick="if(!event.target.closest('a, button')){ window.location.href='<?php echo $read_more_url; ?>'; }"
         style="cursor: pointer;">
    
    <!-- Blog Image -->
    <img src="<?php echo $featured_image; ?>" 
         alt="<?php echo $titleSafe; ?>" 
         class="blog-card-image"
         loading="lazy"
         onerror="this.onerror=null; this.src='/static/img/blog/default.jpg';">
    
    <!-- Blog Body -->
    <div class="blog-card-body">
        <!-- Category Badge -->
        <span class="category">
            <i class="fas fa-folder"></i> <?php echo $categorySafe; ?>
        </span>
        
        <!-- Title -->
        <h3>
            <a href="<?php echo $read_more_url; ?>" 
               <?php echo $external_link ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>
               style="color: inherit; text-decoration: none;"
               onclick="event.stopPropagation();">
                <?php echo $titleSafe; ?>
            </a>
        </h3>
        
        <!-- Preview Text -->
        <p><?php echo $previewSafe; ?>...</p>
        
        <!-- Footer -->
        <div class="blog-card-footer">
            <!-- Read More Link -->
            <a href="<?php echo $read_more_url; ?>" 
               class="read-more"
               target="<?php echo $read_more_target; ?>"
               rel="<?php echo $read_more_rel; ?>"
               onclick="event.stopPropagation();"
               style="display: inline-flex; align-items: center; gap: 6px;">
                <i class="fas <?php echo $read_more_icon; ?>"></i> <?php echo $read_more_text; ?>
                <?php if ($external_link): ?>
                    <span style="font-size: 0.7rem; color: var(--medium);">(External)</span>
                <?php endif; ?>
            </a>
            
            <!-- Date -->
            <span class="blog-date">
                <i class="far fa-calendar"></i> <?php echo $post_date; ?>
            </span>
        </div>
    </div>
</article>