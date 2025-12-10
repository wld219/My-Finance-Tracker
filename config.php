<?php
/**
 * Local Development Configuration
 */

// REMOVE session_start() — DO NOT start sessions here!

// Only PREPARE session settings (safe BEFORE session_start)
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => false,
    'httponly' => true,
    'samesite' => 'Lax'
]);

// DO NOT call session_start() yet.


function getCsrfToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf_token'];
}

function validateCsrfToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], (string)$token);
}

// Prefer constants from config-lightsail.php if defined; otherwise use environment or sensible defaults
if (file_exists(__DIR__ . '/config-lightsail.php')) {
    require_once __DIR__ . '/config-lightsail.php';
}

$db_host = defined('DB_HOST') ? DB_HOST : (getenv('DB_HOST') ?: '127.0.0.1');
$db_name = defined('DB_NAME') ? DB_NAME : (getenv('DB_NAME') ?: 'budget_tracker');
$db_user = defined('DB_USER') ? DB_USER : (getenv('DB_USER') ?: 'root');
$db_pass = defined('DB_PASS') ? DB_PASS : (getenv('DB_PASSWORD') ?: '');

try {
    $pdo = new PDO("mysql:host={$db_host};dbname={$db_name};charset=utf8mb4", $db_user, $db_pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    
    // Create users table with authentication fields
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INT UNSIGNED NOT NULL AUTO_INCREMENT,
        username VARCHAR(50) NOT NULL,
        email VARCHAR(190) NOT NULL,
        password VARCHAR(255) NOT NULL,
        full_name VARCHAR(100) NULL,
        created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        last_login TIMESTAMP NULL DEFAULT NULL,
        is_active BOOLEAN NOT NULL DEFAULT TRUE,
        PRIMARY KEY(id),
        UNIQUE KEY uq_users_username(username),
        UNIQUE KEY uq_users_email(email)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    
    // Create transactions table with user relationship
    $pdo->exec("CREATE TABLE IF NOT EXISTS transactions (
        id INT UNSIGNED NOT NULL AUTO_INCREMENT,
        user_id INT UNSIGNED NOT NULL,
        description VARCHAR(255) NOT NULL,
        amount DECIMAL(10,2) NOT NULL,
        type ENUM('income', 'expense') NOT NULL DEFAULT 'expense',
        category VARCHAR(64) NOT NULL DEFAULT 'other',
        transaction_date DATE NOT NULL,
        created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY(id),
        INDEX idx_tx_user(user_id),
        INDEX idx_tx_type(type),
        INDEX idx_tx_date(transaction_date),
        CONSTRAINT fk_tx_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    
} catch (Throwable $e) {
    // Don't expose database errors in production
    error_log('Database connection failed: ' . $e->getMessage());
    http_response_code(500);
    echo 'Database connection failed';
    exit;
}

// Authentication functions
function isLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['username']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        $base = function_exists('getBaseUrl') ? rtrim(getBaseUrl(), '/') : '';
        $target = $base ? $base . '/login.php' : '/login.php';
        header('Location: ' . $target);
        exit;
    }
}

function getCurrentUser() {
    if (!isLoggedIn()) {
        return null;
    }
    
    global $pdo;
    $stmt = $pdo->prepare("SELECT id, username, email, full_name, created_at, last_login FROM users WHERE id = ? AND is_active = TRUE");
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch();
}

function createUser($username, $email, $password, $fullName = null) {
    global $pdo;
    
    // Validate input
    $username = trim($username);
    $email = strtolower(trim($email));
    $fullName = $fullName !== null ? trim($fullName) : null;
    if (strlen($username) < 3) {
        return ['success' => false, 'error' => 'Username must be at least 3 characters'];
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return ['success' => false, 'error' => 'Invalid email address'];
    }
    
    if (strlen($password) < 6) {
        return ['success' => false, 'error' => 'Password must be at least 6 characters'];
    }
    
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
    try {
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password, full_name) VALUES (?, ?, ?, ?)");
        $stmt->execute([$username, $email, $hashedPassword, $fullName]);
        return ['success' => true, 'user_id' => $pdo->lastInsertId()];
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            // Duplicate entry
            if (strpos($e->getMessage(), 'username') !== false) {
                return ['success' => false, 'error' => 'Username already exists'];
            } elseif (strpos($e->getMessage(), 'email') !== false) {
                return ['success' => false, 'error' => 'Email already exists'];
            }
        }
        throw $e;
    }
}

function authenticateUser($username, $password) {
    global $pdo;
    
    $username = trim($username);
    $stmt = $pdo->prepare("SELECT id, username, password, is_active FROM users WHERE (username = ? OR email = ?) AND is_active = TRUE");
    $stmt->execute([$username, $username]);
    $user = $stmt->fetch();
    
    if ($user && password_verify($password, $user['password'])) {
        // Update last login
        $pdo->prepare("UPDATE users SET last_login = NOW() WHERE id = ?")->execute([$user['id']]);
        
        // Set session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        
        return ['success' => true, 'user' => $user];
    }
    
    return ['success' => false, 'error' => 'Invalid username or password'];
}

function logoutUser() {
    session_destroy();
    $base = function_exists('getBaseUrl') ? rtrim(getBaseUrl(), '/') : '';
    $target = $base ? $base . '/login.php' : '/login.php';
    header('Location: ' . $target);
    exit;
}

function updateUserProfile($userId, $fullName, $email) {
    global $pdo;
    
    $fullName = trim($fullName);
    $email = strtolower(trim($email));
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return ['success' => false, 'error' => 'Invalid email address'];
    }
    
    try {
        $stmt = $pdo->prepare("UPDATE users SET full_name = ?, email = ? WHERE id = ?");
        $stmt->execute([$fullName, $email, $userId]);
        return ['success' => true];
    } catch (PDOException $e) {
        if ($e->getCode() == 23000 && strpos($e->getMessage(), 'email') !== false) {
            return ['success' => false, 'error' => 'Email already exists'];
        }
        throw $e;
    }
}

function changeUserPassword($userId, $currentPassword, $newPassword) {
    global $pdo;
    
    if (strlen($newPassword) < 6) {
        return ['success' => false, 'error' => 'Password must be at least 6 characters'];
    }
    
    // Verify current password
    $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch();
    
    if (!$user || !password_verify($currentPassword, $user['password'])) {
        return ['success' => false, 'error' => 'Current password is incorrect'];
    }
    
    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
    
    $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
    $stmt->execute([$hashedPassword, $userId]);
    
    return ['success' => true];
}

function deleteUser($userId) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    return ['success' => $stmt->rowCount() > 0];
}
