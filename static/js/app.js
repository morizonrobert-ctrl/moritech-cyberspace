// Moritech Cyberspace - Application JavaScript
// Combined: WhatsApp redirect, service filter, FAQ, visitor logging, search, UI

document.addEventListener('DOMContentLoaded', function() {

    // ==================== FAQ TOGGLE ====================
    document.querySelectorAll('.faq-question').forEach(question => {
        question.addEventListener('click', function() {
            const faqItem = this.parentElement;
            const isOpen = faqItem.classList.contains('open');
            
            // Close all FAQs in the same group
            faqItem.parentElement.querySelectorAll('.faq-item').forEach(item => {
                item.classList.remove('open');
            });
            
            // Toggle current
            if (!isOpen) {
                faqItem.classList.add('open');
            }
        });
    });

    // ==================== WHATSAPP REDIRECT ====================
    document.querySelectorAll('.whatsapp-redirect').forEach(button => {
        button.addEventListener('click', function() {
            const serviceName = this.getAttribute('data-service-name');
            const serviceId = this.getAttribute('data-service-id');
            const message = this.getAttribute('data-message') || 
                           `Hello Moritech Cyberspace, I would like assistance with: *${serviceName}*.`;
            
            // Log the click to backend
            fetch('/api/log-whatsapp.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    service_id: serviceId || null,
                    service_name: serviceName || 'Unknown',
                    user_message: message,
                    firebase_uid: (typeof auth !== 'undefined' && auth.currentUser) ? auth.currentUser.uid : 'guest',
                    page: window.location.pathname
                })
            }).catch(() => {
                // Silent fail - logging is non-critical
            });
            
            // Also save to Firestore if user is logged in
            if (typeof db !== 'undefined' && typeof auth !== 'undefined' && auth.currentUser) {
                db.collection('whatsapp_clicks').add({
                    service_id: serviceId || null,
                    service_name: serviceName || 'Unknown',
                    user_message: message,
                    firebase_uid: auth.currentUser.uid,
                    page: window.location.pathname,
                    timestamp: firebase.firestore.FieldValue.serverTimestamp()
                }).catch(() => {});
            }
        });
    });

    // ==================== SERVICE SEARCH (Services Page) ====================
    const serviceSearch = document.getElementById('serviceSearch');
    if (serviceSearch) {
        serviceSearch.addEventListener('input', function() {
            const query = this.value.toLowerCase().trim();
            const cards = document.querySelectorAll('.service-card');
            let visibleCount = 0;
            
            cards.forEach(card => {
                const text = (card.textContent || '').toLowerCase();
                if (!query || text.includes(query)) {
                    card.style.display = '';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });
            
            // Show/hide no results message
            const noResults = document.getElementById('serviceNoResults');
            if (noResults) {
                noResults.style.display = visibleCount === 0 && query ? 'block' : 'none';
            }
        });
    }

    // ==================== CATEGORY FILTER (Services Page) ====================
    const categoryFilter = document.getElementById('categoryFilter');
    if (categoryFilter) {
        categoryFilter.addEventListener('change', function() {
            const category = this.value;
            const cards = document.querySelectorAll('.service-card');
            
            cards.forEach(card => {
                const cardCategory = card.getAttribute('data-category');
                if (!category || cardCategory === category) {
                    card.style.display = '';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    }

        // ==================== HERO SEARCH (LIVE FILTERING) ====================
    const heroSearch = document.getElementById('heroSearch');
    const heroSearchResults = document.getElementById('heroSearchResults');
    const searchResultsList = document.getElementById('searchResultsList');
    const heroSearchBtn = document.getElementById('heroSearchBtn');

    if (heroSearch && typeof allServicesData !== 'undefined' && allServicesData.length > 0) {
        
        // Live search as user types
        heroSearch.addEventListener('input', function() {
            const query = this.value.trim().toLowerCase();
            
            // Hide results if query is too short
            if (query.length < 2) {
                if (heroSearchResults) heroSearchResults.style.display = 'none';
                return;
            }
            
            // Filter services based on query
            const results = allServicesData.filter(service => {
                return service.service_name.toLowerCase().includes(query) ||
                       service.category.toLowerCase().includes(query) ||
                       (service.description && service.description.toLowerCase().includes(query));
            });
            
            // Build results HTML
            if (searchResultsList) {
                if (results.length > 0) {
                    let html = '';
                    const maxResults = Math.min(results.length, 8); // Show max 8 results
                    
                    for (let i = 0; i < maxResults; i++) {
                        const service = results[i];
                        const priceText = 'Ksh ' + Number(service.price).toLocaleString();
                        
                        html += `
                            <a href="https://wa.me/${getWhatsAppNumber()}?text=${encodeURIComponent('Hello Moritech Cyberspace, I would like assistance with: *' + service.service_name + '*.')}" 
                               class="search-result-item whatsapp-redirect"
                               target="_blank" 
                               rel="noopener noreferrer"
                               data-service-name="${service.service_name}"
                               data-service-id="${service.id}">
                                <div class="search-result-icon">
                                    <i class="fas fa-chevron-right"></i>
                                </div>
                                <div class="search-result-info">
                                    <h4>${highlightMatch(service.service_name, query)}</h4>
                                    <span>${service.category}</span>
                                </div>
                                <span class="search-result-price">${priceText}</span>
                            </a>`;
                    }
                    
                    if (results.length > 8) {
                        html += `
                            <a href="/services.php?search=${encodeURIComponent(query)}" class="search-result-item" style="justify-content:center;color:var(--primary);font-weight:600;">
                                <i class="fas fa-search"></i> View all ${results.length} results
                            </a>`;
                    }
                    
                    searchResultsList.innerHTML = html;
                } else {
                    searchResultsList.innerHTML = `
                        <div class="search-no-results">
                            <i class="fas fa-search"></i>
                            <p>No services found for "<strong>${escapeHTML(query)}</strong>"</p>
                            <p style="font-size:0.85rem;">Try a different search term or <a href="/services.php" style="color:var(--primary);">browse all services</a></p>
                        </div>`;
                }
            }
            
            // Show results dropdown
            if (heroSearchResults) heroSearchResults.style.display = 'block';
        });
        
        // Search button click
        if (heroSearchBtn) {
            heroSearchBtn.addEventListener('click', function() {
                const query = heroSearch.value.trim();
                if (query) {
                    // Check if there's an exact match
                    const exactMatch = allServicesData.find(s => 
                        s.service_name.toLowerCase() === query.toLowerCase()
                    );
                    
                    if (exactMatch) {
                        // Open WhatsApp directly for exact match
                        const waNumber = getWhatsAppNumber();
                        window.open(`https://wa.me/${waNumber}?text=${encodeURIComponent('Hello Moritech Cyberspace, I would like assistance with: *' + exactMatch.service_name + '*.')}`, '_blank');
                    } else {
                        // Go to services page with search query
                        window.location.href = '/services.php?search=' + encodeURIComponent(query);
                    }
                }
            });
        }
        
        // Enter key triggers search
        heroSearch.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                const query = this.value.trim();
                if (query) {
                    if (heroSearchBtn) heroSearchBtn.click();
                }
            }
        });
        
        // Close results when clicking outside
        document.addEventListener('click', function(e) {
            if (heroSearch && heroSearchResults && 
                !heroSearch.contains(e.target) && 
                !heroSearchResults.contains(e.target)) {
                heroSearchResults.style.display = 'none';
            }
        });
        
        // Show results again when focusing back on search
        heroSearch.addEventListener('focus', function() {
            if (this.value.trim().length >= 2 && heroSearchResults) {
                heroSearchResults.style.display = 'block';
            }
        });
    }
    
    // Helper: Get WhatsApp number from the page
    function getWhatsAppNumber() {
        // Try to get from a data attribute or use default
        const waLink = document.querySelector('.whatsapp-float');
        if (waLink) {
            const match = waLink.href.match(/wa\.me\/(\d+)/);
            if (match) return match[1];
        }
        return '254707363096'; // Fallback
    }
    
    // Helper: Highlight matching text
    function highlightMatch(text, query) {
        if (!query) return escapeHTML(text);
        const regex = new RegExp('(' + query.replace(/[.*+?^${}()|[\]\\]/g, '\\$&') + ')', 'gi');
        return escapeHTML(text).replace(regex, '<mark style="background:#FEF3C7;padding:0 2px;border-radius:2px;">$1</mark>');
    }
    
    // Helper: Escape HTML
    function escapeHTML(str) {
        const div = document.createElement('div');
        div.textContent = str;
        return div.innerHTML;
    }

    // ==================== BACK TO TOP BUTTON ====================
    const backToTop = document.getElementById('backToTop');
    if (backToTop) {
        window.addEventListener('scroll', function() {
            if (window.scrollY > 400) {
                backToTop.style.display = 'flex';
            } else {
                backToTop.style.display = 'none';
            }
        });
        
        backToTop.addEventListener('click', function() {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    // ==================== SMOOTH SCROLL FOR ANCHOR LINKS ====================
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const targetId = this.getAttribute('href');
            if (targetId === '#') return;
            
            const target = document.querySelector(targetId);
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                
                // Close mobile menu if open
                const mainNav = document.getElementById('mainNav');
                if (mainNav) mainNav.classList.remove('show');
            }
        });
    });

    // ==================== CURRENT YEAR IN FOOTER ====================
    const yearSpan = document.getElementById('currentYear');
    if (yearSpan) {
        yearSpan.textContent = new Date().getFullYear();
    }

    // ==================== MOBILE MENU CLOSE ON LINK CLICK ====================
    const mainNav = document.getElementById('mainNav');
    if (mainNav) {
        mainNav.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', function() {
                mainNav.classList.remove('show');
            });
        });
    }

    // ==================== VISITOR LOGGING ====================
    function logPageVisit() {
        const data = {
            page: window.location.pathname,
            firebase_uid: (typeof auth !== 'undefined' && auth.currentUser) ? auth.currentUser.uid : 'guest',
            referrer: document.referrer || 'direct'
        };

        // Log to MySQL backend
        fetch('/api/log-visitor.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
        }).catch(() => {});

        // Also log to Firestore
        if (typeof db !== 'undefined') {
            db.collection('visitor_logs').add({
                ...data,
                timestamp: firebase.firestore.FieldValue.serverTimestamp()
            }).catch(() => {});
        }
    }

    // Log visit after auth state is determined
    if (typeof auth !== 'undefined') {
        const unsubscribe = auth.onAuthStateChanged(function() {
            logPageVisit();
            unsubscribe();
        });
    } else {
        logPageVisit();
    }

    // ==================== SERVICE CARD IMAGE FALLBACK ====================
    document.querySelectorAll('.service-card-image img').forEach(img => {
        img.addEventListener('error', function() {
            this.style.display = 'none';
            const parent = this.parentElement;
            if (parent) {
                parent.style.background = 'linear-gradient(160deg, #0F172A, #0D9488)';
                parent.style.display = 'flex';
                parent.style.alignItems = 'center';
                parent.style.justifyContent = 'center';
                parent.style.color = 'white';
                parent.style.fontWeight = '600';
                parent.style.textAlign = 'center';
                parent.style.padding = '20px';
                parent.innerHTML = '<span>' + (this.getAttribute('alt') || 'Service') + '</span>';
            }
        });
    });

    // ==================== LAZY LOAD IMAGES ====================
    if ('loading' in HTMLImageElement.prototype) {
        // Browser supports lazy loading natively
        document.querySelectorAll('img[loading="lazy"]').forEach(img => {
            img.src = img.getAttribute('src') || img.dataset.src;
        });
    } else {
        // Fallback for older browsers - load all images immediately
        document.querySelectorAll('img[loading="lazy"]').forEach(img => {
            img.src = img.getAttribute('src') || img.dataset.src;
        });
    }

    // ==================== NOTIFICATION FOR WHATSAPP CLICKS ====================
    // Show a subtle confirmation when WhatsApp button is clicked
    document.querySelectorAll('.whatsapp-redirect').forEach(btn => {
        btn.addEventListener('click', function() {
            // Create a subtle toast notification
            const toast = document.createElement('div');
            toast.style.cssText = `
                position: fixed;
                bottom: 100px;
                left: 50%;
                transform: translateX(-50%);
                background: #25D366;
                color: white;
                padding: 12px 24px;
                border-radius: 50px;
                font-family: 'Poppins', sans-serif;
                font-weight: 600;
                font-size: 0.9rem;
                z-index: 9999;
                box-shadow: 0 8px 24px rgba(37,211,102,0.4);
                animation: slideUp 0.3s ease, fadeOut 0.3s ease 2s forwards;
            `;
            toast.innerHTML = '<i class="fab fa-whatsapp"></i> Opening WhatsApp...';
            document.body.appendChild(toast);
            
            setTimeout(() => {
                if (toast.parentNode) toast.parentNode.removeChild(toast);
            }, 2500);
        });
    });

    // Add toast animations
    const toastStyle = document.createElement('style');
    toastStyle.textContent = `
        @keyframes slideUp {
            from { opacity: 0; transform: translateX(-50%) translateY(20px); }
            to { opacity: 1; transform: translateX(-50%) translateY(0); }
        }
        @keyframes fadeOut {
            from { opacity: 1; }
            to { opacity: 0; }
        }
    `;
    document.head.appendChild(toastStyle);

    console.log('Moritech Cyberspace - App JS Loaded Successfully');
});