<?php
// Moritech Cyberspace - Route Definitions
// Include this from your main index.php or use as front controller

require_once __DIR__ . '/router.php';
require_once __DIR__ . '/config.php';

$router = new Router();

// ==================== PUBLIC PAGES ====================

// Homepage
$router->get('/', 'index.php');

// Static pages
$router->get('/about', 'about.php');
$router->get('/contact', 'contact.php');
$router->get('/services', 'services.php');
$router->get('/blog', 'blog.php');
$router->get('/profile', 'profile.php');
$router->get('/my-services', function() {
    header('Location: /profile.php');
    exit;
});

// Service category pages - clean URLs
// /services/kra-services -> public/services/kra-services.php
$router->get('/services/{slug}', function($slug) {
    // Ensure the slug ends with -services
    if (!str_ends_with($slug, '-services')) {
        $slug = $slug . '-services';
    }
    
    $file = __DIR__ . '/../public/services/' . $slug . '.php';
    
    if (file_exists($file)) {
        require $file;
    } else {
        // Try without -services suffix (for pages like cv-writing.php)
        $altSlug = str_replace('-services', '', $slug);
        $altFile = __DIR__ . '/../public/services/' . $altSlug . '.php';
        
        if (file_exists($altFile)) {
            require $altFile;
        } else {
            http_response_code(404);
            require __DIR__ . '/../404.php';
        }
    }
});

// Individual service page (if needed)
$router->get('/service/{slug}', function($slug) {
    // Redirect to the service on WhatsApp or show details
    header('Location: /services');
    exit;
});

// Blog post pages - clean URLs
// /blog/how-to-file-kra-returns -> public/blog/how-to-file-kra-returns.php
$router->get('/blog/{slug}', function($slug) {
    $file = __DIR__ . '/../public/blog/' . $slug . '.php';
    
    if (file_exists($file)) {
        require $file;
    } else {
        http_response_code(404);
        require __DIR__ . '/../404.php';
    }
});

// ==================== API ENDPOINTS ====================
$router->post('/api/log-visitor', 'api/log-visitor.php');
$router->post('/api/log-whatsapp', 'api/log-whatsapp.php');
$router->post('/api/contact-submit', 'api/contact-submit.php');
$router->get('/api/search-services', 'api/search-services.php');

// ==================== ADMIN PANEL ====================
$router->get('/admin', 'admin/dashboard.php');
$router->get('/admin/dashboard', 'admin/dashboard.php');
$router->get('/admin/services', 'admin/services.php');
$router->get('/admin/services/add', 'admin/service-edit.php');
$router->get('/admin/services/edit/{id}', function($id) {
    $_GET['id'] = $id;
    require __DIR__ . '/../admin/service-edit.php';
});
$router->get('/admin/categories', 'admin/categories.php');
$router->get('/admin/blog', 'admin/blog-posts.php');
$router->get('/admin/blog/add', 'admin/blog-edit.php');
$router->get('/admin/blog/edit/{id}', function($id) {
    $_GET['id'] = $id;
    require __DIR__ . '/../admin/blog-edit.php';
});
$router->get('/admin/analytics', 'admin/analytics.php');
$router->get('/admin/inquiries', 'admin/inquiries.php');
$router->get('/admin/settings', 'admin/settings.php');

// Admin API endpoints
$router->post('/admin/api/save-service', 'api/admin-save-service.php');
$router->post('/admin/api/save-blog', 'api/admin-save-blog.php');
$router->post('/admin/api/save-settings', 'api/admin-save-settings.php');
$router->post('/admin/api/delete-service', 'api/admin-delete-service.php');
$router->post('/admin/api/delete-blog', 'api/admin-delete-blog.php');

// ==================== DISPATCH ====================
$router->dispatch();