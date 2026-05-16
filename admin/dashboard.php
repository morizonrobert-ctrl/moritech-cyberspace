<?php
// Moritech Cyberspace - Admin Dashboard
require_once __DIR__ . '/../core/config.php';

// Define $page_title AFTER config is loaded
$page_title = 'Admin Dashboard - ' . SITE_NAME;

// Get stats from MySQL
try {
    $totalServices = $pdo->query("SELECT COUNT(*) FROM services")->fetchColumn();
    $activeServices = $pdo->query("SELECT COUNT(*) FROM services WHERE status = 'active'")->fetchColumn();
    $totalCategories = $pdo->query("SELECT COUNT(*) FROM service_categories")->fetchColumn();
    $totalPosts = $pdo->query("SELECT COUNT(*) FROM blog_posts")->fetchColumn();
    $publishedPosts = $pdo->query("SELECT COUNT(*) FROM blog_posts WHERE status = 'published'")->fetchColumn();
    $totalVisitors = $pdo->query("SELECT COUNT(*) FROM visitor_logs")->fetchColumn();
    $whatsappClicks = $pdo->query("SELECT COUNT(*) FROM whatsapp_clicks")->fetchColumn();
    $totalInquiries = $pdo->query("SELECT COUNT(*) FROM contact_inquiries")->fetchColumn();
    $unreadInquiries = $pdo->query("SELECT COUNT(*) FROM contact_inquiries WHERE is_read = 0")->fetchColumn();
    
    $todayVisitors = $pdo->query("SELECT COUNT(*) FROM visitor_logs WHERE DATE(visited_at) = CURDATE()")->fetchColumn();
    $todayWhatsApp = $pdo->query("SELECT COUNT(*) FROM whatsapp_clicks WHERE DATE(clicked_at) = CURDATE()")->fetchColumn();
    
    $recentVisitors = $pdo->query("SELECT * FROM visitor_logs ORDER BY visited_at DESC LIMIT 10")->fetchAll();
    $recentWhatsApp = $pdo->query("SELECT wc.*, s.service_name FROM whatsapp_clicks wc LEFT JOIN services s ON wc.service_id = s.id ORDER BY wc.clicked_at DESC LIMIT 10")->fetchAll();
    
} catch (PDOException $e) {
    $error = "Database error: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? h($page_title) : 'Admin Dashboard'; ?></title>
    <link rel="icon" type="image/png" href="/static/img/favicon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="/static/css/main.css">
     <link rel="stylesheet" href="/static/css/admin.css">
    <script src="https://www.gstatic.com/firebasejs/9.23.0/firebase-app-compat.js"></script>
    <script src="https://www.gstatic.com/firebasejs/9.23.0/firebase-auth-compat.js"></script>
    <script src="https://www.gstatic.com/firebasejs/9.23.0/firebase-firestore-compat.js"></script>
    <script src="/static/js/firebase-config.js"></script>
</head>
<body class="admin-body">

<header class="admin-header">
    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <a href="/admin/dashboard.php" style="font-size: 1.2rem; font-weight: 700; color: var(--secondary);">
                <i class="fas fa-shield-alt" style="color: var(--primary);"></i> Moritech <span style="color: var(--primary);">Admin</span>
            </a>
            <div style="display: flex; align-items: center; gap: 16px;">
                <span id="adminEmail" style="font-size: 0.9rem; color: var(--medium);"></span>
                <a href="/" class="btn btn-outline btn-sm"><i class="fas fa-eye"></i> View Site</a>
                <button class="btn btn-outline btn-sm" onclick="auth.signOut().then(function(){window.location.href='/admin/'})" style="color: var(--error); border-color: var(--error);">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </div>
        </div>
    </div>
</header>

<div style="display: flex;">
    <aside class="admin-sidebar" id="adminSidebar">
        <a href="/admin/dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
        <a href="/admin/services.php"><i class="fas fa-cogs"></i> Services</a>
        <a href="/admin/categories.php"><i class="fas fa-folder"></i> Categories</a>
        <a href="/admin/blog-posts.php"><i class="fas fa-blog"></i> Blog Posts</a>
        <a href="/admin/analytics.php"><i class="fas fa-chart-bar"></i> Analytics</a>
        <a href="/admin/inquiries.php"><i class="fas fa-envelope"></i> Inquiries <?php if (isset($unreadInquiries) && $unreadInquiries > 0): ?><span style="background: var(--error); color: white; padding: 2px 8px; border-radius: 10px; font-size: 0.75rem;"><?php echo $unreadInquiries; ?></span><?php endif; ?></a>
        <a href="/admin/settings.php"><i class="fas fa-cog"></i> Settings</a>
    </aside>
    
    <main class="admin-content">
        <h2 style="margin-bottom: 24px;"><i class="fas fa-tachometer-alt"></i> Dashboard</h2>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-error show"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <div class="stat-grid">
            <div class="stat-card">
                <h3><?php echo $activeServices ?? 0; ?></h3>
                <p><i class="fas fa-check-circle" style="color: var(--success);"></i> Active Services</p>
            </div>
            <div class="stat-card">
                <h3><?php echo $todayVisitors ?? 0; ?></h3>
                <p><i class="fas fa-users"></i> Today's Visitors</p>
            </div>
            <div class="stat-card">
                <h3><?php echo $todayWhatsApp ?? 0; ?></h3>
                <p><i class="fab fa-whatsapp"></i> WhatsApp Clicks Today</p>
            </div>
            <div class="stat-card">
                <h3><?php echo $publishedPosts ?? 0; ?></h3>
                <p><i class="fas fa-newspaper"></i> Published Posts</p>
            </div>
            <div class="stat-card">
                <h3><?php echo $unreadInquiries ?? 0; ?></h3>
                <p><i class="fas fa-envelope"></i> Unread Messages</p>
            </div>
            <div class="stat-card">
                <h3><?php echo $totalVisitors ?? 0; ?></h3>
                <p><i class="fas fa-chart-line"></i> Total Visitors</p>
            </div>
        </div>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
            <div class="admin-card">
                <h4 style="margin-bottom: 16px;"><i class="fab fa-whatsapp"></i> Recent WhatsApp Clicks</h4>
                <?php if (!empty($recentWhatsApp)): ?>
                    <table class="admin-table">
                        <thead><tr><th>Service</th><th>Time</th></tr></thead>
                        <tbody>
                            <?php foreach (array_slice($recentWhatsApp, 0, 5) as $click): ?>
                            <tr>
                                <td><?php echo h($click['service_name'] ?? 'N/A'); ?></td>
                                <td style="font-size: 0.8rem;"><?php echo isset($click['clicked_at']) ? date('M j, H:i', strtotime($click['clicked_at'])) : 'N/A'; ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p style="color: var(--medium); font-size: 0.9rem;">No clicks recorded yet.</p>
                <?php endif; ?>
            </div>
            
            <div class="admin-card">
                <h4 style="margin-bottom: 16px;"><i class="fas fa-users"></i> Recent Visitors</h4>
                <?php if (!empty($recentVisitors)): ?>
                    <table class="admin-table">
                        <thead><tr><th>Page</th><th>Time</th></tr></thead>
                        <tbody>
                            <?php foreach (array_slice($recentVisitors, 0, 5) as $visitor): ?>
                            <tr>
                                <td><?php echo h($visitor['page_visited']); ?></td>
                                <td style="font-size: 0.8rem;"><?php echo isset($visitor['visited_at']) ? date('M j, H:i', strtotime($visitor['visited_at'])) : 'N/A'; ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p style="color: var(--medium); font-size: 0.9rem;">No visitors recorded yet.</p>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="admin-card" style="margin-top: 24px;">
            <h4 style="margin-bottom: 16px;"><i class="fas fa-info-circle"></i> Overview</h4>
            <table class="admin-table">
                <tr><td>Total Services</td><td><strong><?php echo $totalServices ?? 0; ?></strong> (<?php echo $activeServices ?? 0; ?> active)</td></tr>
                <tr><td>Categories</td><td><strong><?php echo $totalCategories ?? 0; ?></strong></td></tr>
                <tr><td>Blog Posts</td><td><strong><?php echo $totalPosts ?? 0; ?></strong> (<?php echo $publishedPosts ?? 0; ?> published)</td></tr>
                <tr><td>Contact Inquiries</td><td><strong><?php echo $totalInquiries ?? 0; ?></strong> (<?php echo $unreadInquiries ?? 0; ?> unread)</td></tr>
                <tr><td>WhatsApp Clicks</td><td><strong><?php echo $whatsappClicks ?? 0; ?></strong></td></tr>
            </table>
        </div>
    </main>
</div>

<script>
var ADMIN_UIDS = ['LdNaxiiHQ1hOtOSyTa1bC1Uq8Hp2'];

auth.onAuthStateChanged(function(user) {
    if (!user || !ADMIN_UIDS.includes(user.uid)) {
        window.location.href = '/admin/';
    } else {
        document.getElementById('adminEmail').textContent = user.email;
    }
});
</script>

</body>
</html>