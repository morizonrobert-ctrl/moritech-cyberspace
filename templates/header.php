<?php
// Moritech Cyberspace - Global Header
// core/config.php should already be loaded by the page that includes this
 require_once __DIR__ . '/seo-meta.php'; 
$current_page = basename($_SERVER['PHP_SELF'], '.php');
$page_title = $page_title ?? SITE_NAME . ' - ' . SITE_TAGLINE;
$meta_description = $meta_description ?? META_DESCRIPTION;
$meta_keywords = $meta_keywords ?? META_KEYWORDS;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo h($meta_description); ?>">
    <meta name="keywords" content="<?php echo h($meta_keywords); ?>">
    <meta name="theme-color" content="#0D9488">
    <meta name="author" content="Moritech Cyberspace">
    
    <!-- Open Graph -->
    <meta property="og:title" content="<?php echo h($page_title); ?>">
    <meta property="og:description" content="<?php echo h($meta_description); ?>">
    <meta property="og:image" content="<?php echo SITE_URL; ?>/static/img/og-image.jpg">
    <meta property="og:url" content="<?php echo SITE_URL . $_SERVER['REQUEST_URI']; ?>">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?php echo SITE_NAME; ?>">
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="/static/img/favicon.png">
    <link rel="apple-touch-icon" href="/static/img/logo-icon.png">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Main Stylesheet -->
    <link rel="stylesheet" href="/static/css/main.css?v=<?php echo time(); ?>">
    
    
        <!-- Firebase SDKs (Compat version for easier migration) -->
    <script src="https://www.gstatic.com/firebasejs/9.23.0/firebase-app-compat.js"></script>
    <script src="https://www.gstatic.com/firebasejs/9.23.0/firebase-auth-compat.js"></script>
    <script src="https://www.gstatic.com/firebasejs/9.23.0/firebase-firestore-compat.js"></script>
    
    <title><?php echo h($page_title); ?></title>
</head>
<body>

<header class="site-header">
    <div class="container">
        <div class="header-inner">
            <!-- Logo -->
            <a href="/" class="logo">
                <img src="/static/img/logo.png" alt="Moritech Cyberspace" width="45" height="45" onerror="this.style.display='none'">
                Moritech<span>Cyberspace</span>
            </a>
            
            <!-- Main Navigation -->
            <nav class="main-nav" id="mainNav">
                <a href="/" class="<?php echo $current_page === 'index' ? 'active' : ''; ?>">
                    <i class="fas fa-home"></i> Home
                </a>
                <a href="/services.php" class="<?php echo ($current_page === 'services' || strpos($_SERVER['REQUEST_URI'] ?? '', '/public/services/') !== false) ? 'active' : ''; ?>">
                    <i class="fas fa-th-large"></i> Services
                </a>
                <a href="/blog.php" class="<?php echo ($current_page === 'blog' || strpos($_SERVER['REQUEST_URI'] ?? '', '/public/blog/') !== false) ? 'active' : ''; ?>">
                    <i class="fas fa-blog"></i> Blog
                </a>
                <a href="/about.php" class="<?php echo $current_page === 'about' ? 'active' : ''; ?>">
                    <i class="fas fa-info-circle"></i> About
                </a>
                <a href="/contacts.php" class="<?php echo $current_page === 'contact' ? 'active' : ''; ?>">
                    <i class="fas fa-envelope"></i> Contact
                </a>
            </nav>
            
            <!-- Header Actions -->
            <div class="header-actions">
                <!-- Guest / Sign In Button (shown when logged out) -->
                <button class="btn btn-outline btn-sm" id="loginBtn">
                    <i class="fas fa-sign-in-alt"></i> <span>Sign In</span>
                </button>
                
                <!-- User Menu (shown when logged in) -->
                 
                <div class="user-dropdown" id="userMenuBtn" style="display: none;">
                    
                    <button class="user-btn">
                        <div class="user-avatar" id="userAvatar"><i class="fas fa-user"></i></div>
                        <span class="display-name" id="userDisplayName">User</span>
                        <i class="fas fa-chevron-down"></i>
                    </button>
                    <div class="user-dropdown-menu" id="userDropdown">
                        <a href="/profile.php"><i class="fas fa-user-circle"></i> My Profile</a>
                        <a href="/my-services.php"><i class="fas fa-clipboard-list"></i> My Requests</a>
                        
                        <a href="#" class="logout-btn" id="logoutBtn"><i class="fas fa-sign-out-alt"></i> Sign Out</a>
                    </div>
                </div>
                
                <!-- Mobile Menu Toggle -->
                <button class="mobile-menu-toggle" id="mobileMenuToggle" aria-label="Menu">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>
    </div>
</header>

<!-- ==================== AUTH MODAL ==================== -->
<div class="modal-overlay" id="authModal">
    <div class="modal">
        <button class="modal-close" id="modalClose"><i class="fas fa-times"></i></button>
        
        <!-- Login Mode -->
        <div id="loginMode">
            <div class="modal-icon">
                <i class="fas fa-user-circle"></i>
            </div>
            <h2 id="modalTitle">Welcome Back</h2>
            <p class="subtitle">Sign in to save your services and preferences</p>
            
            <div class="alert alert-error" id="alertError"></div>
            <div class="alert alert-success" id="alertSuccess"></div>
            
            <form id="loginForm">
                <div class="form-group">
                    <label><i class="fas fa-envelope"></i> Email Address</label>
                    <input type="email" id="loginEmail" placeholder="Enter your email" required autocomplete="email">
                </div>
                <div class="form-group">
                    <label><i class="fas fa-lock"></i> Password</label>
                    <input type="password" id="loginPassword" placeholder="Enter your password" required autocomplete="current-password">
                </div>
                <div class="form-options">
                    <label class="remember-me">
                        <input type="checkbox" id="rememberMe"> Remember me
                    </label>
                    <a href="#" class="forgot-link" id="forgotPasswordLink">Forgot password?</a>
                </div>
                <button type="submit" class="btn btn-primary btn-block" id="loginSubmitBtn">
                    <span class="btn-text">Sign In</span>
                    <span class="spinner" style="display: none;"></span>
                </button>
            </form>
            
            <div class="divider">or continue with</div>
            
            <button type="button" class="btn btn-google btn-block" id="googleLoginBtn">
                <i class="fab fa-google"></i> Continue with Google
            </button>
            
            <p class="switch-text">
                Don't have an account? <a id="showRegister">Create Account</a>
            </p>
        </div>
        
        <!-- Register Mode (hidden by default) -->
        <div id="registerMode" style="display: none;">
            <div class="modal-icon">
                <i class="fas fa-user-plus"></i>
            </div>
            <h2>Create Account</h2>
            <p class="subtitle">Join Moritech Cyberspace for a better experience</p>
            
            <div class="alert alert-error" id="regAlertError"></div>
            <div class="alert alert-success" id="regAlertSuccess"></div>
            
            <form id="registerForm">
                <div class="form-group">
                    <label><i class="fas fa-user"></i> Full Name</label>
                    <input type="text" id="regName" placeholder="Enter your full name" required autocomplete="name">
                </div>
                <div class="form-group">
                    <label><i class="fas fa-envelope"></i> Email Address</label>
                    <input type="email" id="regEmail" placeholder="Enter your email" required autocomplete="email">
                </div>
                <div class="form-group">
                    <label><i class="fas fa-phone"></i> Phone Number (optional)</label>
                    <input type="tel" id="regPhone" placeholder="07XX XXX XXX" autocomplete="tel">
                </div>
                <div class="form-group">
                    <label><i class="fas fa-lock"></i> Password</label>
                    <input type="password" id="regPassword" placeholder="Min 6 characters" required autocomplete="new-password">
                </div>
                <div class="form-group">
                    <label><i class="fas fa-lock"></i> Confirm Password</label>
                    <input type="password" id="regConfirmPassword" placeholder="Re-enter your password" required autocomplete="new-password">
                </div>
                <button type="submit" class="btn btn-primary btn-block" id="registerSubmitBtn">
                    <span class="btn-text">Create Account</span>
                    <span class="spinner" style="display: none;"></span>
                </button>
            </form>
            
            <div class="divider">or continue with</div>
            
            <button type="button" class="btn btn-google btn-block" id="googleRegisterBtn">
                <i class="fab fa-google"></i> Continue with Google
            </button>
            
            <p class="switch-text">
                Already have an account? <a id="showLogin">Sign In</a>
            </p>
        </div>
        
        <!-- Forgot Password Mode (hidden by default) -->
        <div id="forgotMode" style="display: none;">
            <div class="modal-icon">
                <i class="fas fa-key"></i>
            </div>
            <h2>Reset Password</h2>
            <p class="subtitle">Enter your email and we'll send you a reset link</p>
            
            <div class="alert alert-error" id="forgotAlertError"></div>
            <div class="alert alert-success" id="forgotAlertSuccess"></div>
            
            <form id="forgotForm">
                <div class="form-group">
                    <label><i class="fas fa-envelope"></i> Email Address</label>
                    <input type="email" id="forgotEmail" placeholder="Enter your email" required autocomplete="email">
                </div>
                <button type="submit" class="btn btn-primary btn-block" id="forgotSubmitBtn">
                    <span class="btn-text">Send Reset Link</span>
                    <span class="spinner" style="display: none;"></span>
                </button>
            </form>
            
            <p class="switch-text">
                <a id="showLoginFromForgot">← Back to Sign In</a>
            </p>
        </div>
        
        <!-- Continue as Guest -->
        <button type="button" class="cancel-btn" id="modalCancel">
            <i class="fas fa-user-secret"></i> Continue as Guest
        </button>
    </div>
</div>

<!-- Main Content Wrapper -->
<main>