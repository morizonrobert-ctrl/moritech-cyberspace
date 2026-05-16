<?php // Moritech Cyberspace - Global Footer ?>
</main>

<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-col">
                <h4>Moritech Cyberspace</h4>
                <p style="color: rgba(255,255,255,0.7); font-size: 0.9rem;">Your trusted digital cyber hub in Kenya. Professional online services through seamless WhatsApp-assisted experience.</p>
            </div>
            <div class="footer-col">
                <h4>Quick Links</h4>
                <a href="/">Home</a>
                <a href="/services.php">All Services</a>
                <a href="/blog.php">Blog</a>
                <a href="/about.php">About Us</a>
                <a href="/contacts.php">Contact</a>
            </div>
            <div class="footer-col">
                <h4>Popular Services</h4>
                <a href="/public/services/kra-services.php">KRA Services</a>
                <a href="/public/services/sha-services.php">SHA Registration</a>
                <a href="/public/services/ecitizen-services.php">eCitizen Services</a>
                <a href="/public/services/ntsa-services.php">NTSA Services</a>
                <a href="/public/services/cv-writing.php">CV Writing</a>
                <a href="/public/services/web-design.php">Web Design</a>
            </div>
            <div class="footer-col">
                <h4>Get In Touch</h4>
                <p style="color: rgba(255,255,255,0.7); font-size: 0.9rem;">📞 <?php echo BUSINESS_PHONE; ?></p>
                <p style="color: rgba(255,255,255,0.7); font-size: 0.9rem;">✉️ <?php echo ADMIN_EMAIL; ?></p>
                <p style="color: rgba(255,255,255,0.7); font-size: 0.9rem;">📍 <?php echo BUSINESS_LOCATION; ?></p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; <span id="currentYear">2024</span> Moritech Cyberspace. All rights reserved.</p>
            <p style="font-size: 0.8rem; color: rgba(255,255,255,0.5);">Built with  for Kenya</p>
        </div>
    </div>
</footer>

<a href="https://wa.me/<?php echo WHATSAPP_NUMBER; ?>?text=Hello%20Moritech%20Cyberspace" class="whatsapp-float" target="_blank" rel="noopener" aria-label="Chat on WhatsApp">
    <svg viewBox="0 0 32 32"><path fill="#FFFFFF" d="M16 2C8.28 2 2 8.28 2 16c0 2.57.7 5.08 2.03 7.27L2 30l6.97-1.84C11.05 29.41 13.5 30 16 30c7.72 0 14-6.28 14-14S23.72 2 16 2zm6.59 21.01c-.36.18-2.14 1.06-2.47 1.18-.33.12-.57.18-.81-.18-.24-.36-.93-1.18-1.14-1.42-.21-.24-.42-.27-.78-.09-.36-.18-1.52-.56-2.9-1.79-1.07-.95-1.79-2.13-2-2.49-.21-.36-.02-.56.16-.74.16-.16.36-.42.54-.63.18-.21.24-.36.36-.6.12-.24.06-.45-.03-.63-.09-.18-.81-1.95-1.11-2.67-.3-.72-.6-.6-.81-.6-.21 0-.45-.03-.69-.03-.24 0-.63.09-.96.45-.33.36-1.26 1.23-1.26 3s1.29 3.48 1.47 3.72c.18.24 2.53 3.87 6.14 5.42.86.37 1.53.59 2.05.76.86.27 1.64.23 2.26.14.69-.1 2.14-.87 2.44-1.72.3-.85.3-1.58.21-1.72-.09-.18-.33-.27-.69-.45z"/></svg>
</a>

<button id="backToTop" style="display:none;position:fixed;bottom:100px;right:24px;z-index:998;width:44px;height:44px;background:var(--primary-blue);color:white;border:none;border-radius:50%;cursor:pointer;box-shadow:var(--shadow-md);align-items:center;justify-content:center;font-size:1.2rem;" aria-label="Back to top">↑</button>

<script src="/static/js/firebase-config.js"></script>
<script src="/static/js/auth.js"></script>
<script src="/static/js/app.js"></script>
</body>
</html>