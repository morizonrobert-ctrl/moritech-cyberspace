<?php
$page_title = 'Analytics - Admin';
require_once __DIR__ . '/../core/config.php';

// ==================== REAL DATA FROM DATABASE ====================

// Today's stats
$today = date('Y-m-d');
$todayStats = $pdo->prepare("SELECT * FROM daily_stats WHERE stat_date = ?");
$todayStats->execute([$today]);
$todayStats = $todayStats->fetch();

// Overall totals
$totalVisitors = $pdo->query("SELECT COUNT(*) FROM visitor_logs")->fetchColumn();
$totalClicks = $pdo->query("SELECT COUNT(*) FROM whatsapp_clicks")->fetchColumn();
$totalInquiries = $pdo->query("SELECT COUNT(*) FROM contact_inquiries")->fetchColumn();
$totalServices = $pdo->query("SELECT COUNT(*) FROM services WHERE status = 'active'")->fetchColumn();
$totalPosts = $pdo->query("SELECT COUNT(*) FROM blog_posts WHERE status = 'published'")->fetchColumn();

// Today's counts
$todayVisitors = $pdo->query("SELECT COUNT(*) FROM visitor_logs WHERE DATE(visited_at) = CURDATE()")->fetchColumn();
$todayClicks = $pdo->query("SELECT COUNT(*) FROM whatsapp_clicks WHERE DATE(clicked_at) = CURDATE()")->fetchColumn();
$todayInquiries = $pdo->query("SELECT COUNT(*) FROM contact_inquiries WHERE DATE(submitted_at) = CURDATE()")->fetchColumn();
$uniqueToday = $pdo->query("SELECT COUNT(DISTINCT ip_address) FROM visitor_logs WHERE DATE(visited_at) = CURDATE()")->fetchColumn();

// This week
$thisWeekVisitors = $pdo->query("SELECT COUNT(*) FROM visitor_logs WHERE WEEK(visited_at) = WEEK(CURDATE()) AND YEAR(visited_at) = YEAR(CURDATE())")->fetchColumn();
$thisWeekClicks = $pdo->query("SELECT COUNT(*) FROM whatsapp_clicks WHERE WEEK(clicked_at) = WEEK(CURDATE()) AND YEAR(clicked_at) = YEAR(CURDATE())")->fetchColumn();

// This month
$thisMonthVisitors = $pdo->query("SELECT COUNT(*) FROM visitor_logs WHERE MONTH(visited_at) = MONTH(CURDATE()) AND YEAR(visited_at) = YEAR(CURDATE())")->fetchColumn();
$thisMonthClicks = $pdo->query("SELECT COUNT(*) FROM whatsapp_clicks WHERE MONTH(clicked_at) = MONTH(CURDATE()) AND YEAR(clicked_at) = YEAR(CURDATE())")->fetchColumn();

// Peak hour today
$peakHour = $pdo->query("SELECT HOUR(visited_at) as hour, COUNT(*) as count FROM visitor_logs WHERE DATE(visited_at) = CURDATE() GROUP BY HOUR(visited_at) ORDER BY count DESC LIMIT 1")->fetch();

// Top services (WhatsApp clicks)
$topServices = $pdo->query("
    SELECT service_name, COUNT(*) as clicks 
    FROM whatsapp_clicks 
    WHERE service_name IS NOT NULL AND service_name != '' 
    GROUP BY service_name 
    ORDER BY clicks DESC 
    LIMIT 10
")->fetchAll();

// Top pages visited
$topPages = $pdo->query("
    SELECT page_visited, COUNT(*) as visits 
    FROM visitor_logs 
    GROUP BY page_visited 
    ORDER BY visits DESC 
    LIMIT 10
")->fetchAll();

// Recent visitors (last 50)
$recentVisitors = $pdo->query("
    SELECT * FROM visitor_logs 
    ORDER BY visited_at DESC 
    LIMIT 50
")->fetchAll();

// Recent WhatsApp clicks (last 50)
$recentClicks = $pdo->query("
    SELECT wc.*, s.category as service_category 
    FROM whatsapp_clicks wc 
    LEFT JOIN services s ON wc.service_id = s.id 
    ORDER BY wc.clicked_at DESC 
    LIMIT 50
")->fetchAll();

// Recent inquiries (last 20)
$recentInquiries = $pdo->query("
    SELECT * FROM contact_inquiries 
    ORDER BY submitted_at DESC 
    LIMIT 20
")->fetchAll();

// Daily visitor trend (last 30 days)
$visitorTrend = $pdo->query("
    SELECT DATE(visited_at) as date, COUNT(*) as count 
    FROM visitor_logs 
    WHERE visited_at >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
    GROUP BY DATE(visited_at) 
    ORDER BY date DESC
")->fetchAll();

// Daily WhatsApp trend (last 30 days)
$whatsappTrend = $pdo->query("
    SELECT DATE(clicked_at) as date, COUNT(*) as count 
    FROM whatsapp_clicks 
    WHERE clicked_at >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
    GROUP BY DATE(clicked_at) 
    ORDER BY date DESC
")->fetchAll();

// Daily inquiry trend (last 30 days)
$inquiryTrend = $pdo->query("
    SELECT DATE(submitted_at) as date, COUNT(*) as count 
    FROM contact_inquiries 
    WHERE submitted_at >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
    GROUP BY DATE(submitted_at) 
    ORDER BY date DESC
")->fetchAll();

// User type breakdown (guest vs logged in)
$guestVisitors = $pdo->query("SELECT COUNT(*) FROM visitor_logs WHERE firebase_uid = 'guest'")->fetchColumn();
$loggedInVisitors = $pdo->query("SELECT COUNT(*) FROM visitor_logs WHERE firebase_uid != 'guest'")->fetchColumn();

// Browser/Device breakdown
$deviceStats = $pdo->query("
    SELECT 
        CASE 
            WHEN user_agent LIKE '%Mobile%' OR user_agent LIKE '%Android%' OR user_agent LIKE '%iPhone%' THEN 'Mobile'
            WHEN user_agent LIKE '%Tablet%' OR user_agent LIKE '%iPad%' THEN 'Tablet'
            ELSE 'Desktop'
        END as device_type,
        COUNT(*) as count
    FROM visitor_logs 
    GROUP BY device_type 
    ORDER BY count DESC
")->fetchAll();

// Unread inquiries count
$unreadInquiries = $pdo->query("SELECT COUNT(*) FROM contact_inquiries WHERE is_read = 0")->fetchColumn();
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
    <script src="https://www.gstatic.com/firebasejs/9.23.0/firebase-app-compat.js"></script>
    <script src="https://www.gstatic.com/firebasejs/9.23.0/firebase-auth-compat.js"></script>
    <script src="/static/js/firebase-config.js"></script>
    <script src="/static/js/admin.js"></script>
    <style>
        .stat-icon { font-size: 1.5rem; }
        .chart-bar { display: inline-block; height: 20px; border-radius: 4px; min-width: 4px; transition: width 0.5s ease; }
        .chart-bar-teal { background: linear-gradient(135deg, var(--primary), var(--primary-dark)); }
        .chart-bar-green { background: linear-gradient(135deg, #25D366, #1DA851); }
        .chart-bar-blue { background: linear-gradient(135deg, #3B82F6, #1D4ED8); }
        .badge { display: inline-flex; align-items: center; gap: 4px; padding: 4px 10px; border-radius: var(--radius-full); font-size: 0.75rem; font-weight: 600; }
        .badge-success { background: #D1FAE5; color: #065F46; }
        .badge-info { background: #DBEAFE; color: #1E40AF; }
        .badge-warning { background: #FEF3C7; color: #92400E; }
        .badge-danger { background: #FEE2E2; color: #991B1B; }
        .page-badge { display: inline-block; padding: 2px 8px; background: var(--off-white); border-radius: 4px; font-size: 0.8rem; font-family: monospace; color: var(--secondary); }
        .trend-up { color: #10B981; }
        .trend-down { color: #EF4444; }
        .refresh-btn { cursor: pointer; transition: transform 0.3s ease; }
        .refresh-btn:hover { transform: rotate(180deg); }
        .last-updated { font-size: 0.8rem; color: var(--medium); }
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
                <span class="last-updated">Last updated: <?php echo date('H:i:s'); ?></span>
                <a href="/admin/analytics.php" class="refresh-btn" title="Refresh Data"><i class="fas fa-sync-alt"></i></a>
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
        <a href="/admin/analytics.php" class="active"><i class="fas fa-chart-bar"></i> Analytics</a>
        <a href="/admin/inquiries.php"><i class="fas fa-envelope"></i> Inquiries <?php if ($unreadInquiries > 0): ?><span class="badge badge-danger"><?php echo $unreadInquiries; ?></span><?php endif; ?></a>
        <a href="/admin/settings.php"><i class="fas fa-cog"></i> Settings</a>
    </aside>
    
    <main class="admin-content">
        <h2 style="margin-bottom:24px;"><i class="fas fa-chart-bar"></i> Analytics & Reports</h2>
        
        <!-- ==================== KEY METRICS ==================== -->
        <div class="stat-grid">
            <div class="stat-card">
                <h3><?php echo number_format($todayVisitors); ?></h3>
                <p><i class="fas fa-users stat-icon" style="color:var(--primary);"></i> Visitors Today</p>
                <span class="badge badge-success">▲ Live</span>
            </div>
            <div class="stat-card">
                <h3><?php echo number_format($todayClicks); ?></h3>
                <p><i class="fab fa-whatsapp stat-icon" style="color:#25D366;"></i> WhatsApp Clicks Today</p>
                <span class="badge badge-success">▲ Live</span>
            </div>
            <div class="stat-card">
                <h3><?php echo number_format($todayInquiries); ?></h3>
                <p><i class="fas fa-envelope stat-icon" style="color:#3B82F6;"></i> Inquiries Today</p>
                <span class="badge badge-info">Contact Form</span>
            </div>
            <div class="stat-card">
                <h3><?php echo number_format($uniqueToday); ?></h3>
                <p><i class="fas fa-fingerprint stat-icon"></i> Unique Visitors Today</p>
                <span class="badge badge-info">Unique IPs</span>
            </div>
            <div class="stat-card">
                <h3><?php echo number_format($thisWeekVisitors); ?></h3>
                <p><i class="fas fa-calendar-week stat-icon"></i> This Week</p>
                <span class="badge badge-warning">7 Days</span>
            </div>
            <div class="stat-card">
                <h3><?php echo number_format($thisMonthVisitors); ?></h3>
                <p><i class="fas fa-calendar-alt stat-icon"></i> This Month</p>
                <span class="badge badge-warning">30 Days</span>
            </div>
            <div class="stat-card">
                <h3><?php echo number_format($totalVisitors); ?></h3>
                <p><i class="fas fa-chart-line stat-icon"></i> Total Visitors</p>
                <span class="badge badge-info">All Time</span>
            </div>
            <div class="stat-card">
                <h3><?php echo number_format($totalClicks); ?></h3>
                <p><i class="fab fa-whatsapp stat-icon"></i> Total WhatsApp Clicks</p>
                <span class="badge badge-info">All Time</span>
            </div>
        </div>
        
        <!-- ==================== USER BREAKDOWN ==================== -->
        <div class="stat-grid" style="margin-top:0;">
            <div class="stat-card">
                <h3><?php echo number_format($guestVisitors); ?></h3>
                <p>👤 Guest Visitors</p>
                <span class="badge badge-info"><?php echo $totalVisitors > 0 ? round(($guestVisitors/$totalVisitors)*100) : 0; ?>%</span>
            </div>
            <div class="stat-card">
                <h3><?php echo number_format($loggedInVisitors); ?></h3>
                <p>🔒 Logged In Users</p>
                <span class="badge badge-info"><?php echo $totalVisitors > 0 ? round(($loggedInVisitors/$totalVisitors)*100) : 0; ?>%</span>
            </div>
            <?php foreach ($deviceStats as $device): ?>
            <div class="stat-card">
                <h3><?php echo number_format($device['count']); ?></h3>
                <p>
                    <?php if ($device['device_type'] === 'Mobile'): ?>📱
                    <?php elseif ($device['device_type'] === 'Tablet'): ?>📋
                    <?php else: ?>💻<?php endif; ?>
                    <?php echo $device['device_type']; ?> Users
                </p>
            </div>
            <?php endforeach; ?>
        </div>
        
        <!-- ==================== PEAK HOUR ==================== -->
        <?php if ($peakHour): ?>
        <div class="admin-card" style="margin-bottom:24px;">
            <div style="display:flex;align-items:center;gap:16px;">
                <div style="font-size:2.5rem;">🕐</div>
                <div>
                    <h4 style="margin:0;">Peak Activity Hour Today</h4>
                    <p style="margin:4px 0 0;">
                        <strong><?php echo $peakHour['hour'] ? date('g A', strtotime($peakHour['hour'] . ':00')) : 'N/A'; ?></strong> 
                        — <?php echo $peakHour['count']; ?> visitors during this hour
                    </p>
                </div>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- ==================== CHARTS ROW ==================== -->
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;">
            
            <!-- Top Services -->
            <div class="admin-card">
                <h4 style="margin-bottom:16px;"><i class="fab fa-whatsapp"></i> Top Services Requested</h4>
                <?php if (!empty($topServices)): ?>
                    <table class="admin-table">
                        <thead><tr><th>#</th><th>Service</th><th>Clicks</th><th>Bar</th></tr></thead>
                        <tbody>
                            <?php $rank = 1; $maxClicks = $topServices[0]['clicks'] ?? 1;
                            foreach ($topServices as $svc): ?>
                            <tr>
                                <td><?php echo $rank++; ?></td>
                                <td><?php echo h($svc['service_name']); ?></td>
                                <td><strong><?php echo $svc['clicks']; ?></strong></td>
                                <td><span class="chart-bar chart-bar-teal" style="width:<?php echo ($svc['clicks']/$maxClicks)*100; ?>%;"></span></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p style="color:var(--medium);text-align:center;padding:20px;">No WhatsApp clicks recorded yet.</p>
                <?php endif; ?>
            </div>
            
            <!-- Top Pages -->
            <div class="admin-card">
                <h4 style="margin-bottom:16px;"><i class="fas fa-file"></i> Most Visited Pages</h4>
                <?php if (!empty($topPages)): ?>
                    <table class="admin-table">
                        <thead><tr><th>#</th><th>Page</th><th>Visits</th><th>Bar</th></tr></thead>
                        <tbody>
                            <?php $rank = 1; $maxVisits = $topPages[0]['visits'] ?? 1;
                            foreach ($topPages as $pg): ?>
                            <tr>
                                <td><?php echo $rank++; ?></td>
                                <td><span class="page-badge"><?php echo h($pg['page_visited']); ?></span></td>
                                <td><strong><?php echo $pg['visits']; ?></strong></td>
                                <td><span class="chart-bar chart-bar-blue" style="width:<?php echo ($pg['visits']/$maxVisits)*100; ?>%;"></span></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p style="color:var(--medium);text-align:center;padding:20px;">No page visits recorded yet.</p>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- ==================== DAILY TRENDS ==================== -->
        <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:24px;margin-top:24px;">
            <!-- Visitor Trend -->
            <div class="admin-card">
                <h4 style="margin-bottom:16px;"><i class="fas fa-users"></i> Daily Visitors</h4>
                <?php if (!empty($visitorTrend)): 
                    $maxV = $visitorTrend[0]['count'] ?? 1; ?>
                    <?php foreach (array_slice($visitorTrend, 0, 7) as $d): ?>
                    <div style="display:flex;align-items:center;gap:8px;margin-bottom:6px;">
                        <span style="font-size:0.75rem;width:50px;"><?php echo date('D', strtotime($d['date'])); ?></span>
                        <span class="chart-bar chart-bar-teal" style="width:<?php echo ($d['count']/$maxV)*100; ?>%;"></span>
                        <span style="font-size:0.8rem;font-weight:600;"><?php echo $d['count']; ?></span>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p style="color:var(--medium);text-align:center;">No data yet.</p>
                <?php endif; ?>
            </div>
            
            <!-- WhatsApp Trend -->
            <div class="admin-card">
                <h4 style="margin-bottom:16px;"><i class="fab fa-whatsapp"></i> Daily WhatsApp Clicks</h4>
                <?php if (!empty($whatsappTrend)): 
                    $maxW = $whatsappTrend[0]['count'] ?? 1; ?>
                    <?php foreach (array_slice($whatsappTrend, 0, 7) as $d): ?>
                    <div style="display:flex;align-items:center;gap:8px;margin-bottom:6px;">
                        <span style="font-size:0.75rem;width:50px;"><?php echo date('D', strtotime($d['date'])); ?></span>
                        <span class="chart-bar chart-bar-green" style="width:<?php echo ($d['count']/$maxW)*100; ?>%;"></span>
                        <span style="font-size:0.8rem;font-weight:600;"><?php echo $d['count']; ?></span>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p style="color:var(--medium);text-align:center;">No data yet.</p>
                <?php endif; ?>
            </div>
            
            <!-- Inquiry Trend -->
            <div class="admin-card">
                <h4 style="margin-bottom:16px;"><i class="fas fa-envelope"></i> Daily Inquiries</h4>
                <?php if (!empty($inquiryTrend)): 
                    $maxI = $inquiryTrend[0]['count'] ?? 1; ?>
                    <?php foreach (array_slice($inquiryTrend, 0, 7) as $d): ?>
                    <div style="display:flex;align-items:center;gap:8px;margin-bottom:6px;">
                        <span style="font-size:0.75rem;width:50px;"><?php echo date('D', strtotime($d['date'])); ?></span>
                        <span class="chart-bar chart-bar-blue" style="width:<?php echo ($d['count']/$maxI)*100; ?>%;"></span>
                        <span style="font-size:0.8rem;font-weight:600;"><?php echo $d['count']; ?></span>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p style="color:var(--medium);text-align:center;">No data yet.</p>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- ==================== RECENT WHATSAPP CLICKS ==================== -->
        <div class="admin-card" style="margin-top:24px;">
            <h4 style="margin-bottom:16px;"><i class="fab fa-whatsapp"></i> Recent WhatsApp Clicks</h4>
            <?php if (!empty($recentClicks)): ?>
                <div style="overflow-x:auto;">
                    <table class="admin-table">
                        <thead><tr><th>Time</th><th>Service</th><th>Message</th><th>User</th></tr></thead>
                        <tbody>
                            <?php foreach (array_slice($recentClicks, 0, 15) as $c): ?>
                            <tr>
                                <td style="white-space:nowrap;font-size:0.85rem;"><?php echo date('M j, H:i', strtotime($c['clicked_at'])); ?></td>
                                <td><strong><?php echo h($c['service_name'] ?: 'N/A'); ?></strong></td>
                                <td style="max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;font-size:0.85rem;"><?php echo h(substr($c['user_message'] ?? '', 0, 50)); ?></td>
                                <td><?php echo ($c['firebase_uid'] === 'guest') ? '👤 Guest' : '🔒 User'; ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p style="color:var(--medium);text-align:center;padding:20px;">No WhatsApp clicks recorded yet.</p>
            <?php endif; ?>
        </div>
        
        <!-- ==================== RECENT VISITORS ==================== -->
        <div class="admin-card" style="margin-top:24px;">
            <h4 style="margin-bottom:16px;"><i class="fas fa-users"></i> Recent Visitors</h4>
            <?php if (!empty($recentVisitors)): ?>
                <div style="overflow-x:auto;">
                    <table class="admin-table">
                        <thead><tr><th>Time</th><th>Page</th><th>IP</th><th>User</th></tr></thead>
                        <tbody>
                            <?php foreach (array_slice($recentVisitors, 0, 15) as $v): ?>
                            <tr>
                                <td style="white-space:nowrap;font-size:0.85rem;"><?php echo date('M j, H:i', strtotime($v['visited_at'])); ?></td>
                                <td><span class="page-badge"><?php echo h($v['page_visited']); ?></span></td>
                                <td style="font-size:0.85rem;"><?php echo h($v['ip_address'] ?? '—'); ?></td>
                                <td><?php echo ($v['firebase_uid'] === 'guest') ? '👤 Guest' : '🔒 ' . h(substr($v['firebase_uid'], 0, 10)) . '...'; ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p style="color:var(--medium);text-align:center;padding:20px;">No visitors recorded yet.</p>
            <?php endif; ?>
        </div>
        
        <!-- ==================== TOTAL OVERVIEW ==================== -->
        <div class="admin-card" style="margin-top:24px;">
            <h4 style="margin-bottom:16px;"><i class="fas fa-database"></i> Database Overview</h4>
            <table class="admin-table">
                <tr><td>📦 Total Services</td><td><strong><?php echo number_format($totalServices); ?></strong></td></tr>
                <tr><td>📝 Published Blog Posts</td><td><strong><?php echo number_format($totalPosts); ?></strong></td></tr>
                <tr><td>👥 Total Visitors (All Time)</td><td><strong><?php echo number_format($totalVisitors); ?></strong></td></tr>
                <tr><td>💬 Total WhatsApp Clicks</td><td><strong><?php echo number_format($totalClicks); ?></strong></td></tr>
                <tr><td>✉️ Total Contact Inquiries</td><td><strong><?php echo number_format($totalInquiries); ?></strong> (<?php echo $unreadInquiries; ?> unread)</td></tr>
            </table>
        </div>
        
    </main>
</div>

</body>
</html>