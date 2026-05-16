<?php
// Moritech Cyberspace - Core Configuration
// Keep it simple - no nested includes that can fail silently

// ==================== ERROR REPORTING ====================
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);

// ==================== DATABASE CONNECTION ====================
define('DB_HOST', 'localhost');
define('DB_NAME', 'moritech');
define('DB_USER', 'root');
define('DB_PASS', '');

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// ==================== SITE IDENTITY ====================
define('SITE_NAME', 'Moritech Cyberspace');
define('SITE_TAGLINE', 'Your Trusted Digital Cyber Hub');
define('SITE_URL', 'http://localhost/moritech-cyberspace');
define('ADMIN_EMAIL', 'info@moritech.co.ke');

// ==================== WHATSAPP ====================
define('WHATSAPP_NUMBER', '254707363096');
define('WHATSAPP_COUNTRY_CODE', '254');

// ==================== BUSINESS INFO ====================
define('BUSINESS_PHONE', '0707 363 096');
define('BUSINESS_LOCATION', 'Mombasa CBD, Kenya');
define('BUSINESS_HOURS_WEEKDAY', '7:00 AM - 10:00 PM');
define('BUSINESS_HOURS_SATURDAY', '8:00 AM - 9:00 PM');
define('BUSINESS_HOURS_SUNDAY', '12:00 PM - 6:00 PM');

// ==================== CURRENCY ====================
define('CURRENCY_SYMBOL', 'Ksh');
define('PRICE_DECIMALS', 0);

// ==================== SEO ====================
define('META_DESCRIPTION', 'Moritech Cyberspace - Professional online cyber services in Kenya.');
define('META_KEYWORDS', 'cyber cafe kenya, online services kenya, KRA, SHA, eCitizen, NTSA, CV writing, web design');

// ==================== ADMIN UIDS ====================
define('ADMIN_UIDS', ['LdNaxiiHQ1hOtOSyTa1bC1Uq8Hp2']);

// ==================== SESSION ====================
if (session_status() === PHP_SESSION_NONE) {
    session_name('MORITECH_SESSION');
    session_start();
}

// ==================== TIMEZONE ====================
date_default_timezone_set('Africa/Nairobi');

// ==================== LOAD FUNCTIONS ====================
// Only include if the file exists
$functionsFile = __DIR__ . '/functions.php';
if (file_exists($functionsFile)) {
    require_once $functionsFile;
}

// Firebase helper is optional
$firebaseFile = __DIR__ . '/firebase.php';
if (file_exists($firebaseFile)) {
    require_once $firebaseFile;
}
?>