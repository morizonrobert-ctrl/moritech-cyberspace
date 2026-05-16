<?php
// Moritech Cyberspace - Site Settings
$page_title = 'Settings - Admin';
require_once __DIR__ . '/../core/config.php';

// Handle form submissions
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // ==================== SAVE GENERAL SETTINGS ====================
    if (isset($_POST['save_general'])) {
        $whatsapp = trim($_POST['whatsapp_number']);
        $email = trim($_POST['admin_email']);
        $phone = trim($_POST['business_phone']);
        $location = trim($_POST['business_location']);
        $weekday = trim($_POST['hours_weekday']);
        $saturday = trim($_POST['hours_saturday']);
        $sunday = trim($_POST['hours_sunday']);
        $siteUrl = trim($_POST['site_url']);
        $siteName = trim($_POST['site_name']);
        $tagline = trim($_POST['site_tagline']);
        $currency = trim($_POST['currency_symbol']);
        $timezone = trim($_POST['timezone']);
        
        // Save to site_settings table
        $settings = [
            'whatsapp_number' => $whatsapp,
            'admin_email' => $email,
            'business_phone' => $phone,
            'business_location' => $location,
            'hours_weekday' => $weekday,
            'hours_saturday' => $saturday,
            'hours_sunday' => $sunday,
            'site_url' => $siteUrl,
            'site_name' => $siteName,
            'site_tagline' => $tagline,
            'currency_symbol' => $currency,
            'timezone' => $timezone,
        ];
        
        try {
            $stmt = $pdo->prepare("INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)");
            foreach ($settings as $key => $value) {
                $stmt->execute([$key, $value]);
            }
            $message = '<div class="alert alert-success show"><i class="fas fa-check-circle"></i> General settings saved successfully!</div>';
        } catch (PDOException $e) {
            $message = '<div class="alert alert-error show"><i class="fas fa-exclamation-circle"></i> Error saving settings: ' . h($e->getMessage()) . '</div>';
        }
    }
    
    // ==================== SAVE SEO SETTINGS ====================
    if (isset($_POST['save_seo'])) {
        $metaDesc = trim($_POST['meta_description']);
        $metaKeys = trim($_POST['meta_keywords']);
        $ogImage = trim($_POST['og_image']);
        $googleAnalytics = trim($_POST['google_analytics']);
        
        $settings = [
            'meta_description' => $metaDesc,
            'meta_keywords' => $metaKeys,
            'og_image' => $ogImage,
            'google_analytics' => $googleAnalytics,
        ];
        
        try {
            $stmt = $pdo->prepare("INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)");
            foreach ($settings as $key => $value) {
                $stmt->execute([$key, $value]);
            }
            $message = '<div class="alert alert-success show"><i class="fas fa-check-circle"></i> SEO settings saved successfully!</div>';
        } catch (PDOException $e) {
            $message = '<div class="alert alert-error show"><i class="fas fa-exclamation-circle"></i> Error saving SEO settings.</div>';
        }
    }
    
    // ==================== SAVE FIREBASE SETTINGS ====================
    if (isset($_POST['save_firebase'])) {
        $adminUids = trim($_POST['admin_uids']);
        $uidsArray = array_map('trim', explode(',', $adminUids));
        $uidsJson = json_encode($uidsArray);
        
        try {
            $stmt = $pdo->prepare("INSERT INTO site_settings (setting_key, setting_value) VALUES ('admin_uids', ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)");
            $stmt->execute([$uidsJson]);
            $message = '<div class="alert alert-success show"><i class="fas fa-check-circle"></i> Firebase settings saved successfully!</div>';
        } catch (PDOException $e) {
            $message = '<div class="alert alert-error show"><i class="fas fa-exclamation-circle"></i> Error saving Firebase settings.</div>';
        }
    }
    
    // ==================== CLEAR LOGS ====================
    if (isset($_POST['clear_visitor_logs'])) {
        try {
            $pdo->query("TRUNCATE TABLE visitor_logs");
            $message = '<div class="alert alert-success show"><i class="fas fa-check-circle"></i> Visitor logs cleared successfully!</div>';
        } catch (PDOException $e) {
            $message = '<div class="alert alert-error show">Error clearing logs.</div>';
        }
    }
    
    if (isset($_POST['clear_whatsapp_logs'])) {
        try {
            $pdo->query("TRUNCATE TABLE whatsapp_clicks");
            $message = '<div class="alert alert-success show"><i class="fas fa-check-circle"></i> WhatsApp click logs cleared!</div>';
        } catch (PDOException $e) {
            $message = '<div class="alert alert-error show">Error clearing logs.</div>';
        }
    }
    
    // ==================== EXPORT DATA ====================
    if (isset($_POST['export_inquiries'])) {
        $inquiries = $pdo->query("SELECT * FROM contact_inquiries ORDER BY submitted_at DESC")->fetchAll();
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="inquiries_export_' . date('Y-m-d') . '.csv"');
        $output = fopen('php://output', 'w');
        fputcsv($output, ['Name', 'Email', 'Phone', 'Message', 'Date', 'Status']);
        foreach ($inquiries as $inq) {
            fputcsv($output, [
                $inq['name'],
                $inq['email'],
                $inq['phone'],
                $inq['message'],
                $inq['submitted_at'],
                $inq['is_read'] ? 'Read' : 'Unread'
            ]);
        }
        fclose($output);
        exit;
    }
}

// ==================== LOAD CURRENT SETTINGS ====================
$settingsStmt = $pdo->query("SELECT * FROM site_settings");
$dbSettings = [];
while ($row = $settingsStmt->fetch()) {
    $dbSettings[$row['setting_key']] = $row['setting_value'];
}

// Helper to get setting with fallback
function getSetting($key, $default = '') {
    global $dbSettings;
    return $dbSettings[$key] ?? $default;
}

// Current values
$whatsapp = getSetting('whatsapp_number', WHATSAPP_NUMBER);
$email = getSetting('admin_email', ADMIN_EMAIL);
$phone = getSetting('business_phone', BUSINESS_PHONE);
$location = getSetting('business_location', BUSINESS_LOCATION);
$weekday = getSetting('hours_weekday', BUSINESS_HOURS_WEEKDAY);
$saturday = getSetting('hours_saturday', BUSINESS_HOURS_SATURDAY);
$sunday = getSetting('hours_sunday', BUSINESS_HOURS_SUNDAY);
$siteUrl = getSetting('site_url', SITE_URL);
$siteName = getSetting('site_name', SITE_NAME);
$tagline = getSetting('site_tagline', SITE_TAGLINE);
$currency = getSetting('currency_symbol', CURRENCY_SYMBOL);
$timezone = getSetting('timezone', 'Africa/Nairobi');
$metaDesc = getSetting('meta_description', META_DESCRIPTION);
$metaKeys = getSetting('meta_keywords', META_KEYWORDS);
$ogImage = getSetting('og_image', '/static/img/og-image.jpg');
$googleAnalytics = getSetting('google_analytics', '');
$adminUids = getSetting('admin_uids', json_encode(ADMIN_UIDS));

// Database stats
$dbSize = $pdo->query("
    SELECT ROUND(SUM(data_length + index_length) / 1024 / 1024, 2) as size_mb 
    FROM information_schema.tables 
    WHERE table_schema = '" . DB_NAME . "'
")->fetchColumn();

$visitorLogCount = $pdo->query("SELECT COUNT(*) FROM visitor_logs")->fetchColumn();
$whatsappLogCount = $pdo->query("SELECT COUNT(*) FROM whatsapp_clicks")->fetchColumn();
$inquiryCount = $pdo->query("SELECT COUNT(*) FROM contact_inquiries")->fetchColumn();
$serviceCount = $pdo->query("SELECT COUNT(*) FROM services")->fetchColumn();
$blogCount = $pdo->query("SELECT COUNT(*) FROM blog_posts")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo h($page_title); ?></title>
    <link rel="icon" type="image/png" href="/static/img/favicon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="/static/css/main.css">
    <link rel="stylesheet" href="/static/css/admin.css">
    <script src="https://www.gstatic.com/firebasejs/9.23.0/firebase-app-compat.js"></script>
    <script src="https://www.gstatic.com/firebasejs/9.23.0/firebase-auth-compat.js"></script>
    <script src="/static/js/firebase-config.js"></script>
    <script src="/static/js/admin.js"></script>
    <style>
        .settings-tabs {
            display: flex;
            gap: 4px;
            background: var(--off-white);
            padding: 4px;
            border-radius: var(--radius-full);
            margin-bottom: 28px;
            flex-wrap: wrap;
        }
        .settings-tab {
            padding: 10px 22px;
            border-radius: var(--radius-full);
            font-size: 0.9rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.15s ease;
            border: none;
            background: transparent;
            color: var(--medium);
            font-family: var(--font-main);
            white-space: nowrap;
        }
        .settings-tab:hover { color: var(--dark); }
        .settings-tab.active {
            background: var(--white);
            color: var(--secondary);
            box-shadow: var(--shadow-sm);
            font-weight: 600;
        }
        .settings-panel {
            display: none;
            animation: fadeIn 0.3s ease;
        }
        .settings-panel.active {
            display: block;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(8px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .danger-zone {
            border: 2px dashed var(--error);
            border-radius: var(--radius-lg);
            padding: 24px;
            background: #FFFBFB;
        }
        .danger-zone h4 {
            color: var(--error);
            margin-bottom: 8px;
        }
        .info-box {
            background: #DBEAFE;
            border-radius: var(--radius-md);
            padding: 14px 18px;
            margin-bottom: 20px;
            border-left: 4px solid #3B82F6;
        }
        .info-box p {
            margin: 0;
            font-size: 0.9rem;
            color: #1E40AF;
        }
    </style>
</head>
<body class="admin-body">

<header class="admin-header">
    <div class="container">
        <div style="display:flex;justify-content:space-between;align-items:center;">
            <a href="/admin/dashboard.php" style="font-size:1.2rem;font-weight:700;color:var(--secondary);">
                <i class="fas fa-shield-alt" style="color:var(--primary);"></i> Moritech <span style="color:var(--primary);">Admin</span>
            </a>
            <div style="display:flex;align-items:center;gap:16px;">
                <span id="adminEmail" style="font-size:0.9rem;color:var(--medium);"></span>
                <a href="/admin/dashboard.php" class="btn btn-outline btn-sm"><i class="fas fa-arrow-left"></i> Dashboard</a>
                <button class="btn btn-outline btn-sm" onclick="adminLogout()" style="color:var(--error);border-color:var(--error);">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </div>
        </div>
    </div>
</header>

<div style="display:flex;">
    <aside class="admin-sidebar" id="adminSidebar">
        <a href="/admin/dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
        <a href="/admin/services.php"><i class="fas fa-cogs"></i> Services</a>
        <a href="/admin/categories.php"><i class="fas fa-folder"></i> Categories</a>
        <a href="/admin/blog-posts.php"><i class="fas fa-blog"></i> Blog Posts</a>
        <a href="/admin/analytics.php"><i class="fas fa-chart-bar"></i> Analytics</a>
        <a href="/admin/inquiries.php"><i class="fas fa-envelope"></i> Inquiries</a>
        <a href="/admin/settings.php" class="active"><i class="fas fa-cog"></i> Settings</a>
    </aside>
    
    <main class="admin-content">
        <h2 style="margin-bottom:6px;"><i class="fas fa-cog"></i> Site Settings</h2>
        <p style="color:var(--medium);font-size:0.9rem;margin-bottom:24px;">Manage your website configuration and preferences.</p>
        
        <?php echo $message; ?>
        
        <!-- Settings Tabs -->
        <div class="settings-tabs">
            <button class="settings-tab active" data-tab="general"><i class="fas fa-sliders-h"></i> General</button>
            <button class="settings-tab" data-tab="seo"><i class="fas fa-search"></i> SEO</button>
            <button class="settings-tab" data-tab="firebase"><i class="fas fa-database"></i> Firebase</button>
            <button class="settings-tab" data-tab="database"><i class="fas fa-server"></i> Database</button>
            <button class="settings-tab" data-tab="danger"><i class="fas fa-exclamation-triangle"></i> Danger Zone</button>
        </div>
        
        <!-- ==================== GENERAL SETTINGS ==================== -->
        <div class="settings-panel active" id="panel-general">
            <div class="admin-card">
                <h4 style="margin-bottom:20px;"><i class="fas fa-sliders-h"></i> General Settings</h4>
                <form method="POST" class="admin-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label><i class="fas fa-globe"></i> Site Name</label>
                            <input type="text" name="site_name" value="<?php echo h($siteName); ?>" required>
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-quote-right"></i> Tagline</label>
                            <input type="text" name="site_tagline" value="<?php echo h($tagline); ?>">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label><i class="fas fa-link"></i> Site URL</label>
                            <input type="url" name="site_url" value="<?php echo h($siteUrl); ?>" required>
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-clock"></i> Timezone</label>
                            <select name="timezone">
                                <?php
                                $timezones = ['Africa/Nairobi', 'Africa/Mombasa', 'Africa/Dar_es_Salaam', 'Africa/Kampala', 'Africa/Addis_Ababa'];
                                foreach ($timezones as $tz):
                                ?>
                                    <option value="<?php echo $tz; ?>" <?php echo $timezone === $tz ? 'selected' : ''; ?>><?php echo $tz; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label><i class="fab fa-whatsapp"></i> WhatsApp Number</label>
                            <input type="text" name="whatsapp_number" value="<?php echo h($whatsapp); ?>" placeholder="254700000000" required>
                            <p class="form-hint">Format: 254XXXXXXXXX (country code + number, no spaces)</p>
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-envelope"></i> Admin Email</label>
                            <input type="email" name="admin_email" value="<?php echo h($email); ?>" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label><i class="fas fa-phone"></i> Business Phone</label>
                            <input type="text" name="business_phone" value="<?php echo h($phone); ?>">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-map-marker-alt"></i> Location</label>
                            <input type="text" name="business_location" value="<?php echo h($location); ?>">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label><i class="fas fa-calendar-day"></i> Weekday Hours</label>
                            <input type="text" name="hours_weekday" value="<?php echo h($weekday); ?>" placeholder="8:00 AM - 9:00 PM">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-calendar-alt"></i> Saturday Hours</label>
                            <input type="text" name="hours_saturday" value="<?php echo h($saturday); ?>" placeholder="9:00 AM - 6:00 PM">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label><i class="fas fa-calendar-check"></i> Sunday Hours</label>
                            <input type="text" name="hours_sunday" value="<?php echo h($sunday); ?>" placeholder="12:00 PM - 6:00 PM">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-money-bill"></i> Currency Symbol</label>
                            <input type="text" name="currency_symbol" value="<?php echo h($currency); ?>" placeholder="Ksh">
                        </div>
                    </div>
                    <div class="form-actions">
                        <button type="submit" name="save_general" class="btn btn-primary"><i class="fas fa-save"></i> Save General Settings</button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- ==================== SEO SETTINGS ==================== -->
        <div class="settings-panel" id="panel-seo">
            <div class="admin-card">
                <h4 style="margin-bottom:20px;"><i class="fas fa-search"></i> SEO Settings</h4>
                <form method="POST" class="admin-form">
                    <div class="form-group">
                        <label><i class="fas fa-file-alt"></i> Meta Description</label>
                        <textarea name="meta_description" rows="3" placeholder="Brief description for search engines (150-160 characters)"><?php echo h($metaDesc); ?></textarea>
                        <p class="form-hint">This appears in Google search results. Keep it under 160 characters.</p>
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-tags"></i> Meta Keywords</label>
                        <input type="text" name="meta_keywords" value="<?php echo h($metaKeys); ?>" placeholder="keyword1, keyword2, keyword3">
                        <p class="form-hint">Comma-separated keywords. Less important for modern SEO but still useful.</p>
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-image"></i> OG Image URL</label>
                        <input type="text" name="og_image" value="<?php echo h($ogImage); ?>" placeholder="/static/img/og-image.jpg">
                        <p class="form-hint">Image shown when sharing on social media (Facebook, WhatsApp, Twitter). Recommended: 1200×630px.</p>
                    </div>
                    <div class="form-group">
                        <label><i class="fab fa-google"></i> Google Analytics ID</label>
                        <input type="text" name="google_analytics" value="<?php echo h($googleAnalytics); ?>" placeholder="G-XXXXXXXXXX or UA-XXXXXXXX-X">
                        <p class="form-hint">Your Google Analytics measurement ID for tracking visitors.</p>
                    </div>
                    <div class="form-actions">
                        <button type="submit" name="save_seo" class="btn btn-primary"><i class="fas fa-save"></i> Save SEO Settings</button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- ==================== FIREBASE SETTINGS ==================== -->
        <div class="settings-panel" id="panel-firebase">
            <div class="admin-card">
                <h4 style="margin-bottom:20px;"><i class="fas fa-database"></i> Firebase Admin Settings</h4>
                
                <div class="info-box">
                    <p><i class="fas fa-info-circle"></i> <strong>Note:</strong> Firebase configuration (API keys, project ID) is managed in <code>static/js/firebase-config.js</code>. This section only manages admin user UIDs.</p>
                </div>
                
                <form method="POST" class="admin-form">
                    <div class="form-group">
                        <label><i class="fas fa-user-shield"></i> Admin Firebase UIDs</label>
                        <textarea name="admin_uids" rows="3" placeholder="Enter Firebase UIDs, separated by commas"><?php echo h($adminUids ? (is_string($adminUids) && $adminUids[0] === '[' ? implode(', ', json_decode($adminUids, true)) : $adminUids) : ''); ?></textarea>
                        <p class="form-hint">Comma-separated Firebase UIDs of users who can access the admin panel. Find UIDs in Firebase Console → Authentication → Users.</p>
                    </div>
                    <div class="form-actions">
                        <button type="submit" name="save_firebase" class="btn btn-primary"><i class="fas fa-save"></i> Save Firebase Settings</button>
                    </div>
                </form>
                
                <div style="margin-top:24px;padding:16px;background:var(--off-white);border-radius:var(--radius-md);">
                    <h5 style="margin-bottom:8px;">Current Admin UIDs:</h5>
                    <div style="display:flex;flex-wrap:wrap;gap:8px;">
                        <?php 
                        $currentUids = json_decode($adminUids, true) ?: ADMIN_UIDS;
                        foreach ($currentUids as $uid): 
                        ?>
                            <span style="background:var(--primary-light);color:var(--primary-dark);padding:4px 12px;border-radius:var(--radius-full);font-size:0.8rem;font-family:monospace;"><?php echo h($uid); ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- ==================== DATABASE INFO ==================== -->
        <div class="settings-panel" id="panel-database">
            <div class="admin-card">
                <h4 style="margin-bottom:20px;"><i class="fas fa-server"></i> Database Information</h4>
                
                <div class="stat-grid" style="margin-bottom:24px;">
                    <div class="stat-card">
                        <h3><?php echo $dbSize; ?> MB</h3>
                        <p><i class="fas fa-database"></i> Database Size</p>
                    </div>
                    <div class="stat-card">
                        <h3><?php echo number_format($visitorLogCount); ?></h3>
                        <p><i class="fas fa-users"></i> Visitor Logs</p>
                    </div>
                    <div class="stat-card">
                        <h3><?php echo number_format($whatsappLogCount); ?></h3>
                        <p><i class="fab fa-whatsapp"></i> WhatsApp Logs</p>
                    </div>
                    <div class="stat-card">
                        <h3><?php echo number_format($inquiryCount); ?></h3>
                        <p><i class="fas fa-envelope"></i> Inquiries</p>
                    </div>
                    <div class="stat-card">
                        <h3><?php echo number_format($serviceCount); ?></h3>
                        <p><i class="fas fa-cogs"></i> Services</p>
                    </div>
                    <div class="stat-card">
                        <h3><?php echo number_format($blogCount); ?></h3>
                        <p><i class="fas fa-blog"></i> Blog Posts</p>
                    </div>
                </div>
                
                <table class="admin-table">
                    <thead><tr><th>Table</th><th>Records</th><th>Action</th></tr></thead>
                    <tbody>
                        <tr>
                            <td>visitor_logs</td>
                            <td><?php echo number_format($visitorLogCount); ?></td>
                            <td>
                                <form method="POST" style="display:inline;" onsubmit="return confirm('Clear all visitor logs?')">
                                    <button type="submit" name="clear_visitor_logs" class="btn btn-sm btn-outline" style="color:var(--error);border-color:var(--error);"><i class="fas fa-eraser"></i> Clear</button>
                                </form>
                            </td>
                        </tr>
                        <tr>
                            <td>whatsapp_clicks</td>
                            <td><?php echo number_format($whatsappLogCount); ?></td>
                            <td>
                                <form method="POST" style="display:inline;" onsubmit="return confirm('Clear all WhatsApp click logs?')">
                                    <button type="submit" name="clear_whatsapp_logs" class="btn btn-sm btn-outline" style="color:var(--error);border-color:var(--error);"><i class="fas fa-eraser"></i> Clear</button>
                                </form>
                            </td>
                        </tr>
                        <tr>
                            <td>contact_inquiries</td>
                            <td><?php echo number_format($inquiryCount); ?></td>
                            <td>
                                <form method="POST" style="display:inline;">
                                    <button type="submit" name="export_inquiries" class="btn btn-sm btn-outline"><i class="fas fa-download"></i> Export CSV</button>
                                </form>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- ==================== DANGER ZONE ==================== -->
        <div class="settings-panel" id="panel-danger">
            <div class="admin-card">
                <h4 style="margin-bottom:20px;color:var(--error);"><i class="fas fa-exclamation-triangle"></i> Danger Zone</h4>
                <p style="color:var(--medium);margin-bottom:24px;">These actions are irreversible. Please be absolutely certain before proceeding.</p>
                
                <div class="danger-zone" style="margin-bottom:20px;">
                    <h4><i class="fas fa-trash"></i> Clear All Visitor Logs</h4>
                    <p style="font-size:0.9rem;color:var(--medium);margin-bottom:12px;">This will permanently delete all visitor log records (<?php echo number_format($visitorLogCount); ?> records).</p>
                    <form method="POST" onsubmit="return confirm('PERMANENTLY delete ALL visitor logs? This cannot be undone!')">
                        <button type="submit" name="clear_visitor_logs" class="btn btn-danger"><i class="fas fa-trash"></i> Clear All Visitor Logs</button>
                    </form>
                </div>
                
                <div class="danger-zone" style="margin-bottom:20px;">
                    <h4><i class="fas fa-trash"></i> Clear All WhatsApp Click Logs</h4>
                    <p style="font-size:0.9rem;color:var(--medium);margin-bottom:12px;">This will permanently delete all WhatsApp click records (<?php echo number_format($whatsappLogCount); ?> records).</p>
                    <form method="POST" onsubmit="return confirm('PERMANENTLY delete ALL WhatsApp click logs? This cannot be undone!')">
                        <button type="submit" name="clear_whatsapp_logs" class="btn btn-danger"><i class="fas fa-trash"></i> Clear All WhatsApp Logs</button>
                    </form>
                </div>
                
                <div class="danger-zone">
                    <h4><i class="fas fa-database"></i> Database Backup Reminder</h4>
                    <p style="font-size:0.9rem;color:var(--medium);margin-bottom:12px;">
                        Regular backups are recommended. Use phpMyAdmin or MySQL command line to export your database.
                    </p>
                    <p style="font-size:0.85rem;color:var(--medium);">
                        <strong>Database:</strong> <?php echo DB_NAME; ?> | 
                        <strong>Size:</strong> <?php echo $dbSize; ?> MB | 
                        <strong>Host:</strong> <?php echo DB_HOST; ?>
                    </p>
                </div>
            </div>
        </div>
        
    </main>
</div>

<script>
// Tab switching
document.querySelectorAll('.settings-tab').forEach(function(tab) {
    tab.addEventListener('click', function() {
        // Update active tab
        document.querySelectorAll('.settings-tab').forEach(function(t) { t.classList.remove('active'); });
        this.classList.add('active');
        
        // Show panel
        var targetId = 'panel-' + this.getAttribute('data-tab');
        document.querySelectorAll('.settings-panel').forEach(function(p) { p.classList.remove('active'); });
        document.getElementById(targetId).classList.add('active');
    });
});
</script>

</body>
</html>