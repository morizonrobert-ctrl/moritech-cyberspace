// Moritech Cyberspace - Authentication Logic
// Handles Login, Register, Forgot Password, Guest Mode, Profile

document.addEventListener('DOMContentLoaded', function() {

    // ==================== DOM ELEMENTS ====================
    const authModal = document.getElementById('authModal');
    const modalClose = document.getElementById('modalClose');
    const modalCancel = document.getElementById('modalCancel');
    const loginBtn = document.getElementById('loginBtn');
    const userMenuBtn = document.getElementById('userMenuBtn');
    const userDropdown = document.getElementById('userDropdown');
    const logoutBtn = document.getElementById('logoutBtn');
    const mobileMenuToggle = document.getElementById('mobileMenuToggle');
    const mainNav = document.getElementById('mainNav');
    
    // Mode divs
    const loginMode = document.getElementById('loginMode');
    const registerMode = document.getElementById('registerMode');
    const forgotMode = document.getElementById('forgotMode');
    
    // Toggle links
    const showRegister = document.getElementById('showRegister');
    const showLogin = document.getElementById('showLogin');
    const forgotPasswordLink = document.getElementById('forgotPasswordLink');
    const showLoginFromForgot = document.getElementById('showLoginFromForgot');
    
    // Current modal state
    let currentMode = 'login';

    // ==================== MODE SWITCHING ====================
    function switchMode(mode) {
        loginMode.style.display = 'none';
        registerMode.style.display = 'none';
        forgotMode.style.display = 'none';
        
        if (mode === 'login') {
            loginMode.style.display = 'block';
            currentMode = 'login';
        } else if (mode === 'register') {
            registerMode.style.display = 'block';
            currentMode = 'register';
        } else if (mode === 'forgot') {
            forgotMode.style.display = 'block';
            currentMode = 'forgot';
        }
        
        hideAllAlerts();
    }

    function hideAllAlerts() {
        document.querySelectorAll('.alert').forEach(a => a.classList.remove('show'));
    }

    function showAlert(type, message, mode) {
        hideAllAlerts();
        let alertEl;
        if (mode === 'register') alertEl = document.getElementById('regAlertError');
        else if (mode === 'forgot') alertEl = document.getElementById('forgotAlertError');
        else alertEl = document.getElementById('alertError');
        
        if (type === 'success') {
            if (mode === 'register') alertEl = document.getElementById('regAlertSuccess');
            else if (mode === 'forgot') alertEl = document.getElementById('forgotAlertSuccess');
            else alertEl = document.getElementById('alertSuccess');
        }
        
        if (alertEl) {
            alertEl.textContent = message;
            alertEl.classList.add('show');
        }
    }

    // Mode switch events
    if (showRegister) showRegister.addEventListener('click', (e) => { e.preventDefault(); switchMode('register'); });
    if (showLogin) showLogin.addEventListener('click', (e) => { e.preventDefault(); switchMode('login'); });
    if (forgotPasswordLink) forgotPasswordLink.addEventListener('click', (e) => { e.preventDefault(); switchMode('forgot'); });
    if (showLoginFromForgot) showLoginFromForgot.addEventListener('click', (e) => { e.preventDefault(); switchMode('login'); });

    // ==================== MODAL OPEN/CLOSE ====================
    function openAuthModal() {
        if (authModal) {
            authModal.classList.add('show');
            document.body.style.overflow = 'hidden';
            switchMode('login');
            document.getElementById('loginForm')?.reset();
            document.getElementById('registerForm')?.reset();
            document.getElementById('forgotForm')?.reset();
        }
    }

    function closeAuthModal() {
        if (authModal) {
            authModal.classList.remove('show');
            document.body.style.overflow = '';
            hideAllAlerts();
        }
    }

    if (loginBtn) loginBtn.addEventListener('click', openAuthModal);
    if (modalClose) modalClose.addEventListener('click', closeAuthModal);
    if (modalCancel) modalCancel.addEventListener('click', closeAuthModal);
    if (authModal) {
        authModal.addEventListener('click', (e) => {
            if (e.target === authModal) closeAuthModal();
        });
    }
    
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && authModal && authModal.classList.contains('show')) {
            closeAuthModal();
        }
    });

    // ==================== SHOW MODAL ON FIRST VISIT ====================
    if (!sessionStorage.getItem('modalShown') && !auth.currentUser) {
        setTimeout(() => {
            openAuthModal();
            sessionStorage.setItem('modalShown', 'true');
        }, 2000);
    }

    // ==================== FIREBASE AUTH STATE ====================
    auth.onAuthStateChanged((user) => {
        if (user) {
            updateUIForUser(user);
            saveUserToFirestore(user);
        } else {
            updateUIForGuest();
        }
    });

    function updateUIForUser(user) {
        if (loginBtn) loginBtn.style.display = 'none';
        if (userMenuBtn) {
            userMenuBtn.style.display = 'block';
            const avatar = document.getElementById('userAvatar');
            const displayName = document.getElementById('userDisplayName');
            if (avatar) avatar.innerHTML = (user.displayName || user.email || 'U').charAt(0).toUpperCase();
            if (displayName) displayName.textContent = user.displayName || user.email.split('@')[0];
        }
        closeAuthModal();
    }

    function updateUIForGuest() {
        if (loginBtn) loginBtn.style.display = 'flex';
        if (userMenuBtn) userMenuBtn.style.display = 'none';
    }

    async function saveUserToFirestore(user) {
        try {
            await db.collection('users').doc(user.uid).set({
                fullName: user.displayName || '',
                email: user.email,
                phone: user.phoneNumber || '',
                lastLogin: firebase.firestore.FieldValue.serverTimestamp(),
                updatedAt: firebase.firestore.FieldValue.serverTimestamp()
            }, { merge: true });
        } catch (e) {
            console.log('Firestore save skipped:', e.message);
        }
    }

    // ==================== LOGIN ====================
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            hideAllAlerts();
            
            const email = document.getElementById('loginEmail').value.trim();
            const password = document.getElementById('loginPassword').value;
            const remember = document.getElementById('rememberMe')?.checked;
            
            if (!email || !password) {
                showAlert('error', 'Please fill in all fields.', 'login');
                return;
            }
            
            const submitBtn = document.getElementById('loginSubmitBtn');
            submitBtn.classList.add('btn-loading');
            submitBtn.disabled = true;
            
            try {
                if (remember) {
                    await auth.setPersistence(firebase.auth.Auth.Persistence.LOCAL);
                } else {
                    await auth.setPersistence(firebase.auth.Auth.Persistence.SESSION);
                }
                await auth.signInWithEmailAndPassword(email, password);
                showAlert('success', 'Welcome back! Redirecting...', 'login');
                setTimeout(closeAuthModal, 1200);
            } catch (error) {
                let msg = 'Login failed. Please try again.';
                switch (error.code) {
                    case 'auth/user-not-found': msg = 'No account found with this email.'; break;
                    case 'auth/wrong-password': msg = 'Incorrect password.'; break;
                    case 'auth/invalid-email': msg = 'Please enter a valid email.'; break;
                    case 'auth/too-many-requests': msg = 'Too many attempts. Try again later.'; break;
                    default: msg = error.message;
                }
                showAlert('error', msg, 'login');
            } finally {
                submitBtn.classList.remove('btn-loading');
                submitBtn.disabled = false;
            }
        });
    }

    // ==================== REGISTER ====================
    const registerForm = document.getElementById('registerForm');
    if (registerForm) {
        registerForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            hideAllAlerts();
            
            const name = document.getElementById('regName').value.trim();
            const email = document.getElementById('regEmail').value.trim();
            const phone = document.getElementById('regPhone').value.trim();
            const password = document.getElementById('regPassword').value;
            const confirm = document.getElementById('regConfirmPassword').value;
            
            if (!name || !email || !password || !confirm) {
                showAlert('error', 'Please fill in all required fields.', 'register');
                return;
            }
            
            if (password !== confirm) {
                showAlert('error', 'Passwords do not match.', 'register');
                return;
            }
            
            if (password.length < 6) {
                showAlert('error', 'Password must be at least 6 characters.', 'register');
                return;
            }
            
            const submitBtn = document.getElementById('registerSubmitBtn');
            submitBtn.classList.add('btn-loading');
            submitBtn.disabled = true;
            
            try {
                const userCredential = await auth.createUserWithEmailAndPassword(email, password);
                await userCredential.user.updateProfile({ displayName: name });
                
                // Save user data to Firestore
                await db.collection('users').doc(userCredential.user.uid).set({
                    fullName: name,
                    email: email,
                    phone: phone,
                    createdAt: firebase.firestore.FieldValue.serverTimestamp(),
                    lastLogin: firebase.firestore.FieldValue.serverTimestamp()
                });
                
                // Save phone to localStorage for profile
                if (phone) localStorage.setItem('userPhone', phone);
                
                showAlert('success', 'Account created! Welcome to Moritech.', 'register');
                setTimeout(closeAuthModal, 1500);
            } catch (error) {
                let msg = 'Registration failed.';
                switch (error.code) {
                    case 'auth/email-already-in-use': msg = 'This email is already registered.'; break;
                    case 'auth/weak-password': msg = 'Password must be at least 6 characters.'; break;
                    case 'auth/invalid-email': msg = 'Please enter a valid email.'; break;
                    default: msg = error.message;
                }
                showAlert('error', msg, 'register');
            } finally {
                submitBtn.classList.remove('btn-loading');
                submitBtn.disabled = false;
            }
        });
    }

    // ==================== FORGOT PASSWORD ====================
    const forgotForm = document.getElementById('forgotForm');
    if (forgotForm) {
        forgotForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            hideAllAlerts();
            
            const email = document.getElementById('forgotEmail').value.trim();
            if (!email) {
                showAlert('error', 'Please enter your email.', 'forgot');
                return;
            }
            
            const submitBtn = document.getElementById('forgotSubmitBtn');
            submitBtn.classList.add('btn-loading');
            submitBtn.disabled = true;
            
            try {
                await auth.sendPasswordResetEmail(email);
                showAlert('success', 'Reset link sent! Check your email.', 'forgot');
                setTimeout(() => switchMode('login'), 2000);
            } catch (error) {
                let msg = 'Failed to send reset email.';
                if (error.code === 'auth/user-not-found') msg = 'No account found with this email.';
                showAlert('error', msg, 'forgot');
            } finally {
                submitBtn.classList.remove('btn-loading');
                submitBtn.disabled = false;
            }
        });
    }

    // ==================== GOOGLE SIGN-IN ====================
    const googleLoginBtn = document.getElementById('googleLoginBtn');
    const googleRegisterBtn = document.getElementById('googleRegisterBtn');
    
    async function googleSignIn() {
        hideAllAlerts();
        const provider = new firebase.auth.GoogleAuthProvider();
        try {
            const result = await auth.signInWithPopup(provider);
            await saveUserToFirestore(result.user);
            showAlert('success', 'Welcome! Redirecting...', 'login');
            setTimeout(closeAuthModal, 1000);
        } catch (error) {
            if (error.code !== 'auth/popup-closed-by-user') {
                showAlert('error', 'Google sign-in failed. Please try again.', 'login');
            }
        }
    }
    
    if (googleLoginBtn) googleLoginBtn.addEventListener('click', googleSignIn);
    if (googleRegisterBtn) googleRegisterBtn.addEventListener('click', googleSignIn);

    // ==================== LOGOUT ====================
    if (logoutBtn) {
        logoutBtn.addEventListener('click', async (e) => {
            e.preventDefault();
            try {
                await auth.signOut();
                if (userDropdown) userDropdown.classList.remove('show');
                window.location.reload();
            } catch (error) {
                console.error('Logout failed:', error);
            }
        });
    }

    // ==================== USER DROPDOWN ====================
    if (userMenuBtn) {
        userMenuBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            if (userDropdown) userDropdown.classList.toggle('show');
        });
    }
    
    document.addEventListener('click', (e) => {
        if (userDropdown && userMenuBtn && !userMenuBtn.contains(e.target) && !userDropdown.contains(e.target)) {
            userDropdown.classList.remove('show');
        }
    });

    // ==================== MOBILE MENU ====================
    if (mobileMenuToggle) {
        mobileMenuToggle.addEventListener('click', () => {
            if (mainNav) mainNav.classList.toggle('show');
        });
    }

});