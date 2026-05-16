<?php
// Moritech Cyberspace - Advanced Services Page
// Features: Search, Filter, Sort, Category Grid, Quick View, Stats
require_once __DIR__ . '/core/config.php';

$page_title = 'All Services - ' . SITE_NAME;
$meta_description = 'Browse all online cyber services offered by Moritech Cyberspace. KRA, SHA, eCitizen, NTSA, CV writing, web design, printing and more.';

// Get filter parameters
$search_query = trim($_GET['search'] ?? '');
$category_filter = trim($_GET['category'] ?? '');
$sort_by = $_GET['sort'] ?? 'default';
$view_mode = $_GET['view'] ?? 'grid'; // grid or list

// Get all services
$all_services = getServices();
$categories = getCategories();

// Filter services by search query
if ($search_query) {
    $all_services = array_filter($all_services, function($s) use ($search_query) {
        return stripos($s['service_name'], $search_query) !== false ||
               stripos($s['category'], $search_query) !== false ||
               stripos($s['description'] ?? '', $search_query) !== false;
    });
}

// Filter by category
if ($category_filter) {
    $all_services = array_filter($all_services, function($s) use ($category_filter) {
        $catSlug = strtolower(str_replace(' ', '-', $s['category']));
        return $catSlug === $category_filter || $s['category'] === $category_filter;
    });
}

// Sort services
switch ($sort_by) {
    case 'price_low':
        usort($all_services, function($a, $b) { return $a['price'] - $b['price']; });
        break;
    case 'price_high':
        usort($all_services, function($a, $b) { return $b['price'] - $a['price']; });
        break;
    case 'name_az':
        usort($all_services, function($a, $b) { return strcmp($a['service_name'], $b['service_name']); });
        break;
    case 'name_za':
        usort($all_services, function($a, $b) { return strcmp($b['service_name'], $a['service_name']); });
        break;
    case 'popular':
        // Sort by featured first, then by display order
        usort($all_services, function($a, $b) {
            if ($a['is_featured'] == $b['is_featured']) {
                return $a['display_order'] - $b['display_order'];
            }
            return $b['is_featured'] - $a['is_featured'];
        });
        break;
    default:
        // Default: category then display order
        usort($all_services, function($a, $b) {
            if ($a['category'] == $b['category']) {
                return $a['display_order'] - $b['display_order'];
            }
            return strcmp($a['category'], $b['category']);
        });
        break;
}

// Stats
$total_services = count($all_services);
$min_price = !empty($all_services) ? min(array_column($all_services, 'price')) : 0;
$max_price = !empty($all_services) ? max(array_column($all_services, 'price')) : 0;
$category_count = count(array_unique(array_column($all_services, 'category')));

logVisitor('services');
require_once __DIR__ . '/templates/header.php';
?>

<!-- ==================== SERVICES BANNER ==================== -->
<section class="category-banner">
    <div class="container">
        <h1><i class="fas fa-th-large"></i> All Our Services</h1>
        <p>Browse our complete range of professional online cyber services</p>
    </div>
</section>

<!-- ==================== STATS BAR ==================== -->
<section style="padding: 20px 0; background: var(--white); border-bottom: 1px solid var(--light);">
    <div class="container">
        <div style="display: flex; gap: 24px; flex-wrap: wrap; justify-content: center;">
            <div style="text-align: center;">
                <strong style="font-size: 1.5rem; color: var(--primary);"><?php echo $total_services; ?></strong>
                <p style="font-size: 0.8rem; margin: 0; color: var(--medium);">Services Available</p>
            </div>
            <div style="text-align: center;">
                <strong style="font-size: 1.5rem; color: var(--primary);"><?php echo $category_count; ?></strong>
                <p style="font-size: 0.8rem; margin: 0; color: var(--medium);">Categories</p>
            </div>
            <div style="text-align: center;">
                <strong style="font-size: 1.5rem; color: var(--primary);"><?php echo price($min_price); ?> - <?php echo price($max_price); ?></strong>
                <p style="font-size: 0.8rem; margin: 0; color: var(--medium);">Price Range</p>
            </div>
        </div>
    </div>
</section>

<!-- ==================== MAIN CONTENT ==================== -->
<section style="padding: 40px 0;">
    <div class="container">
        
        <!-- ==================== TOOLBAR ==================== -->
        <div style="display: flex; gap: 12px; margin-bottom: 24px; flex-wrap: wrap; align-items: center; justify-content: space-between;">
            
            <!-- Search -->
            <div style="flex: 1; min-width: 250px; max-width: 450px;">
                <div class="hero-search-inner" style="background: var(--white); border: 2px solid var(--light);">
                    <i class="fas fa-search" style="color: var(--medium); margin-right: 10px;"></i>
                    <input type="text" id="serviceSearch" 
                           placeholder="Search services..." 
                           value="<?php echo h($search_query); ?>"
                           style="border: none; outline: none; flex: 1; font-family: var(--font-main); font-size: 0.95rem; padding: 11px 0;">
                    <?php if ($search_query): ?>
                        <a href="?<?php echo http_build_query(array_filter(['category' => $category_filter, 'sort' => $sort_by])); ?>" 
                           style="color: var(--medium); padding: 0 8px;" title="Clear search">
                            <i class="fas fa-times"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Filters Row -->
            <div style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
                <!-- Category Filter -->
                <select id="categoryFilter" onchange="applyFilters()" 
                        style="padding: 10px 14px; border: 2px solid var(--light); border-radius: var(--radius-full); font-family: var(--font-main); font-size: 0.9rem; cursor: pointer; background: var(--white);">
                    <option value="">📂 All Categories</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo h($cat['category_slug']); ?>" <?php echo $category_filter === $cat['category_slug'] ? 'selected' : ''; ?>>
                            <?php echo h($cat['category_name']); ?> (<?php echo $cat['service_count']; ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
                
                <!-- Sort -->
                <select id="sortBy" onchange="applyFilters()"
                        style="padding: 10px 14px; border: 2px solid var(--light); border-radius: var(--radius-full); font-family: var(--font-main); font-size: 0.9rem; cursor: pointer; background: var(--white);">
                    <option value="default" <?php echo $sort_by === 'default' ? 'selected' : ''; ?>>🔢 Default</option>
                    <option value="popular" <?php echo $sort_by === 'popular' ? 'selected' : ''; ?>>⭐ Most Popular</option>
                    <option value="price_low" <?php echo $sort_by === 'price_low' ? 'selected' : ''; ?>>💰 Price: Low to High</option>
                    <option value="price_high" <?php echo $sort_by === 'price_high' ? 'selected' : ''; ?>>💎 Price: High to Low</option>
                    <option value="name_az" <?php echo $sort_by === 'name_az' ? 'selected' : ''; ?>>🔤 Name: A to Z</option>
                    <option value="name_za" <?php echo $sort_by === 'name_za' ? 'selected' : ''; ?>>🔤 Name: Z to A</option>
                </select>
                
                <!-- Clear All Filters -->
                <?php if ($search_query || $category_filter || $sort_by !== 'default'): ?>
                    <a href="/services.php" class="btn btn-sm btn-outline" style="color: var(--error); border-color: var(--error);">
                        <i class="fas fa-times"></i> Clear All
                    </a>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- ==================== ACTIVE FILTERS ==================== -->
        <?php if ($search_query || $category_filter): ?>
            <div style="display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 20px; align-items: center;">
                <span style="font-size: 0.85rem; color: var(--medium);">Active filters:</span>
                <?php if ($search_query): ?>
                    <span style="background: var(--primary-light); color: var(--primary-dark); padding: 4px 12px; border-radius: var(--radius-full); font-size: 0.8rem; display: inline-flex; align-items: center; gap: 6px;">
                        🔍 "<?php echo h($search_query); ?>"
                        <a href="?<?php echo http_build_query(array_filter(['category' => $category_filter, 'sort' => $sort_by])); ?>" style="color: var(--error);"><i class="fas fa-times"></i></a>
                    </span>
                <?php endif; ?>
                <?php if ($category_filter): ?>
                    <span style="background: var(--primary-light); color: var(--primary-dark); padding: 4px 12px; border-radius: var(--radius-full); font-size: 0.8rem; display: inline-flex; align-items: center; gap: 6px;">
                        📂 <?php echo h(ucwords(str_replace('-', ' ', $category_filter))); ?>
                        <a href="?<?php echo http_build_query(array_filter(['search' => $search_query, 'sort' => $sort_by])); ?>" style="color: var(--error);"><i class="fas fa-times"></i></a>
                    </span>
                <?php endif; ?>
                <span style="font-size: 0.85rem; color: var(--medium); margin-left: auto;">
                    <?php echo $total_services; ?> service<?php echo $total_services !== 1 ? 's' : ''; ?> found
                </span>
            </div>
        <?php endif; ?>
        
        <!-- ==================== CATEGORY QUICK LINKS ==================== -->
        <?php if (!$category_filter && !$search_query): ?>
            <div style="display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 24px;">
                <?php foreach (array_slice($categories, 0, 10) as $cat): ?>
                    <a href="?category=<?php echo h($cat['category_slug']); ?>" 
                       style="padding: 6px 14px; background: var(--off-white); border: 1px solid var(--light); border-radius: var(--radius-full); font-size: 0.8rem; color: var(--medium); text-decoration: none; transition: all 0.15s ease;">
                        <?php echo h($cat['category_name']); ?> (<?php echo $cat['service_count']; ?>)
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        
        <!-- ==================== SERVICES GRID ==================== -->
        <div class="services-grid" id="servicesGrid">
            <?php if (!empty($all_services)): ?>
                <?php foreach ($all_services as $service): 
                    $service['is_featured'] = $service['is_featured'] ?? 0;
                    include __DIR__ . '/templates/service-card.php';
                endforeach; ?>
            <?php else: ?>
                <div style="text-align: center; padding: 60px; grid-column: 1 / -1;">
                    <i class="fas fa-search" style="font-size: 4rem; color: var(--light); margin-bottom: 20px; display: block;"></i>
                    <h3>No Services Found</h3>
                    <p style="max-width: 400px; margin: 0 auto 20px;">
                        <?php if ($search_query): ?>
                            No services match "<?php echo h($search_query); ?>". Try a different search term.
                        <?php else: ?>
                            No services available in this category yet.
                        <?php endif; ?>
                    </p>
                    <a href="/services.php" class="btn btn-primary">
                        <i class="fas fa-sync"></i> Clear Filters
                    </a>
                    <a href="<?php echo whatsappLink('General Inquiry'); ?>" class="btn btn-whatsapp" target="_blank" style="margin-left: 8px;">
                        <i class="fab fa-whatsapp"></i> Inquire on WhatsApp
                    </a>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- ==================== PAGINATION INFO ==================== -->
        <?php if ($total_services > 12): ?>
            <div style="text-align: center; margin-top: 30px; padding: 20px; background: var(--white); border-radius: var(--radius-lg); border: 1px solid var(--light);">
                <p style="margin: 0; color: var(--medium);">
                    Showing all <?php echo $total_services; ?> services
                    <?php if ($category_filter): ?> in <?php echo h(ucwords(str_replace('-', ' ', $category_filter))); ?><?php endif; ?>
                    <?php if ($search_query): ?> matching "<?php echo h($search_query); ?>"<?php endif; ?>
                </p>
            </div>
        <?php endif; ?>
        
    </div>
</section>

<!-- ==================== WHATSAPP CTA ==================== -->
<section class="cta-section">
    <div class="container">
        <h2><i class="fab fa-whatsapp"></i> Can't Find What You Need?</h2>
        <p>Chat with us on WhatsApp. We'll help you find the right service or create a custom solution for you.</p>
        <a href="<?php echo whatsappLink('General Inquiry'); ?>" 
           class="btn btn-whatsapp btn-lg whatsapp-redirect"
           target="_blank" rel="noopener noreferrer"
           data-service-name="General Inquiry">
            <i class="fab fa-whatsapp"></i> Chat on WhatsApp
        </a>
    </div>
</section>

<script>
// Apply filters when dropdowns change
function applyFilters() {
    var search = document.getElementById('serviceSearch')?.value || '';
    var category = document.getElementById('categoryFilter')?.value || '';
    var sort = document.getElementById('sortBy')?.value || 'default';
    
    var params = new URLSearchParams();
    if (search) params.set('search', search);
    if (category) params.set('category', category);
    if (sort && sort !== 'default') params.set('sort', sort);
    
    var queryString = params.toString();
    window.location.href = '/services.php' + (queryString ? '?' + queryString : '');
}

// Search on Enter key
document.getElementById('serviceSearch')?.addEventListener('keydown', function(e) {
    if (e.key === 'Enter') {
        applyFilters();
    }
});

// Also search as you type (with debounce)
var searchTimeout;
document.getElementById('serviceSearch')?.addEventListener('input', function() {
    clearTimeout(searchTimeout);
    var searchInput = this;
    searchTimeout = setTimeout(function() {
        // Only auto-search if there's a query or if field was cleared
        var currentParams = new URLSearchParams(window.location.search);
        var currentSearch = currentParams.get('search') || '';
        
        if (searchInput.value !== currentSearch) {
            applyFilters();
        }
    }, 800); // Wait 800ms after typing stops
});
</script>

<style>
/* Quick category links hover effect */
a[href*="category="]:hover {
    background: var(--primary-light) !important;
    border-color: var(--primary) !important;
    color: var(--primary-dark) !important;
}
</style>

<?php require_once __DIR__ . '/templates/footer.php'; ?>