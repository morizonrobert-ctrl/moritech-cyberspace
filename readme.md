# Moritech Cyberspace

Professional online cyber services platform for Kenya.

## Tech Stack
- **Frontend:** HTML, CSS, JavaScript (Vanilla)
- **Backend:** PHP 8+ with MySQL
- **Auth:** Firebase Authentication
- **Messaging:** WhatsApp Business API (Click-to-Chat)

## Folder Structure
- `core/` - Configuration and helper functions
- `templates/` - Reusable PHP components
- `static/` - CSS, JS, and images
- `public/` - Public-facing pages (services, blog)
- `admin/` - Admin dashboard
- `api/` - Backend endpoints

## Setup
1. Import `database.sql` to MySQL
2. Update `core/config.php` with your database credentials
3. Update `static/js/firebase-config.js` with your Firebase project details
4. Add your Firebase UID to `ADMIN_UIDS` in `core/config.php`
5. Replace WhatsApp number in `core/config.php`

## Default Admin
Login via Firebase, then access `/admin/dashboard.php`