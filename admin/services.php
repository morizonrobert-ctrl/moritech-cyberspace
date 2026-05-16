<?php
$page_title = 'Manage Services - Admin';
require_once __DIR__ . '/../core/config.php';

$services = $pdo->query("SELECT s.*, sc.category_name FROM services s LEFT JOIN service_categories sc ON s.category = sc.category_name ORDER BY s.category, s.display_order")->fetchAll();
$categories = $pdo->query("SELECT * FROM service_categories WHERE status = 'active' ORDER BY category_name")->fetchAll();

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'add' || $_POST['action'] === 'edit') {
        $id = $_POST['id'] ?? null;
        $name = trim($_POST['service_name']);
        $slug = strtolower(str_replace(' ', '-', $name));
        $category = $_POST['category'];
        $price = floatval($_POST['price']);
        $description = trim($_POST['description']);
        $requirements = trim($_POST['requirements']);
        $isFeatured = isset($_POST['is_featured']) ? 1 : 0;
        $status = $_POST['status'];
        $displayOrder = intval($_POST['display_order']);
        
        try {
            if ($action === 'add') {
                $stmt = $pdo->prepare("INSERT INTO services (service_name, slug, category, price, description, requirements, is_featured, status, display_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$name, $slug, $category, $price, $description, $requirements, $isFeatured, $status, $displayOrder]);
                $message = '<div class="alert alert-success show">Service added successfully!</div>';
            } else {
                $stmt = $pdo->prepare("UPDATE services SET service_name=?, slug=?, category=?, price=?, description=?, requirements=?, is_featured=?, status=?, display_order=? WHERE id=?");
                $stmt->execute([$name, $slug, $category, $price, $description, $requirements, $isFeatured, $status, $displayOrder, $id]);
                $message = '<div class="alert alert-success show">Service updated successfully!</div>';
            }
            $services = $pdo->query("SELECT s.* FROM services s ORDER BY s.category, s.display_order")->fetchAll();
        } catch (PDOException $e) {
            $message = '<div class="alert alert-error show">Error: ' . $e->getMessage() . '</div>';
        }
    } elseif ($_POST['action'] === 'delete' && isset($_POST['id'])) {
        $stmt = $pdo->prepare("DELETE FROM services WHERE id = ?");
        $stmt->execute([$_POST['id']]);
        $message = '<div class="alert alert-success show">Service deleted.</div>';
        $services = $pdo->query("SELECT s.* FROM services s ORDER BY s.category, s.display_order")->fetchAll();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo h($page_title); ?></title>
    <link rel="icon" type="image/png" href="/static/img/favicon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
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
            <a href="/admin/dashboard.php" style="font-size:1.2rem;font-weight:700;color:var(--secondary);">
                <i class="fas fa-shield-alt" style="color:var(--primary);"></i> Moritech <span style="color:var(--primary);">Admin</span>
            </a>
            <div style="display:flex;align-items:center;gap:16px;">
                <a href="/admin/dashboard.php" class="btn btn-outline btn-sm"><i class="fas fa-arrow-left"></i> Dashboard</a>
                <a href="/" class="btn btn-outline btn-sm"><i class="fas fa-eye"></i> View Site</a>
                <button class="btn btn-outline btn-sm" onclick="auth.signOut().then(()=>window.location.href='/admin/')" style="color:var(--error);border-color:var(--error);"><i class="fas fa-sign-out-alt"></i> Logout</button>
            </div>
        </div>
    </div>
</header>

<div style="display:flex;">
    <aside class="admin-sidebar">
        <a href="/admin/dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
        <a href="/admin/services.php" class="active"><i class="fas fa-cogs"></i> Services</a>
        <a href="/admin/categories.php"><i class="fas fa-folder"></i> Categories</a>
        <a href="/admin/blog-posts.php"><i class="fas fa-blog"></i> Blog Posts</a>
        <a href="/admin/analytics.php"><i class="fas fa-chart-bar"></i> Analytics</a>
        <a href="/admin/inquiries.php"><i class="fas fa-envelope"></i> Inquiries</a>
        <a href="/admin/settings.php"><i class="fas fa-cog"></i> Settings</a>
    </aside>
    
    <main class="admin-content">
        <h2 style="margin-bottom:24px;"><i class="fas fa-cogs"></i> Manage Services</h2>
        
        <?php echo $message; ?>
        
        <!-- Add Service Button -->
        <button class="btn btn-primary" onclick="document.getElementById('serviceForm').style.display='block';document.getElementById('formTitle').textContent='Add New Service';document.getElementById('serviceAction').value='add';document.getElementById('serviceId').value='';document.getElementById('serviceForm').reset();" style="margin-bottom:20px;">
            <i class="fas fa-plus"></i> Add New Service
        </button>
        
        <!-- Service Form (hidden by default) -->
        <div class="admin-card" id="serviceForm" style="display:none; margin-bottom:24px;">
            <h3 id="formTitle" style="margin-bottom:16px;">Add New Service</h3>
            <form method="POST">
                <input type="hidden" name="action" id="serviceAction" value="add">
                <input type="hidden" name="id" id="serviceId">
                
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                    <div class="form-group">
                        <label>Service Name *</label>
                        <input type="text" name="service_name" required placeholder="e.g., KRA PIN Registration">
                    </div>
                    <div class="form-group">
                        <label>Category *</label>
                        <select name="category" required>
                            <option value="">Select Category</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo h($cat['category_name']); ?>"><?php echo h($cat['category_name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Price (Ksh) *</label>
                        <input type="number" name="price" step="0.01" required placeholder="e.g., 200">
                    </div>
                    <div class="form-group">
                        <label>Display Order</label>
                        <input type="number" name="display_order" value="0" placeholder="0 = first">
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" rows="3" placeholder="Brief description of the service"></textarea>
                </div>
                <div class="form-group">
                    <label>Requirements</label>
                    <input type="text" name="requirements" placeholder="e.g., National ID, KRA PIN">
                </div>
                
                <div style="display:flex;gap:20px;align-items:center;">
                    <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                        <input type="checkbox" name="is_featured" value="1"> Featured Service
                    </label>
                    <label style="display:flex;align-items:center;gap:8px;">
                        Status:
                        <select name="status">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </label>
                </div>
                
                <div style="margin-top:16px;display:flex;gap:12px;">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Service</button>
                    <button type="button" class="btn btn-outline" onclick="document.getElementById('serviceForm').style.display='none';">Cancel</button>
                </div>
            </form>
        </div>
        
        <!-- Services Table -->
        <div class="admin-card">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Service Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th>Featured</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($services)): ?>
                        <tr><td colspan="7" style="text-align:center;padding:40px;">No services found.</td></tr>
                    <?php else: ?>
                        <?php foreach ($services as $srv): ?>
                        <tr>
                            <td><?php echo $srv['display_order']; ?></td>
                            <td><strong><?php echo h($srv['service_name']); ?></strong></td>
                            <td><?php echo h($srv['category']); ?></td>
                            <td>Ksh <?php echo number_format($srv['price'], 0); ?></td>
                            <td><span style="color:<?php echo $srv['status']==='active'?'var(--success)':'var(--error)'; ?>;">● <?php echo ucfirst($srv['status']); ?></span></td>
                            <td><?php echo $srv['is_featured'] ? '⭐' : '—'; ?></td>
                            <td>
                                <button class="btn btn-sm btn-outline" onclick="editService(<?php echo htmlspecialchars(json_encode($srv)); ?>)" style="margin-right:4px;"><i class="fas fa-edit"></i></button>
                                <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this service?')">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?php echo $srv['id']; ?>">
                                    <button type="submit" class="btn btn-sm btn-outline" style="color:var(--error);border-color:var(--error);"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>

<script>
const ADMIN_UIDS = ['LdNaxiiHQ1hOtOSyTa1bC1Uq8Hp2'];
auth.onAuthStateChanged(u => { if(!u||!ADMIN_UIDS.includes(u.uid)) window.location.href='/admin/'; });

function editService(srv) {
    document.getElementById('serviceForm').style.display = 'block';
    document.getElementById('formTitle').textContent = 'Edit: ' + srv.service_name;
    document.getElementById('serviceAction').value = 'edit';
    document.getElementById('serviceId').value = srv.id;
    document.querySelector('[name=service_name]').value = srv.service_name;
    document.querySelector('[name=category]').value = srv.category;
    document.querySelector('[name=price]').value = srv.price;
    document.querySelector('[name=description]').value = srv.description || '';
    document.querySelector('[name=requirements]').value = srv.requirements || '';
    document.querySelector('[name=display_order]').value = srv.display_order;
    document.querySelector('[name=is_featured]').checked = srv.is_featured == 1;
    document.querySelector('[name=status]').value = srv.status;
    window.scrollTo({top: 0, behavior: 'smooth'});
}
</script>
</body>
</html>