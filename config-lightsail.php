<?php
/**
 * Configuration file for AWS Lightsail deployment
 * 
 * Update the following settings with your actual Lightsail database credentials
 * and instance details before deploying to production.
 */

// Database Configuration for AWS Lightsail
define('DB_HOST', 'localhost'); // Usually 'localhost' for Lightsail LAMP stack
define('DB_NAME', 'budget_tracker'); // Your database name
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Base URL Configuration
define('BASE_URL', 'http://44.215.107.36/');

// Session Configuration
//ini_set('session.cookie_httponly', 1);
//ini_set('session.use_only_cookies', 1);
//ini_set('session.cookie_secure', 0); // Set to 1 if using HTTPS

// Error Reporting (set appropriately for production)
define('DEBUG_MODE', false); // Set to true for debugging, false for production

if (DEBUG_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
    ini_set('log_errors', 1);
    ini_set('error_log', __DIR__ . '/logs/php_errors.log');
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
    ini_set('log_errors', 1);
    ini_set('error_log', __DIR__ . '/logs/php_errors.log');
}

// Timezone configuration
date_default_timezone_set('America/New_York'); // Update to your timezone

// Security Headers (if supported by your server)
if (function_exists('header')) {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('X-XSS-Protection: 1; mode=block');
}

// Database connection function
function getDbConnection() {
    try {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];
        
        return new PDO($dsn, DB_USER, DB_PASS, $options);
    } catch (PDOException $e) {
        if (DEBUG_MODE) {
            die("Database connection failed: " . $e->getMessage());
        } else {
            die("Database connection failed. Please try again later.");
        }
    }
}

// Base URL helper function
function getBaseUrl() {
    return BASE_URL;
}

// Security function to sanitize input
function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// CSRF helpers are defined in the main config; avoid redeclaration here
if (!function_exists('getCsrfToken')) {
    function getCsrfToken() {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(16));
        }
        return $_SESSION['csrf_token'];
    }
}
if (!function_exists('validateCsrfToken')) {
    function validateCsrfToken($token) {
        return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], (string)$token);
    }
}

/**
 * Deployment Checklist:
 * 
 * [ ] Update DB_HOST with your Lightsail database host
 * [ ] Update DB_NAME with your database name
 * [ ] Update DB_USER with your database username
 * [ ] Update DB_PASS with your database password
 * [ ] Update BASE_URL with your Lightsail instance IP/domain
 * [ ] Set appropriate timezone
 * [ ] Set DEBUG_MODE to false for production
 * [ ] Test database connection
 * [ ] Verify all functionality works
 * [ ] Set up SSL/HTTPS (recommended)
 * [ ] Configure regular backups
 * [ ] Set up monitoring/alerts
 */

?>
