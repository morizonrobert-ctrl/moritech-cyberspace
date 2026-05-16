<?php
// Moritech Cyberspace - My Service Requests
require_once __DIR__ . '/core/config.php';
$page_title = 'My Requests - ' . SITE_NAME;
$meta_description = 'View your service request history at Moritech Cyberspace.';

require_once __DIR__ . '/templates/header.php';
?>

<section class="category-banner">
    <div class="container">
        <h1><i class="fas fa-clipboard-list"></i> My Service Requests</h1>
        <p>Track your WhatsApp service inquiries</p>
    </div>
</section>

<section style="padding: 40px 0;">
    <div class="container" style="max-width: 900px;">
        
        <div id="requestsContent" style="display: none;">
            <div class="admin-card">
                <div class="admin-table-wrapper">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Service</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="requestsTableBody">
                            <tr>
                                <td colspan="4" style="text-align: center; padding: 40px;">
                                    <i class="fas fa-spinner fa-spin"></i> Loading your requests...
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <div id="guestRequestsMessage" style="text-align: center; padding: 60px;">
            <div style="font-size: 4rem; color: var(--light); margin-bottom: 20px;">
                <i class="fas fa-clipboard-list"></i>
            </div>
            <h2>Sign In to View Requests</h2>
            <p>Your WhatsApp request history will appear here when you're signed in.</p>
            <button class="btn btn-primary btn-lg" onclick="document.getElementById('authModal').classList.add('show'); document.body.style.overflow='hidden';">
                <i class="fas fa-sign-in-alt"></i> Sign In
            </button>
        </div>
        
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const requestsContent = document.getElementById('requestsContent');
    const guestMessage = document.getElementById('guestRequestsMessage');
    const tableBody = document.getElementById('requestsTableBody');
    
    auth.onAuthStateChanged(async (user) => {
        if (user) {
            requestsContent.style.display = 'block';
            guestMessage.style.display = 'none';
            
            try {
                const snapshot = await db.collection('whatsapp_clicks')
                    .where('firebase_uid', '==', user.uid)
                    .orderBy('timestamp', 'desc')
                    .limit(50)
                    .get();
                
                if (snapshot.empty) {
                    tableBody.innerHTML = `
                        <tr>
                            <td colspan="4" style="text-align: center; padding: 40px;">
                                <i class="fas fa-inbox" style="font-size: 3rem; color: var(--light); display: block; margin-bottom: 15px;"></i>
                                <p>No service requests yet.</p>
                                <a href="/services.php" class="btn btn-primary btn-sm">Browse Services</a>
                            </td>
                        </tr>`;
                } else {
                    tableBody.innerHTML = '';
                    snapshot.forEach(doc => {
                        const data = doc.data();
                        const date = data.timestamp ? data.timestamp.toDate().toLocaleDateString('en-KE', { year: 'numeric', month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' }) : 'N/A';
                        tableBody.innerHTML += `
                            <tr>
                                <td>${date}</td>
                                <td><strong>${data.service_name || 'Unknown'}</strong></td>
                                <td><span class="badge badge-success">Sent to WhatsApp</span></td>
                                <td>
                                    <a href="https://wa.me/${data.user_message ? '<?php echo WHATSAPP_NUMBER; ?>?text=' + encodeURIComponent(data.user_message) : '<?php echo WHATSAPP_NUMBER; ?>'}" 
                                       class="btn btn-whatsapp btn-sm" target="_blank">
                                        <i class="fab fa-whatsapp"></i> Chat Again
                                    </a>
                                </td>
                            </tr>`;
                    });
                }
            } catch (e) {
                tableBody.innerHTML = `
                    <tr>
                        <td colspan="4" style="text-align: center; padding: 40px;">
                            <p>Could not load requests. Please try again.</p>
                        </td>
                    </tr>`;
            }
        } else {
            requestsContent.style.display = 'none';
            guestMessage.style.display = 'block';
        }
    });
});
</script>

<style>
.badge-success {
    background: var(--success-light);
    color: #065F46;
    padding: 4px 12px;
    border-radius: var(--radius-full);
    font-size: 0.8rem;
    font-weight: 600;
}
.admin-table-wrapper {
    overflow-x: auto;
}
</style>

<?php require_once __DIR__ . '/templates/footer.php'; ?>