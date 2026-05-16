<?php
// Moritech Cyberspace - Contact Inquiries Management
$page_title = 'Contact Inquiries - Admin';
require_once __DIR__ . '/../core/config.php';

// Handle actions
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['mark_read']) && isset($_POST['id'])) {
        $stmt = $pdo->prepare("UPDATE contact_inquiries SET is_read = 1 WHERE id = ?");
        $stmt->execute([$_POST['id']]);
        $message = '<div class="alert alert-success show"><i class="fas fa-check-circle"></i> Inquiry marked as read.</div>';
    } elseif (isset($_POST['mark_unread']) && isset($_POST['id'])) {
        $stmt = $pdo->prepare("UPDATE contact_inquiries SET is_read = 0 WHERE id = ?");
        $stmt->execute([$_POST['id']]);
        $message = '<div class="alert alert-success show"><i class="fas fa-check-circle"></i> Inquiry marked as unread.</div>';
    } elseif (isset($_POST['delete']) && isset($_POST['id'])) {
        $stmt = $pdo->prepare("DELETE FROM contact_inquiries WHERE id = ?");
        $stmt->execute([$_POST['id']]);
        $message = '<div class="alert alert-success show"><i class="fas fa-check-circle"></i> Inquiry deleted permanently.</div>';
    } elseif (isset($_POST['mark_all_read'])) {
        $pdo->query("UPDATE contact_inquiries SET is_read = 1 WHERE is_read = 0");
        $message = '<div class="alert alert-success show"><i class="fas fa-check-circle"></i> All inquiries marked as read.</div>';
    } elseif (isset($_POST['delete_all_read'])) {
        $pdo->query("DELETE FROM contact_inquiries WHERE is_read = 1");
        $message = '<div class="alert alert-success show"><i class="fas fa-check-circle"></i> All read inquiries deleted.</div>';
    }
}

// Get inquiries with filters
$filter = $_GET['filter'] ?? 'all';
$search = $_GET['search'] ?? '';

$sql = "SELECT * FROM contact_inquiries WHERE 1=1";
$params = [];

if ($filter === 'unread') {
    $sql .= " AND is_read = 0";
} elseif ($filter === 'read') {
    $sql .= " AND is_read = 1";
}

if ($search) {
    $sql .= " AND (name LIKE ? OR email LIKE ? OR phone LIKE ? OR message LIKE ?)";
    $searchTerm = "%{$search}%";
    $params = array_merge($params, [$searchTerm, $searchTerm, $searchTerm, $searchTerm]);
}

$sql .= " ORDER BY submitted_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$inquiries = $stmt->fetchAll();

// Counts
$totalInquiries = $pdo->query("SELECT COUNT(*) FROM contact_inquiries")->fetchColumn();
$unreadCount = $pdo->query("SELECT COUNT(*) FROM contact_inquiries WHERE is_read = 0")->fetchColumn();
$readCount = $pdo->query("SELECT COUNT(*) FROM contact_inquiries WHERE is_read = 1")->fetchColumn();
$todayCount = $pdo->query("SELECT COUNT(*) FROM contact_inquiries WHERE DATE(submitted_at) = CURDATE()")->fetchColumn();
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
        .inquiry-card {
            background: var(--white);
            border-radius: var(--radius-lg);
            padding: 20px 24px;
            margin-bottom: 16px;
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--light);
            transition: var(--transition-fast);
            position: relative;
        }
        .inquiry-card:hover {
            box-shadow: var(--shadow-md);
            border-color: var(--primary);
        }
        .inquiry-card.unread {
            border-left: 4px solid var(--error);
            background: #FFF5F5;
        }
        .inquiry-card.read {
            border-left: 4px solid var(--light);
            opacity: 0.85;
        }
        .inquiry-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 12px;
        }
        .inquiry-meta {
            display: flex;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
        }
        .inquiry-meta-item {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 0.85rem;
            color: var(--medium);
        }
        .inquiry-meta-item i {
            color: var(--primary);
            width: 16px;
        }
        .inquiry-message {
            background: var(--off-white);
            padding: 16px;
            border-radius: var(--radius-md);
            margin: 12px 0;
            font-size: 0.95rem;
            line-height: 1.6;
            color: var(--dark);
        }
        .inquiry-actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }
        .unread-badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            background: var(--error);
            color: white;
            padding: 4px 12px;
            border-radius: var(--radius-full);
            font-size: 0.75rem;
            font-weight: 600;
        }
        .read-badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            background: var(--success);
            color: white;
            padding: 4px 12px;
            border-radius: var(--radius-full);
            font-size: 0.75rem;
            font-weight: 600;
        }
        .filter-tab {
            padding: 8px 20px;
            border-radius: var(--radius-full);
            font-size: 0.9rem;
            font-weight: 500;
            cursor: pointer;
            transition: var(--transition-fast);
            border: 2px solid var(--light);
            background: transparent;
            color: var(--medium);
            font-family: var(--font-main);
            white-space: nowrap;
        }
        .filter-tab:hover {
            border-color: var(--primary);
            color: var(--primary-dark);
        }
        .filter-tab.active {
            background: var(--primary);
            color: var(--white);
            border-color: var(--primary);
        }
        .filter-tab .count {
            display: inline-block;
            background: rgba(255,255,255,0.3);
            padding: 2px 8px;
            border-radius: var(--radius-full);
            font-size: 0.75rem;
            margin-left: 4px;
        }
        .filter-tab.active .count {
            background: rgba(255,255,255,0.3);
        }
        .search-box {
            display: flex;
            align-items: center;
            gap: 8px;
            background: var(--white);
            border: 2px solid var(--light);
            border-radius: var(--radius-full);
            padding: 8px 16px;
            flex: 1;
            max-width: 350px;
        }
        .search-box input {
            border: none;
            outline: none;
            flex: 1;
            font-family: var(--font-main);
            font-size: 0.9rem;
        }
        .search-box button {
            background: none;
            border: none;
            cursor: pointer;
            color: var(--primary);
            font-size: 1rem;
        }
        .reply-btn {
            background: #25D366;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: var(--radius-full);
            cursor: pointer;
            font-family: var(--font-main);
            font-size: 0.85rem;
            font-weight: 500;
            transition: var(--transition-fast);
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .reply-btn:hover {
            background: #1DA851;
            transform: translateY(-1px);
        }
        .reply-btn-email {
            background: var(--secondary);
        }
        .reply-btn-email:hover {
            background: var(--secondary-light);
        }
        .reply-btn-call {
            background: var(--white);
            color: var(--primary-dark);
            border: 2px solid var(--primary);
        }
        .reply-btn-call:hover {
            background: var(--primary);
            color: white;
        }
        .empty-state-inquiry {
            text-align: center;
            padding: 60px 20px;
        }
        .empty-state-inquiry i {
            font-size: 4rem;
            color: var(--light);
            display: block;
            margin-bottom: 20px;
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
        <a href="/admin/inquiries.php" class="active"><i class="fas fa-envelope"></i> Inquiries <?php if ($unreadCount > 0): ?><span style="background:var(--error);color:white;padding:2px 8px;border-radius:10px;font-size:0.7rem;"><?php echo $unreadCount; ?></span><?php endif; ?></a>
        <a href="/admin/settings.php"><i class="fas fa-cog"></i> Settings</a>
    </aside>
    
    <main class="admin-content">
        <h2 style="margin-bottom:8px;"><i class="fas fa-envelope"></i> Contact Inquiries</h2>
        <p style="color:var(--medium);font-size:0.9rem;margin-bottom:24px;">
            Manage messages from your website visitors. Reply via WhatsApp, email, or phone.
        </p>
        
        <?php echo $message; ?>
        
        <!-- ==================== STATS ROW ==================== -->
        <div class="stat-grid" style="margin-bottom:24px;">
            <div class="stat-card">
                <h3><?php echo $totalInquiries; ?></h3>
                <p>Total Messages</p>
            </div>
            <div class="stat-card">
                <h3 style="color:var(--error);"><?php echo $unreadCount; ?></h3>
                <p>Unread</p>
            </div>
            <div class="stat-card">
                <h3 style="color:var(--success);"><?php echo $readCount; ?></h3>
                <p>Read</p>
            </div>
            <div class="stat-card">
                <h3><?php echo $todayCount; ?></h3>
                <p>Today</p>
            </div>
        </div>
        
        <!-- ==================== FILTERS & SEARCH ==================== -->
        <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;margin-bottom:20px;">
            <div style="display:flex;gap:8px;flex-wrap:wrap;">
                <a href="?filter=all<?php echo $search ? '&search=' . urlencode($search) : ''; ?>" class="filter-tab <?php echo $filter === 'all' ? 'active' : ''; ?>">
                    <i class="fas fa-inbox"></i> All <span class="count"><?php echo $totalInquiries; ?></span>
                </a>
                <a href="?filter=unread<?php echo $search ? '&search=' . urlencode($search) : ''; ?>" class="filter-tab <?php echo $filter === 'unread' ? 'active' : ''; ?>">
                    <i class="fas fa-envelope"></i> Unread <span class="count"><?php echo $unreadCount; ?></span>
                </a>
                <a href="?filter=read<?php echo $search ? '&search=' . urlencode($search) : ''; ?>" class="filter-tab <?php echo $filter === 'read' ? 'active' : ''; ?>">
                    <i class="fas fa-check"></i> Read <span class="count"><?php echo $readCount; ?></span>
                </a>
            </div>
            
            <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
                <form method="GET" style="display:flex;gap:8px;align-items:center;">
                    <input type="hidden" name="filter" value="<?php echo h($filter); ?>">
                    <div class="search-box">
                        <i class="fas fa-search" style="color:var(--medium);"></i>
                        <input type="text" name="search" placeholder="Search by name, email, or phone..." value="<?php echo h($search); ?>">
                        <button type="submit"><i class="fas fa-arrow-right"></i></button>
                    </div>
                    <?php if ($search): ?>
                        <a href="?filter=<?php echo h($filter); ?>" class="btn btn-sm btn-outline" style="color:var(--error);border-color:var(--error);">
                            <i class="fas fa-times"></i> Clear
                        </a>
                    <?php endif; ?>
                </form>
            </div>
        </div>
        
        <!-- ==================== BULK ACTIONS ==================== -->
        <?php if ($unreadCount > 0 || $readCount > 0): ?>
        <div style="display:flex;gap:8px;margin-bottom:20px;flex-wrap:wrap;">
            <?php if ($unreadCount > 0): ?>
            <form method="POST" style="display:inline;">
                <button type="submit" name="mark_all_read" class="btn btn-sm btn-outline">
                    <i class="fas fa-check-double"></i> Mark All as Read
                </button>
            </form>
            <?php endif; ?>
            <?php if ($readCount > 0): ?>
            <form method="POST" style="display:inline;" onsubmit="return confirm('Delete ALL read inquiries? This cannot be undone.');">
                <button type="submit" name="delete_all_read" class="btn btn-sm btn-outline" style="color:var(--error);border-color:var(--error);">
                    <i class="fas fa-trash"></i> Delete All Read
                </button>
            </form>
            <?php endif; ?>
        </div>
        <?php endif; ?>
        
        <!-- ==================== INQUIRIES LIST ==================== -->
        <?php if (empty($inquiries)): ?>
            <div class="admin-card">
                <div class="empty-state-inquiry">
                    <?php if ($filter === 'unread'): ?>
                        <i class="fas fa-check-circle" style="color:var(--success);"></i>
                        <h3>All Caught Up!</h3>
                        <p>No unread messages. Great job staying on top of inquiries!</p>
                    <?php elseif ($search): ?>
                        <i class="fas fa-search"></i>
                        <h3>No Results Found</h3>
                        <p>No inquiries match your search "<?php echo h($search); ?>".</p>
                        <a href="?filter=<?php echo h($filter); ?>" class="btn btn-outline btn-sm">Clear Search</a>
                    <?php else: ?>
                        <i class="fas fa-inbox"></i>
                        <h3>No Messages Yet</h3>
                        <p>Contact form submissions will appear here.</p>
                    <?php endif; ?>
                </div>
            </div>
        <?php else: ?>
            <?php foreach ($inquiries as $inquiry): ?>
                <div class="inquiry-card <?php echo $inquiry['is_read'] ? 'read' : 'unread'; ?>" id="inquiry-<?php echo $inquiry['id']; ?>">
                    
                    <!-- Header -->
                    <div class="inquiry-header">
                        <div>
                            <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
                                <h4 style="margin:0;"><?php echo h($inquiry['name']); ?></h4>
                                <?php if (!$inquiry['is_read']): ?>
                                    <span class="unread-badge"><i class="fas fa-circle"></i> New</span>
                                <?php else: ?>
                                    <span class="read-badge"><i class="fas fa-check-circle"></i> Read</span>
                                <?php endif; ?>
                            </div>
                            <div class="inquiry-meta" style="margin-top:8px;">
                                <span class="inquiry-meta-item">
                                    <i class="fas fa-envelope"></i>
                                    <a href="mailto:<?php echo h($inquiry['email']); ?>" style="color:var(--primary);"><?php echo h($inquiry['email']); ?></a>
                                </span>
                                <?php if ($inquiry['phone']): ?>
                                <span class="inquiry-meta-item">
                                    <i class="fas fa-phone"></i>
                                    <a href="tel:<?php echo h(str_replace(' ', '', $inquiry['phone'])); ?>" style="color:var(--primary);"><?php echo h($inquiry['phone']); ?></a>
                                </span>
                                <?php endif; ?>
                                <span class="inquiry-meta-item">
                                    <i class="far fa-clock"></i>
                                    <?php echo date('F j, Y \a\t g:i A', strtotime($inquiry['submitted_at'])); ?>
                                </span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Message -->
                    <div class="inquiry-message">
                        <?php echo nl2br(h($inquiry['message'])); ?>
                    </div>
                    
                    <!-- Actions -->
                    <div class="inquiry-actions">
                        <!-- Reply via WhatsApp -->
                        <a href="https://wa.me/<?php echo WHATSAPP_NUMBER; ?>?text=<?php echo urlencode('Hello ' . $inquiry['name'] . ', thank you for contacting Moritech Cyberspace. Regarding your message: "' . substr($inquiry['message'], 0, 100) . '..." - we would like to assist you.'); ?>" 
                           class="reply-btn" target="_blank" rel="noopener">
                            <i class="fab fa-whatsapp"></i> Reply via WhatsApp
                        </a>
                        
                        <!-- Reply via Email -->
                        <a href="mailto:<?php echo h($inquiry['email']); ?>?subject=Re: Your Inquiry - Moritech Cyberspace&body=Hello <?php echo urlencode($inquiry['name']); ?>,%0D%0A%0D%0AThank you for contacting Moritech Cyberspace.%0D%0A%0D%0ARegarding your message:%0D%0A"<?php echo urlencode(substr($inquiry['message'], 0, 200)); ?>"%0D%0A%0D%0AWe would like to assist you. Please let us know how we can help.%0D%0A%0D%0ABest regards,%0D%0AMoritech Cyberspace Team%0D%0A<?php echo ADMIN_EMAIL; ?>" 
                           class="reply-btn reply-btn-email" target="_blank">
                            <i class="fas fa-envelope"></i> Reply via Email
                        </a>
                        
                        <!-- Call -->
                        <?php if ($inquiry['phone']): ?>
                        <a href="tel:<?php echo h(str_replace(' ', '', $inquiry['phone'])); ?>" 
                           class="reply-btn reply-btn-call">
                            <i class="fas fa-phone"></i> Call
                        </a>
                        <?php endif; ?>
                        
                        <!-- Mark Read/Unread -->
                        <form method="POST" style="display:inline;">
                            <input type="hidden" name="id" value="<?php echo $inquiry['id']; ?>">
                            <?php if (!$inquiry['is_read']): ?>
                                <button type="submit" name="mark_read" class="btn btn-sm btn-outline" title="Mark as Read">
                                    <i class="fas fa-check"></i>
                                </button>
                            <?php else: ?>
                                <button type="submit" name="mark_unread" class="btn btn-sm btn-outline" title="Mark as Unread">
                                    <i class="fas fa-envelope"></i>
                                </button>
                            <?php endif; ?>
                        </form>
                        
                        <!-- Delete -->
                        <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this inquiry permanently?');">
                            <input type="hidden" name="id" value="<?php echo $inquiry['id']; ?>">
                            <button type="submit" name="delete" class="btn btn-sm btn-outline" style="color:var(--error);border-color:var(--error);" title="Delete">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
            
            <!-- Count -->
            <p style="text-align:center;color:var(--medium);font-size:0.85rem;margin-top:16px;">
                Showing <?php echo count($inquiries); ?> of <?php echo $totalInquiries; ?> total inquiries
                <?php if ($filter !== 'all'): ?> • Filtered by: <?php echo ucfirst($filter); ?><?php endif; ?>
                <?php if ($search): ?> • Search: "<?php echo h($search); ?>"<?php endif; ?>
            </p>
        <?php endif; ?>
        
    </main>
</div>

</body>
</html>