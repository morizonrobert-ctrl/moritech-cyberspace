<?php
// Moritech Cyberspace - User Profile
require_once __DIR__ . '/core/config.php';
$page_title = 'My Profile - ' . SITE_NAME;
$meta_description = 'Manage your Moritech Cyberspace profile and saved preferences.';

require_once __DIR__ . '/templates/header.php';
?>

<section class="category-banner">
    <div class="container">
        <h1><i class="fas fa-user-circle"></i> My Profile</h1>
        <p>Manage your account and preferences</p>
    </div>
</section>

<section style="padding: 40px 0;">
    <div class="container" style="max-width: 800px;">
        
        <!-- Profile Card (shown when logged in) -->
        <div id="profileContent" style="display: none;">
            <div class="profile-card">
                <div class="profile-header">
                    <div class="profile-avatar" id="profileAvatar">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="profile-info">
                        <h2 id="profileName">Loading...</h2>
                        <p id="profileEmail"><i class="fas fa-envelope"></i> </p>
                        <p id="profilePhone"><i class="fas fa-phone"></i> </p>
                        <p id="profileJoined"><i class="fas fa-calendar"></i> </p>
                    </div>
                    <!-- Admin Dashboard Button (hidden by default, shown for admins) -->
                    <div id="adminDashboardBtn" style="display: none; margin-left: auto;">
                        <a href="/admin/dashboard.php" class="btn" style="background: var(--primary); color: white; border-color: var(--primary); white-space: nowrap;">
                            <i class="fas fa-shield-alt"></i> Admin Dashboard
                        </a>
                    </div>
                </div>
                
                <div class="profile-body">
                    <h3>Account Details</h3>
                    
                    <form id="profileForm">
                        <div class="form-group">
                            <label><i class="fas fa-user"></i> Full Name</label>
                            <input type="text" id="editName" placeholder="Your full name">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-phone"></i> Phone Number</label>
                            <input type="tel" id="editPhone" placeholder="07XX XXX XXX">
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update Profile
                        </button>
                    </form>
                    
                    <div class="alert alert-success" id="profileSuccess"></div>
                    <div class="alert alert-error" id="profileError"></div>
                </div>
                
                <div class="profile-actions">
                    <a href="/my-services.php" class="btn btn-outline">
                        <i class="fas fa-clipboard-list"></i> View My Requests
                    </a>
                    <button class="btn btn-outline" id="changePasswordBtn">
                        <i class="fas fa-key"></i> Change Password
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Guest Message (shown when not logged in) -->
        <div id="guestMessage" style="text-align: center; padding: 60px;">
            <div style="font-size: 4rem; color: var(--light); margin-bottom: 20px;">
                <i class="fas fa-user-lock"></i>
            </div>
            <h2>Please Sign In</h2>
            <p>You need to sign in to view your profile and manage your preferences.</p>
            <button class="btn btn-primary btn-lg" id="guestLoginBtn">
                <i class="fas fa-sign-in-alt"></i> Sign In / Register
            </button>
        </div>
        
    </div>
</section>

<script>
// Admin UIDs - must match config.php
var ADMIN_UIDS = <?php echo json_encode(ADMIN_UIDS); ?>;

// Profile page logic
document.addEventListener('DOMContentLoaded', function() {
    var profileContent = document.getElementById('profileContent');
    var guestMessage = document.getElementById('guestMessage');
    var guestLoginBtn = document.getElementById('guestLoginBtn');
    var adminDashboardBtn = document.getElementById('adminDashboardBtn');
    
    // Check auth state
    auth.onAuthStateChanged(async function(user) {
        if (user) {
            profileContent.style.display = 'block';
            guestMessage.style.display = 'none';
            loadProfile(user);
            
            // Show admin button if user is admin
            if (ADMIN_UIDS.includes(user.uid)) {
                adminDashboardBtn.style.display = 'block';
            }
        } else {
            profileContent.style.display = 'none';
            guestMessage.style.display = 'block';
        }
    });
    
    // Open auth modal from guest message
    if (guestLoginBtn) {
        guestLoginBtn.addEventListener('click', function() {
            var authModal = document.getElementById('authModal');
            if (authModal) {
                authModal.classList.add('show');
                document.body.style.overflow = 'hidden';
            }
        });
    }
    
    async function loadProfile(user) {
        // Set basic info
        document.getElementById('profileName').textContent = user.displayName || 'User';
        document.getElementById('profileEmail').innerHTML = '<i class="fas fa-envelope"></i> ' + user.email;
        document.getElementById('editName').value = user.displayName || '';
        
        // Avatar
        var avatar = document.getElementById('profileAvatar');
        avatar.innerHTML = (user.displayName || user.email).charAt(0).toUpperCase();
        
        // Try to get phone from localStorage
        var phone = localStorage.getItem('userPhone') || '';
        document.getElementById('profilePhone').innerHTML = '<i class="fas fa-phone"></i> ' + (phone || 'Not provided');
        document.getElementById('editPhone').value = phone;
        
        // Get creation date from Firestore
        try {
            var doc = await db.collection('users').doc(user.uid).get();
            if (doc.exists) {
                var data = doc.data();
                if (data.phone) {
                    document.getElementById('profilePhone').innerHTML = '<i class="fas fa-phone"></i> ' + data.phone;
                    document.getElementById('editPhone').value = data.phone;
                }
                if (data.createdAt) {
                    var date = data.createdAt.toDate();
                    document.getElementById('profileJoined').innerHTML = '<i class="fas fa-calendar"></i> Joined ' + date.toLocaleDateString('en-KE', { year: 'numeric', month: 'long', day: 'numeric' });
                }
            }
        } catch (e) {
            console.log('Firestore load skipped:', e.message);
        }
    }
    
    // Update profile form
    var profileForm = document.getElementById('profileForm');
    if (profileForm) {
        profileForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            var name = document.getElementById('editName').value.trim();
            var phone = document.getElementById('editPhone').value.trim();
            var user = auth.currentUser;
            
            if (!user) return;
            
            try {
                // Update Firebase Auth profile
                await user.updateProfile({ displayName: name });
                
                // Save to Firestore
                await db.collection('users').doc(user.uid).set({
                    fullName: name,
                    phone: phone,
                    updatedAt: firebase.firestore.FieldValue.serverTimestamp()
                }, { merge: true });
                
                // Save phone locally
                localStorage.setItem('userPhone', phone);
                
                // Update header
                var displayName = document.getElementById('userDisplayName');
                var headerAvatar = document.getElementById('userAvatar');
                if (displayName) displayName.textContent = name;
                if (headerAvatar) headerAvatar.innerHTML = name.charAt(0).toUpperCase();
                
                document.getElementById('profileName').textContent = name;
                document.getElementById('profilePhone').innerHTML = '<i class="fas fa-phone"></i> ' + (phone || 'Not provided');
                
                document.getElementById('profileSuccess').textContent = 'Profile updated successfully!';
                document.getElementById('profileSuccess').classList.add('show');
                setTimeout(function() {
                    document.getElementById('profileSuccess').classList.remove('show');
                }, 3000);
            } catch (error) {
                document.getElementById('profileError').textContent = 'Update failed: ' + error.message;
                document.getElementById('profileError').classList.add('show');
            }
        });
    }
    
    // Change password
    var changePasswordBtn = document.getElementById('changePasswordBtn');
    if (changePasswordBtn) {
        changePasswordBtn.addEventListener('click', async function() {
            var user = auth.currentUser;
            if (!user) return;
            
            try {
                await auth.sendPasswordResetEmail(user.email);
                alert('Password reset link sent to ' + user.email);
            } catch (error) {
                alert('Failed: ' + error.message);
            }
        });
    }
});
</script>

<style>
.profile-card {
    background: var(--white);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-sm);
    border: 1px solid var(--light);
    overflow: hidden;
}
.profile-header {
    display: flex;
    align-items: center;
    gap: 24px;
    padding: 32px;
    background: linear-gradient(160deg, var(--secondary), var(--secondary-light));
    color: var(--white);
    flex-wrap: wrap;
}
.profile-avatar {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    background: var(--primary);
    color: var(--white);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    font-weight: 700;
    flex-shrink: 0;
}
.profile-info h2 { color: var(--white); margin-bottom: 8px; }
.profile-info p { color: rgba(255,255,255,0.8); margin-bottom: 4px; font-size: 0.9rem; }
.profile-body { padding: 32px; }
.profile-body h3 { margin-bottom: 20px; }
.profile-actions { padding: 0 32px 32px; display: flex; gap: 12px; flex-wrap: wrap; }
</style>

<?php require_once __DIR__ . '/templates/footer.php'; ?>