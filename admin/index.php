<?php
// Moritech Cyberspace - Admin Login
require_once __DIR__ . '/../core/config.php';
$page_title = 'Admin Login - ' . SITE_NAME;
$meta_description = 'Moritech Cyberspace admin panel login.';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - <?php echo SITE_NAME; ?></title>
    <link rel="icon" type="image/png" href="/static/img/favicon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="/static/css/main.css">
    
    <script src="https://www.gstatic.com/firebasejs/9.23.0/firebase-app-compat.js"></script>
    <script src="https://www.gstatic.com/firebasejs/9.23.0/firebase-auth-compat.js"></script>
    <script src="https://www.gstatic.com/firebasejs/9.23.0/firebase-firestore-compat.js"></script>
    <script src="/static/js/firebase-config.js"></script>
    <style>
        .admin-login-body { 
            background: linear-gradient(160deg, #0F172A 0%, #1E293B 60%, #115E59 100%); 
            min-height: 100vh; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
        }
        .admin-login-card {
            background: var(--white); 
            border-radius: var(--radius-xl); 
            padding: 48px 36px; 
            width: 100%; 
            max-width: 440px; 
            box-shadow: var(--shadow-xl);
        }
        .admin-login-card .logo { margin-bottom: 32px; text-align: center; font-size: 1.5rem; font-weight: 700; color: var(--secondary); }
        .admin-login-card .logo span { color: var(--primary); }
        .admin-login-card h2 { text-align: center; margin-bottom: 8px; }
        .admin-login-card .subtitle { text-align: center; color: var(--medium); margin-bottom: 28px; font-size: 0.9rem; }
    </style>
</head>
<body class="admin-login-body">

<div class="admin-login-card">
    <div class="logo">Moritech<span>Admin</span></div>
    <h2><i class="fas fa-lock"></i> Admin Access</h2>
    <p class="subtitle">Sign in with your admin account</p>
    
    <div class="alert alert-error" id="loginError"></div>
    
    <form id="adminLoginForm">
        <div class="form-group">
            <label><i class="fas fa-envelope"></i> Email</label>
            <input type="email" id="adminEmail" placeholder="admin@moritech.co.ke" required>
        </div>
        <div class="form-group">
            <label><i class="fas fa-lock"></i> Password</label>
            <input type="password" id="adminPassword" placeholder="Enter password" required>
        </div>
        <button type="submit" class="btn btn-primary btn-block" id="loginBtn">
            <span class="btn-text"><i class="fas fa-sign-in-alt"></i> Sign In</span>
            <span class="spinner" style="display: none;"></span>
        </button>
    </form>
    
    <p style="text-align: center; margin-top: 20px; font-size: 0.85rem;">
        <a href="/" style="color: var(--primary);"><i class="fas fa-arrow-left"></i> Back to Website</a>
    </p>
</div>

<script>
const ADMIN_UIDS = ['LdNaxiiHQ1hOtOSyTa1bC1Uq8Hp2']; // your Firebase UID

auth.onAuthStateChanged(async (user) => {
    if (user && ADMIN_UIDS.includes(user.uid)) {
        window.location.href = '/admin/dashboard.php';
    }
});

document.getElementById('adminLoginForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    
    const email = document.getElementById('adminEmail').value.trim();
    const password = document.getElementById('adminPassword').value;
    const errorEl = document.getElementById('loginError');
    const submitBtn = document.getElementById('loginBtn');
    
    errorEl.classList.remove('show');
    submitBtn.classList.add('btn-loading');
    submitBtn.disabled = true;
    
    try {
        const result = await auth.signInWithEmailAndPassword(email, password);
        
        if (!ADMIN_UIDS.includes(result.user.uid)) {
            await auth.signOut();
            errorEl.textContent = 'Access denied. Admin account required.';
            errorEl.classList.add('show');
        } else {
            window.location.href = '/admin/dashboard.php';
        }
    } catch (error) {
        let msg = 'Login failed.';
        if (error.code === 'auth/user-not-found') msg = 'No account found.';
        else if (error.code === 'auth/wrong-password') msg = 'Incorrect password.';
        errorEl.textContent = msg;
        errorEl.classList.add('show');
    } finally {
        submitBtn.classList.remove('btn-loading');
        submitBtn.disabled = false;
    }
});
</script>

</body>
</html>