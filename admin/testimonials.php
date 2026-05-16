<?php
// Moritech Cyberspace - Manage Testimonials
$page_title = 'Manage Testimonials - Admin';
require_once __DIR__ . '/../core/config.php';

// Handle actions
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['approve']) && isset($_POST['id'])) {
        $stmt = $pdo->prepare("UPDATE testimonials SET status = 'approved', approved_at = NOW() WHERE id = ?");
        $stmt->execute([$_POST['id']]);
        $message = '<div class="alert alert-success show">Testimonial approved!</div>';
    } elseif (isset($_POST['reject']) && isset($_POST['id'])) {
        $stmt = $pdo->prepare("UPDATE testimonials SET status = 'rejected' WHERE id = ?");
        $stmt->execute([$_POST['id']]);
        $message = '<div class="alert alert-success show">Testimonial rejected.</div>';
    } elseif (isset($_POST['feature']) && isset($_POST['id'])) {
        $stmt = $pdo->prepare("UPDATE testimonials SET is_featured = NOT is_featured WHERE id = ?");
        $stmt->execute([$_POST['id']]);
        $message = '<div class="alert alert-success show">Feature status toggled.</div>';
    } elseif (isset($_POST['delete']) && isset($_POST['id'])) {
        $stmt = $pdo->prepare("DELETE FROM testimonials WHERE id = ?");
        $stmt->execute([$_POST['id']]);
        $message = '<div class="alert alert-success show">Testimonial deleted.</div>';
    }
}

// Get testimonials
$filter = $_GET['filter'] ?? 'all';
$sql = "SELECT * FROM testimonials WHERE 1=1";
if ($filter === 'pending') $sql .= " AND status = 'pending'";
elseif ($filter === 'approved') $sql .= " AND status = 'approved'";
elseif ($filter === 'featured') $sql .= " AND is_featured = 1";
$sql .= " ORDER BY submitted_at DESC";
$testimonials = $pdo->query($sql)->fetchAll();

// Counts
$pendingCount = $pdo->query("SELECT COUNT(*) FROM testimonials WHERE status = 'pending'")->fetchColumn();
$approvedCount = $pdo->query("SELECT COUNT(*) FROM testimonials WHERE status = 'approved'")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo h($page_title); ?></title>
    <link rel="icon" type="image/png" href="/static/img/favicon.png">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="/static/css/main.css">
    <link rel="stylesheet" href="/static/css/admin.css">
    <script src="https://www.gstatic.com/firebasejs/9.23.0/firebase-app-compat.js"></script>
    <script src="https://www.gstatic.com/firebasejs/9.23.0/firebase-auth-compat.js"></script>
    <script src="/static/js/firebase-config.js"></script>
    <script src="/static/js/admin.js"></script>
    <style>
        .testimonial-admin-card {
            background: var(--white);
            border-radius: var(--radius-lg);
            padding: 20px 24px;
            margin-bottom: 16px;
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--light);
        }
        .testimonial-admin-card.pending {
            border-left: 4px solid var(--accent);
            background: #FFFDF5;
        }
        .testimonial-admin-card.approved {
            border-left: 4px solid var(--success);
        }
        .testimonial-admin-card.rejected {
            border-left: 4px solid var(--error);
            opacity: 0.7;
        }
        .testimonial-admin-card.featured {
            border-left: 4px solid #F59E0B;
            background: #FFFDF5;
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
        <a href="/admin/testimonials.php" class="active"><i class="fas fa-star"></i> Testimonials <?php if ($pendingCount > 0): ?><span style="background:var(--accent);color:white;padding:2px 8px;border-radius:10px;font-size:0.7rem;"><?php echo $pendingCount; ?></span><?php endif; ?></a>
        <a href="/admin/settings.php"><i class="fas fa-cog"></i> Settings</a>
    </aside>
    
    <main class="admin-content">
        <h2 style="margin-bottom:24px;"><i class="fas fa-star"></i> Manage Testimonials</h2>
        <?php echo $message; ?>
        
        <!-- Stats -->
        <div class="stat-grid" style="margin-bottom:24px;">
            <div class="stat-card">
                <h3 style="color:var(--accent);"><?php echo $pendingCount; ?></h3>
                <p>Pending Review</p>
            </div>
            <div class="stat-card">
                <h3 style="color:var(--success);"><?php echo $approvedCount; ?></h3>
                <p>Approved</p>
            </div>
        </div>
        
        <!-- Filter Tabs -->
        <div style="display:flex;gap:8px;margin-bottom:20px;flex-wrap:wrap;">
            <a href="?filter=all" class="btn btn-sm <?php echo $filter === 'all' ? 'btn-primary' : 'btn-outline'; ?>">All</a>
            <a href="?filter=pending" class="btn btn-sm <?php echo $filter === 'pending' ? 'btn-primary' : 'btn-outline'; ?>">Pending (<?php echo $pendingCount; ?>)</a>
            <a href="?filter=approved" class="btn btn-sm <?php echo $filter === 'approved' ? 'btn-primary' : 'btn-outline'; ?>">Approved</a>
            <a href="?filter=featured" class="btn btn-sm <?php echo $filter === 'featured' ? 'btn-primary' : 'btn-outline'; ?>">Featured</a>
        </div>
        
        <!-- Testimonials List -->
        <?php if (empty($testimonials)): ?>
            <div class="admin-card">
                <div style="text-align:center;padding:40px;">
                    <i class="fas fa-star" style="font-size:3rem;color:var(--light);display:block;margin-bottom:15px;"></i>
                    <p>No testimonials found.</p>
                </div>
            </div>
        <?php else: ?>
            <?php foreach ($testimonials as $t): ?>
                <div class="testimonial-admin-card <?php echo $t['status']; ?> <?php echo $t['is_featured'] ? 'featured' : ''; ?>">
                    <div style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:12px;">
                        <div>
                            <strong><?php echo h($t['name']); ?></strong>
                            <span style="color:var(--medium);font-size:0.85rem;">• <?php echo h($t['location']); ?></span>
                            <?php if ($t['service_used']): ?>
                                <span style="color:var(--primary);font-size:0.85rem;">• <?php echo h($t['service_used']); ?></span>
                            <?php endif; ?>
                            <span style="font-size:0.8rem;color:var(--medium);">• <?php echo h($t['email']); ?></span>
                        </div>
                        <div>
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <i class="fas fa-star" style="color:<?php echo $i <= $t['rating'] ? '#F59E0B' : 'var(--light)'; ?>;"></i>
                            <?php endfor; ?>
                            <span style="font-size:0.8rem;color:var(--medium);margin-left:8px;">
                                <?php echo date('M j, Y', strtotime($t['submitted_at'])); ?>
                            </span>
                        </div>
                    </div>
                    <p style="margin:12px 0;font-style:italic;">"<?php echo h($t['quote']); ?>"</p>
                    <div style="display:flex;gap:8px;flex-wrap:wrap;">
                        <?php if ($t['status'] === 'pending'): ?>
                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="id" value="<?php echo $t['id']; ?>">
                                <button type="submit" name="approve" class="btn btn-sm btn-success"><i class="fas fa-check"></i> Approve</button>
                                <button type="submit" name="reject" class="btn btn-sm btn-outline" style="color:var(--error);border-color:var(--error);"><i class="fas fa-times"></i> Reject</button>
                            </form>
                        <?php endif; ?>
                        <form method="POST" style="display:inline;">
                            <input type="hidden" name="id" value="<?php echo $t['id']; ?>">
                            <button type="submit" name="feature" class="btn btn-sm btn-outline">
                                <i class="fas fa-star<?php echo $t['is_featured'] ? '' : '-empty'; ?>"></i> 
                                <?php echo $t['is_featured'] ? 'Unfeature' : 'Feature'; ?>
                            </button>
                        </form>
                        <form method="POST" style="display:inline;" onsubmit="return confirm('Delete permanently?')">
                            <input type="hidden" name="id" value="<?php echo $t['id']; ?>">
                            <button type="submit" name="delete" class="btn btn-sm btn-outline" style="color:var(--error);border-color:var(--error);"><i class="fas fa-trash"></i></button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </main>
</div>

</body>
</html>