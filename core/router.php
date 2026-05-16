<?php
// Moritech Cyberspace - Simple URL Router
// Maps clean URLs to actual PHP files
// Place this in core/router.php and include it in .htaccess or index.php

class Router {
    
    private $routes = [];
    private $basePath = '';
    
    public function __construct($basePath = '') {
        $this->basePath = rtrim($basePath, '/');
    }
    
    /**
     * Register a GET route
     */
    public function get($path, $handler) {
        $this->routes['GET'][$path] = $handler;
        return $this;
    }
    
    /**
     * Register a POST route
     */
    public function post($path, $handler) {
        $this->routes['POST'][$path] = $handler;
        return $this;
    }
    
    /**
     * Register a route for both GET and POST
     */
    public function any($path, $handler) {
        $this->routes['GET'][$path] = $handler;
        $this->routes['POST'][$path] = $handler;
        return $this;
    }
    
    /**
     * Match and dispatch the current request
     */
    public function dispatch() {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = $this->getCurrentUri();
        
        // Check exact match first
        if (isset($this->routes[$method][$uri])) {
            return $this->executeHandler($this->routes[$method][$uri]);
        }
        
        // Check pattern matches
        if (isset($this->routes[$method])) {
            foreach ($this->routes[$method] as $pattern => $handler) {
                $params = $this->matchPattern($pattern, $uri);
                if ($params !== false) {
                    return $this->executeHandler($handler, $params);
                }
            }
        }
        
        // No route matched - 404
        $this->show404();
    }
    
    /**
     * Get current URI without query string
     */
    private function getCurrentUri() {
        $uri = $_SERVER['REQUEST_URI'] ?? '/';
        
        // Remove base path
        if ($this->basePath && strpos($uri, $this->basePath) === 0) {
            $uri = substr($uri, strlen($this->basePath));
        }
        
        // Remove query string
        $uri = parse_url($uri, PHP_URL_PATH);
        
        // Normalize
        $uri = '/' . trim($uri, '/');
        
        // Treat empty as home
        if ($uri === '') {
            $uri = '/';
        }
        
        return $uri;
    }
    
    /**
     * Match a route pattern with parameters
     * Example: /services/{slug} matches /services/kra-services
     */
    private function matchPattern($pattern, $uri) {
        // Convert pattern to regex
        $regex = preg_replace('/\{([a-zA-Z_]+)\}/', '(?P<$1>[^/]+)', $pattern);
        $regex = '#^' . $regex . '$#';
        
        if (preg_match($regex, $uri, $matches)) {
            // Extract named parameters only
            $params = array_filter($matches, function($key) {
                return is_string($key);
            }, ARRAY_FILTER_USE_KEY);
            return $params;
        }
        
        return false;
    }
    
    /**
     * Execute the route handler
     */
    private function executeHandler($handler, $params = []) {
        // If handler is a callback/closure
        if (is_callable($handler)) {
            return call_user_func_array($handler, $params);
        }
        
        // If handler is a file path string
        if (is_string($handler)) {
            // Extract variables for the included file
            if (!empty($params)) {
                extract($params);
            }
            
            $file = __DIR__ . '/../' . ltrim($handler, '/');
            
            if (file_exists($file)) {
                // Load config if needed
                if (!defined('SITE_NAME')) {
                    require_once __DIR__ . '/config.php';
                }
                require $file;
                return true;
            }
        }
        
        return false;
    }
    
    /**
     * Show 404 page
     */
    private function show404() {
        http_response_code(404);
        
        $file = __DIR__ . '/../404.php';
        if (file_exists($file)) {
            if (!defined('SITE_NAME')) {
                require_once __DIR__ . '/config.php';
            }
            require $file;
        } else {
            echo '<!DOCTYPE html><html><head><title>404 - Page Not Found</title></head>';
            echo '<body style="text-align:center;padding:60px;font-family:sans-serif;">';
            echo '<h1 style="font-size:4rem;color:#0D9488;">404</h1>';
            echo '<p>Page not found.</p>';
            echo '<a href="/">Go Home</a>';
            echo '</body></html>';
        }
        exit;
    }
}

// ==================== USAGE EXAMPLE ====================
// This would be in index.php or a separate routes.php file:


require_once __DIR__ . '/core/router.php';

$router = new Router();

// Homepage
$router->get('/', 'index.php');

// Static pages
$router->get('/about', 'about.php');
$router->get('/contact', 'contact.php');
$router->get('/services', 'services.php');
$router->get('/blog', 'blog.php');
$router->get('/profile', 'profile.php');
$router->get('/my-services', 'profile.php'); // Redirect to profile

// Service category pages
$router->get('/services/{slug}', function($slug) {
    $file = __DIR__ . '/public/services/' . $slug . '.php';
    if (file_exists($file)) {
        require_once __DIR__ . '/core/config.php';
        require $file;
    } else {
        // Try with -services suffix
        $altFile = __DIR__ . '/public/services/' . $slug . '-services.php';
        if (file_exists($altFile)) {
            require_once __DIR__ . '/core/config.php';
            require $altFile;
        } else {
            http_response_code(404);
            require __DIR__ . '/404.php';
        }
    }
});

// Blog post pages
$router->get('/blog/{slug}', function($slug) {
    $file = __DIR__ . '/public/blog/' . $slug . '.php';
    if (file_exists($file)) {
        require_once __DIR__ . '/core/config.php';
        require $file;
    } else {
        http_response_code(404);
        require __DIR__ . '/404.php';
    }
});

// API endpoints
$router->post('/api/log-visitor', 'api/log-visitor.php');
$router->post('/api/log-whatsapp', 'api/log-whatsapp.php');
$router->post('/api/contact-submit', 'api/contact-submit.php');

// Admin
$router->get('/admin', 'admin/dashboard.php');
$router->get('/admin/dashboard', 'admin/dashboard.php');
$router->get('/admin/services', 'admin/services.php');
$router->get('/admin/blog', 'admin/blog-posts.php');
$router->get('/admin/analytics', 'admin/analytics.php');
$router->get('/admin/inquiries', 'admin/inquiries.php');
$router->get('/admin/settings', 'admin/settings.php');

// Dispatch the request
$router->dispatch();
