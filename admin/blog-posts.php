<?php
$page_title = 'Manage Blog Posts - Admin';

require_once __DIR__ . '/../core/config.php';

$posts = $pdo->query("SELECT * FROM blog_posts ORDER BY created_at DESC")->fetchAll();

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($_POST['action'] === 'add' || $_POST['action'] === 'edit') {
        $id = $_POST['id'] ?? null;
        $title = trim($_POST['title']);
        $slug = strtolower(str_replace(' ', '-', $title));
        $content = $_POST['content'];
        $excerpt = trim($_POST['excerpt']) ?: substr(strip_tags($content), 0, 150);
        $category = $_POST['category'];
        $metaDesc = trim($_POST['meta_description']);
        $status = $_POST['status'];
        $externalLink = trim($_POST['external_link'] ?? '');
        $author = trim($_POST['author'] ?? 'Moritech Team');
        
        // ==================== IMAGE UPLOAD HANDLING ====================
        $featuredImage = trim($_POST['featured_image'] ?? 'default.jpg');
        
        // Handle file upload
        if (isset($_FILES['blog_image']) && $_FILES['blog_image']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/../static/img/blog/';
            
            // Create directory if it doesn't exist
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            
            $fileTmpPath = $_FILES['blog_image']['tmp_name'];
            $fileName = $_FILES['blog_image']['name'];
            $fileSize = $_FILES['blog_image']['size'];
            $fileType = $_FILES['blog_image']['type'];
            
            // Allowed file types
            $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
            
            $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
            
            // Validate file
            if (!in_array($fileType, $allowedTypes) && !in_array($fileExtension, $allowedExtensions)) {
                $message = '<div class="alert alert-error show"><i class="fas fa-exclamation-circle"></i> Invalid file type. Please upload JPG, PNG, or WebP images only.</div>';
            } elseif ($fileSize > 5 * 1024 * 1024) { // 5MB max
                $message = '<div class="alert alert-error show"><i class="fas fa-exclamation-circle"></i> File too large. Maximum size is 5MB.</div>';
            } else {
                // Generate unique filename
                $newFileName = 'blog-' . time() . '-' . preg_replace('/[^a-zA-Z0-9]/', '-', $fileName);
                $newFileName = preg_replace('/-+/', '-', $newFileName);
                $newFileName = strtolower($newFileName);
                $destPath = $uploadDir . $newFileName;
                
                if (move_uploaded_file($fileTmpPath, $destPath)) {
                    $featuredImage = $newFileName;
                } else {
                    $message = '<div class="alert alert-error show"><i class="fas fa-exclamation-circle"></i> Failed to upload image. Please try again.</div>';
                }
            }
        }
        
        // If external link provided, store it as [link:URL] in content
        if ($externalLink && strpos($content, '[link:') === false) {
            $content = "[link:" . $externalLink . "]\n\n" . $content;
        }
        
        // Only proceed if no upload error
        if (empty($message)) {
            try {
                if ($_POST['action'] === 'add') {
                    $stmt = $pdo->prepare("INSERT INTO blog_posts (title, slug, content, excerpt, category, meta_description, status, featured_image, author) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
                    $stmt->execute([$title, $slug, $content, $excerpt, $category, $metaDesc, $status, $featuredImage, $author]);
                    $message = '<div class="alert alert-success show"><i class="fas fa-check-circle"></i> Post published successfully! <a href="/blog.php?post=' . $slug . '" target="_blank">View Post</a></div>';
                } else {
                    $stmt = $pdo->prepare("UPDATE blog_posts SET title=?, slug=?, content=?, excerpt=?, category=?, meta_description=?, status=?, featured_image=?, author=? WHERE id=?");
                    $stmt->execute([$title, $slug, $content, $excerpt, $category, $metaDesc, $status, $featuredImage, $author, $id]);
                    $message = '<div class="alert alert-success show"><i class="fas fa-check-circle"></i> Post updated successfully! <a href="/blog.php?post=' . $slug . '" target="_blank">View Post</a></div>';
                }
                $posts = $pdo->query("SELECT * FROM blog_posts ORDER BY created_at DESC")->fetchAll();
            } catch (PDOException $e) {
                $message = '<div class="alert alert-error show"><i class="fas fa-exclamation-circle"></i> Error: ' . h($e->getMessage()) . '</div>';
            }
        }
    } elseif ($_POST['action'] === 'delete' && isset($_POST['id'])) {
        // Get image filename before deleting
        $imgStmt = $pdo->prepare("SELECT featured_image FROM blog_posts WHERE id = ?");
        $imgStmt->execute([$_POST['id']]);
        $imgToDelete = $imgStmt->fetchColumn();
        
        // Delete the record
        $stmt = $pdo->prepare("DELETE FROM blog_posts WHERE id = ?");
        $stmt->execute([$_POST['id']]);
        
        // Optionally delete the image file (if not default and not used by other posts)
        if ($imgToDelete && $imgToDelete !== 'default.jpg') {
            $imgPath = __DIR__ . '/../static/img/blog/' . $imgToDelete;
            // Check if any other post uses this image
            $usageCheck = $pdo->prepare("SELECT COUNT(*) FROM blog_posts WHERE featured_image = ?");
            $usageCheck->execute([$imgToDelete]);
            if ($usageCheck->fetchColumn() == 0 && file_exists($imgPath)) {
                unlink($imgPath);
            }
        }
        
        $message = '<div class="alert alert-success show">Post deleted.</div>';
        $posts = $pdo->query("SELECT * FROM blog_posts ORDER BY created_at DESC")->fetchAll();
    }
    $post = getBlogPost($slug);
}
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
        .form-hint { font-size: 0.8rem; color: var(--medium); margin-top: 4px; }
        .form-hint i { color: var(--primary); }
        
        .image-upload-area {
            border: 2px dashed var(--light);
            border-radius: var(--radius-lg);
            padding: 30px;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s ease;
            background: var(--off-white);
            position: relative;
            overflow: hidden;
        }
        .image-upload-area:hover {
            border-color: var(--primary);
            background: var(--primary-light);
        }
        .image-upload-area.has-image {
            border-color: var(--success);
            background: #F0FFF4;
        }
        .image-upload-area i {
            font-size: 2.5rem;
            color: var(--medium);
            display: block;
            margin-bottom: 12px;
        }
        .image-upload-area.has-image i {
            color: var(--success);
        }
        .image-upload-area p {
            margin: 0;
            font-size: 0.9rem;
            color: var(--medium);
        }
        .image-upload-area .file-name {
            font-weight: 600;
            color: var(--primary-dark);
        }
        .image-preview {
            max-width: 300px;
            max-height: 180px;
            border-radius: var(--radius-md);
            margin: 12px auto 0;
            display: none;
            box-shadow: var(--shadow-md);
        }
        .image-preview.show {
            display: block;
        }
        .existing-image-preview {
            max-width: 200px;
            max-height: 120px;
            border-radius: var(--radius-md);
            margin-top: 8px;
            box-shadow: var(--shadow-sm);
        }
        .external-link-preview {
            display: none;
            padding: 10px 14px;
            background: var(--primary-light);
            border-radius: var(--radius-md);
            margin-top: 8px;
            font-size: 0.85rem;
        }
        .external-link-preview.show { display: block; }
        .external-link-preview a { color: var(--primary-dark); font-weight: 600; word-break: break-all; }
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
                <a href="/blog.php" class="btn btn-outline btn-sm" target="_blank"><i class="fas fa-eye"></i> View Blog</a>
                <a href="/admin/dashboard.php" class="btn btn-outline btn-sm"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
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
        <a href="/admin/blog-posts.php" class="active"><i class="fas fa-blog"></i> Blog Posts</a>
        <a href="/admin/analytics.php"><i class="fas fa-chart-bar"></i> Analytics</a>
        <a href="/admin/inquiries.php"><i class="fas fa-envelope"></i> Inquiries</a>
        <a href="/admin/settings.php"><i class="fas fa-cog"></i> Settings</a>
    </aside>
    
    <main class="admin-content">
        <h2 style="margin-bottom:24px;"><i class="fas fa-blog"></i> Manage Blog Posts</h2>
        <?php echo $message; ?>
        
        <!-- Add New Post Button -->
        <button class="btn btn-primary" onclick="showForm('add')" style="margin-bottom:20px;">
            <i class="fas fa-plus"></i> New Post
        </button>
        
        <!-- Blog Post Form -->
        <div class="admin-card" id="postForm" style="display:none;margin-bottom:24px;">
            <h3 id="formTitle" style="margin-bottom:20px;">
                <i class="fas fa-pen"></i> New Post
            </h3>
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" id="postAction" value="add">
                <input type="hidden" name="id" id="postId">
                
                <!-- Title -->
                <div class="form-group">
                    <label><i class="fas fa-heading"></i> Post Title *</label>
                    <input type="text" name="title" id="postTitle" required placeholder="e.g., How to File KRA Returns Online">
                </div>
                
                <!-- Row: Category + Author -->
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                    <div class="form-group">
                        <label><i class="fas fa-folder"></i> Category</label>
                        <input type="text" name="category" id="postCategory" placeholder="e.g., KRA Services, SHA, Guides">
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-user"></i> Author</label>
                        <input type="text" name="author" id="postAuthor" placeholder="Moritech Team" value="Moritech Team">
                    </div>
                </div>
                
                <!-- External Link Section -->
                <div class="form-group" style="background:var(--off-white);padding:16px;border-radius:var(--radius-md);border:2px dashed var(--light);">
                    <label style="font-size:1rem;">
                        <i class="fas fa-external-link-alt" style="color:var(--primary);"></i> 
                        <strong>External Blog Link</strong>
                        <span style="font-weight:400;color:var(--medium);font-size:0.85rem;">(Optional)</span>
                    </label>
                    <input type="url" name="external_link" id="postExternalLink" 
                           placeholder="https://example.com/full-article" 
                           style="margin-top:4px;">
                    <p class="form-hint">
                        <i class="fas fa-info-circle"></i> 
                        Paste the full URL if this post should link to an external website. 
                        If left empty, the post will open on Moritech's blog page.
                    </p>
                    <div class="external-link-preview" id="linkPreview">
                        <i class="fas fa-link"></i> 
                        Readers will be directed to: <a href="#" id="linkPreviewUrl" target="_blank"></a>
                    </div>
                </div>
                
                <!-- Excerpt -->
                <div class="form-group">
                    <label><i class="fas fa-align-left"></i> Excerpt (Short Description)</label>
                    <textarea name="excerpt" id="postExcerpt" rows="2" placeholder="Brief summary shown on blog listing..."></textarea>
                    <p class="form-hint">If left empty, it will be auto-generated from the content.</p>
                </div>
                
                <!-- ==================== IMAGE UPLOAD SECTION ==================== -->
                <div class="form-group">
                    <label><i class="fas fa-image"></i> Featured Image</label>
                    
                    <!-- Upload Area -->
                    <div class="image-upload-area" id="imageUploadArea" onclick="document.getElementById('blogImageInput').click();">
                        <i class="fas fa-cloud-upload-alt"></i>
                        <p><strong>Click to upload</strong> or drag and drop</p>
                        <p style="font-size:0.8rem;">JPG, PNG, or WebP • Max 5MB • Recommended: 1200×630px</p>
                        <img id="imagePreview" class="image-preview" src="#" alt="Preview">
                        <p class="file-name" id="uploadedFileName" style="display:none;"></p>
                    </div>
                    
                    <!-- Hidden file input -->
                    <input type="file" name="blog_image" id="blogImageInput" 
                           accept="image/jpeg,image/jpg,image/png,image/webp"
                           style="display: none;"
                           onchange="handleImageSelect(this);">
                    
                    <!-- Or enter filename manually -->
                    <div style="margin-top:12px;">
                        <label style="font-size:0.85rem;color:var(--medium);">
                            <i class="fas fa-edit"></i> Or enter existing filename:
                        </label>
                        <input type="text" name="featured_image" id="postFeaturedImage" 
                               placeholder="e.g., kra-returns-guide.jpg" 
                               style="margin-top:4px;">
                        <p class="form-hint">
                            <i class="fas fa-info-circle"></i> 
                            Upload a new image above, or type the filename of an image already in <code>/static/img/blog/</code>
                        </p>
                    </div>
                    
                    <!-- Existing image preview (shown when editing) -->
                    <div id="existingImageContainer" style="display:none; margin-top:12px;">
                        <p style="font-size:0.85rem;color:var(--medium);">
                            <i class="fas fa-image"></i> Current image:
                        </p>
                        <img id="existingImagePreview" class="existing-image-preview" src="#" alt="Current image">
                    </div>
                </div>
                
                <!-- Content -->
                <div class="form-group">
                    <label><i class="fas fa-file-alt"></i> Content *</label>
                    <textarea name="content" id="postContent" rows="12" required 
                              placeholder="Write your blog post content here...&#10;&#10;Tip: Use [link:URL] anywhere to add more external links within the content."></textarea>
                </div>
                
                <!-- Meta Description -->
                <div class="form-group">
                    <label><i class="fas fa-search"></i> Meta Description (SEO)</label>
                    <input type="text" name="meta_description" id="postMeta" placeholder="Brief description for search engines (max 160 chars)">
                </div>
                
                <!-- Status + Buttons -->
                <div style="display:flex;gap:16px;align-items:center;flex-wrap:wrap;">
                    <div class="form-group" style="margin:0;">
                        <label>Status</label>
                        <select name="status" id="postStatus">
                            <option value="draft">📝 Draft</option>
                            <option value="published">✅ Published</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Save Post
                    </button>
                    <button type="button" class="btn btn-outline" onclick="document.getElementById('postForm').style.display='none';">
                        <i class="fas fa-times"></i> Cancel
                    </button>
                </div>
            </form>
        </div>
        
        <!-- Blog Posts Table -->
        <div class="admin-card">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;flex-wrap:wrap;gap:12px;">
                <h4 style="margin:0;"><i class="fas fa-list"></i> All Posts (<?php echo count($posts); ?>)</h4>
                <span style="font-size:0.85rem;color:var(--medium);">
                    Published: <?php echo count(array_filter($posts, function($p) { return $p['status'] === 'published'; })); ?> | 
                    Drafts: <?php echo count(array_filter($posts, function($p) { return $p['status'] === 'draft'; })); ?>
                </span>
            </div>
            
            <?php if (empty($posts)): ?>
                <div style="text-align:center;padding:40px;">
                    <i class="fas fa-pen-fancy" style="font-size:3rem;color:var(--light);display:block;margin-bottom:15px;"></i>
                    <p>No blog posts yet. Click "New Post" to create your first article.</p>
                </div>
            <?php else: ?>
                <div style="overflow-x:auto;">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Title</th>
                                <th>Category</th>
                                <th>External Link</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($posts as $post): 
                                $hasExternal = false;
                                $extractedLink = '';
                                if (preg_match('/\[link:(.*?)\]/', $post['content'] ?? '', $matches)) {
                                    $hasExternal = true;
                                    $extractedLink = trim($matches[1]);
                                }
                            ?>
                            <tr>
                                <td>
                                    <img src="/static/img/blog/<?php echo h($post['featured_image'] ?: 'default.jpg'); ?>" 
                                         alt="" 
                                         style="width:60px;height:40px;object-fit:cover;border-radius:4px;"
                                         onerror="this.style.display='none'">
                                </td>
                                <td>
                                    <strong><?php echo h($post['title']); ?></strong>
                                </td>
                                <td><?php echo h($post['category'] ?: '—'); ?></td>
                                <td>
                                    <?php if ($hasExternal): ?>
                                        <a href="<?php echo h($extractedLink); ?>" target="_blank" style="color:var(--primary);font-size:0.85rem;">
                                            <i class="fas fa-external-link-alt"></i> <?php echo h(substr($extractedLink, 0, 30)); ?>...
                                        </a>
                                    <?php else: ?>
                                        <span style="color:var(--medium);font-size:0.85rem;">Internal Post</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span style="color:<?php echo $post['status']==='published'?'var(--success)':'var(--medium)'; ?>;font-weight:600;">
                                        ● <?php echo ucfirst($post['status']); ?>
                                    </span>
                                </td>
                                <td style="font-size:0.85rem;"><?php echo date('M j, Y', strtotime($post['created_at'])); ?></td>
                                <td>
                                    <div style="display:flex;gap:6px;">
                                        <?php if ($post['status'] === 'published'): ?>
                                            <a href="/blog.php?post=<?php echo h($post['slug']); ?>" class="btn btn-sm btn-outline" target="_blank" title="View Post">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        <?php endif; ?>
                                        <button class="btn btn-sm btn-outline" onclick="editPost(<?php echo htmlspecialchars(json_encode($post)); ?>)" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this post permanently?')">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?php echo $post['id']; ?>">
                                            <button type="submit" class="btn btn-sm btn-outline" style="color:var(--error);border-color:var(--error);" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </main>
</div>

<script>
// External link preview
document.getElementById('postExternalLink')?.addEventListener('input', function() {
    var preview = document.getElementById('linkPreview');
    var previewUrl = document.getElementById('linkPreviewUrl');
    var url = this.value.trim();
    
    if (url) {
        preview.classList.add('show');
        previewUrl.href = url;
        previewUrl.textContent = url;
    } else {
        preview.classList.remove('show');
    }
});

// Image upload handling
function handleImageSelect(input) {
    var file = input.files[0];
    if (!file) return;
    
    var uploadArea = document.getElementById('imageUploadArea');
    var preview = document.getElementById('imagePreview');
    var fileNameDisplay = document.getElementById('uploadedFileName');
    var featuredImageInput = document.getElementById('postFeaturedImage');
    
    // Show file name
    fileNameDisplay.textContent = '📎 ' + file.name;
    fileNameDisplay.style.display = 'block';
    
    // Show image preview
    var reader = new FileReader();
    reader.onload = function(e) {
        preview.src = e.target.result;
        preview.classList.add('show');
        uploadArea.classList.add('has-image');
    };
    reader.readAsDataURL(file);
    
    // Auto-fill filename field
    featuredImageInput.value = '';
    featuredImageInput.placeholder = 'Will be uploaded as: blog-' + Date.now() + '-' + file.name.replace(/[^a-zA-Z0-9.]/g, '-').toLowerCase();
}

// Drag and drop support
var uploadArea = document.getElementById('imageUploadArea');
if (uploadArea) {
    uploadArea.addEventListener('dragover', function(e) {
        e.preventDefault();
        this.style.borderColor = 'var(--primary)';
        this.style.background = 'var(--primary-light)';
    });
    
    uploadArea.addEventListener('dragleave', function(e) {
        e.preventDefault();
        this.style.borderColor = 'var(--light)';
        this.style.background = 'var(--off-white)';
    });
    
    uploadArea.addEventListener('drop', function(e) {
        e.preventDefault();
        this.style.borderColor = 'var(--light)';
        this.style.background = 'var(--off-white)';
        
        var files = e.dataTransfer.files;
        if (files.length > 0) {
            document.getElementById('blogImageInput').files = files;
            handleImageSelect(document.getElementById('blogImageInput'));
        }
    });
}

// Show form
function showForm(action) {
    document.getElementById('postForm').style.display = 'block';
    if (action === 'add') {
        document.getElementById('formTitle').innerHTML = '<i class="fas fa-plus-circle"></i> New Blog Post';
        document.getElementById('postAction').value = 'add';
        document.getElementById('postId').value = '';
        document.getElementById('postForm').querySelector('form').reset();
        document.getElementById('postAuthor').value = 'Moritech Team';
        document.getElementById('postFeaturedImage').value = 'default.jpg';
        document.getElementById('linkPreview').classList.remove('show');
        
        // Reset image upload area
        document.getElementById('imagePreview').classList.remove('show');
        document.getElementById('uploadedFileName').style.display = 'none';
        document.getElementById('imageUploadArea').classList.remove('has-image');
        document.getElementById('existingImageContainer').style.display = 'none';
        document.getElementById('blogImageInput').value = '';
    }
    window.scrollTo({top: 0, behavior: 'smooth'});
}

// Edit post
function editPost(post) {
    showForm('edit');
    document.getElementById('formTitle').innerHTML = '<i class="fas fa-edit"></i> Edit: ' + post.title;
    document.getElementById('postAction').value = 'edit';
    document.getElementById('postId').value = post.id;
    document.getElementById('postTitle').value = post.title;
    document.getElementById('postCategory').value = post.category || '';
    document.getElementById('postAuthor').value = post.author || 'Moritech Team';
    document.getElementById('postExcerpt').value = post.excerpt || '';
    document.getElementById('postFeaturedImage').value = post.featured_image || 'default.jpg';
    document.getElementById('postMeta').value = post.meta_description || '';
    document.getElementById('postStatus').value = post.status;
    
    // Show existing image
    if (post.featured_image && post.featured_image !== 'default.jpg') {
        var existingContainer = document.getElementById('existingImageContainer');
        var existingPreview = document.getElementById('existingImagePreview');
        existingContainer.style.display = 'block';
        existingPreview.src = '/static/img/blog/' + post.featured_image;
        existingPreview.onerror = function() { existingContainer.style.display = 'none'; };
    } else {
        document.getElementById('existingImageContainer').style.display = 'none';
    }
    
    // Reset upload area
    document.getElementById('imagePreview').classList.remove('show');
    document.getElementById('uploadedFileName').style.display = 'none';
    document.getElementById('imageUploadArea').classList.remove('has-image');
    document.getElementById('blogImageInput').value = '';
    
    // Extract external link from content
    var content = post.content || '';
    var linkMatch = content.match(/\[link:(.*?)\]/);
    if (linkMatch) {
        document.getElementById('postExternalLink').value = linkMatch[1];
        content = content.replace(/\[link:.*?\]\s*\n*/, '');
    } else {
        document.getElementById('postExternalLink').value = '';
    }
    document.getElementById('postContent').value = content.trim();
    
    // Show link preview if external link exists
    var externalLink = document.getElementById('postExternalLink').value;
    if (externalLink) {
        document.getElementById('linkPreview').classList.add('show');
        document.getElementById('linkPreviewUrl').href = externalLink;
        document.getElementById('linkPreviewUrl').textContent = externalLink;
    }
}
</script>

</body>
</html>