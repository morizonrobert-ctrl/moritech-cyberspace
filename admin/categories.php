<?php
$page_title = 'Manage Categories - Admin';
require_once __DIR__ . '/../core/config.php';

$categories = $pdo->query("SELECT sc.*, (SELECT COUNT(*) FROM services WHERE category = sc.category_name) as service_count FROM service_categories sc ORDER BY sc.category_name")->fetchAll();

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_category'])) {
        $name = trim($_POST['category_name']);
        $slug = strtolower(str_replace(' ', '-', $name));
        $desc = trim($_POST['description']);
        try {
            $stmt = $pdo->prepare("INSERT INTO service_categories (category_name, category_slug, description) VALUES (?, ?, ?)");
            $stmt->execute([$name, $slug, $desc]);
            $message = '<div class="alert alert-success show">Category added!</div>';
            $categories = $pdo->query("SELECT sc.*, (SELECT COUNT(*) FROM services WHERE category = sc.category_name) as service_count FROM service_categories sc ORDER BY sc.category_name")->fetchAll();
        } catch (PDOException $e) {
            $message = '<div class="alert alert-error show">Error: ' . $e->getMessage() . '</div>';
        }
    } elseif (isset($_POST['delete_category']) && isset($_POST['id'])) {
        $stmt = $pdo->prepare("DELETE FROM service_categories WHERE id = ?");
        $stmt->execute([$_POST['id']]);
        $message = '<div class="alert alert-success show">Category deleted.</div>';
        $categories = $pdo->query("SELECT sc.*, (SELECT COUNT(*) FROM services WHERE category = sc.category_name) as service_count FROM service_categories sc ORDER BY sc.category_name")->fetchAll();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo h($page_title); ?></title>
    <link rel="icon" type="image/png" href="/static/img/favicon.png">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="/static/css/main.css">
    <script src="https://www.gstatic.com/firebasejs/9.23.0/firebase-app-compat.js"></script>
    <script src="https://www.gstatic.com/firebasejs/9.23.0/firebase-auth-compat.js"></script>
    <script src="/static/js/firebase-config.js"></script>
</head>
<body class="admin-body">

<header class="admin-header">
    <div class="container">
        <div style="display:flex;justify-content:space-between;align-items:center;">
            <a href="/admin/dashboard.php" style="font-size:1.2rem;font-weight:700;color:var(--secondary);"><i class="fas fa-shield-alt" style="color:var(--primary);"></i> Moritech <span style="color:var(--primary);">Admin</span></a>
            <div style="display:flex;align-items:center;gap:16px;">
                <a href="/admin/dashboard.php" class="btn btn-outline btn-sm"><i class="fas fa-arrow-left"></i> Dashboard</a>
                <button class="btn btn-outline btn-sm" onclick="auth.signOut().then(()=>window.location.href='/admin/')" style="color:var(--error);border-color:var(--error);"><i class="fas fa-sign-out-alt"></i> Logout</button>
            </div>
        </div>
    </div>
</header>

<div style="display:flex;">
    <aside class="admin-sidebar">
        <a href="/admin/dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
        <a href="/admin/services.php"><i class="fas fa-cogs"></i> Services</a>
        <a href="/admin/categories.php" class="active"><i class="fas fa-folder"></i> Categories</a>
        <a href="/admin/blog-posts.php"><i class="fas fa-blog"></i> Blog Posts</a>
        <a href="/admin/analytics.php"><i class="fas fa-chart-bar"></i> Analytics</a>
        <a href="/admin/inquiries.php"><i class="fas fa-envelope"></i> Inquiries</a>
        <a href="/admin/settings.php"><i class="fas fa-cog"></i> Settings</a>
    </aside>
    
    <main class="admin-content">
        <h2 style="margin-bottom:24px;"><i class="fas fa-folder"></i> Manage Categories</h2>
        <?php echo $message; ?>
        
        <div class="admin-card" style="margin-bottom:24px;">
            <h4>Add New Category</h4>
            <form method="POST" style="margin-top:16px;">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                    <div class="form-group">
                        <label>Category Name</label>
                        <input type="text" name="category_name" required placeholder="e.g., KRA Services">
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <input type="text" name="description" placeholder="Brief description">
                    </div>
                </div>
                <button type="submit" name="add_category" class="btn btn-primary"><i class="fas fa-plus"></i> Add Category</button>
            </form>
        </div>
        
        <div class="admin-card">
            <table class="admin-table">
                <thead><tr><th>Category</th><th>Slug</th><th>Services</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php foreach ($categories as $cat): ?>
                    <tr>
                        <td><strong><?php echo h($cat['category_name']); ?></strong></td>
                        <td><?php echo h($cat['category_slug']); ?></td>
                        <td><?php echo $cat['service_count']; ?></td>
                        <td>
                            <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this category?')">
                                <input type="hidden" name="id" value="<?php echo $cat['id']; ?>">
                                <button type="submit" name="delete_category" class="btn btn-sm btn-outline" style="color:var(--error);border-color:var(--error);"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>

<script>
const ADMIN_UIDS = ['LdNaxiiHQ1hOtOSyTa1bC1Uq8Hp2'];
auth.onAuthStateChanged(u => { if(!u||!ADMIN_UIDS.includes(u.uid)) window.location.href='/admin/'; });
</script>
</body>
</html>