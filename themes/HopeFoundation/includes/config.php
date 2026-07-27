<?php
/**
 * config.php
 * ------------------------------------------------------------
 * Global site configuration for Hope Foundation NGO website.
 * Edit the values below to re-brand the site quickly.
 * ------------------------------------------------------------
 */

// Prevent direct access issues with sessions if needed later
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ---------- SITE INFO ----------
define('SITE_NAME', 'Hope Foundation');
define('SITE_TAGLINE', 'Together We Can Change Lives');
define('SITE_AUTHOR', 'Bharat Naik');
define('SITE_URL', 'http://localhost/HopeFoundation');

// ---------- CONTACT INFO ----------
define('SITE_ADDRESS', '221 Hope Street, Sunshine District, Nipani, India 123456');
define('SITE_PHONE', '+91 98765 43210');
define('SITE_PHONE_2', '+91 91234 56789');
define('SITE_EMAIL', 'info@hopefoundation.org');
define('SITE_EMAIL_SUPPORT', 'support@hopefoundation.org');
define('SITE_HOURS', 'Mon - Sat: 9:00 AM - 6:00 PM');

// ---------- SOCIAL LINKS ----------
define('SOCIAL_FACEBOOK', '#');
define('SOCIAL_TWITTER', '#');
define('SOCIAL_INSTAGRAM', '#');
define('SOCIAL_LINKEDIN', '#');
define('SOCIAL_YOUTUBE', '#');

// ---------- HELPER ----------
// Returns "active" class for nav links based on current file name
function nav_active($page) {
    $current = basename($_SERVER['PHP_SELF']);
    return ($current === $page) ? 'active' : '';
}

// Current page name (used for <title> building in header.php)
$current_page = basename($_SERVER['PHP_SELF'], '.php');
