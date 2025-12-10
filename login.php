<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/components/layout.php';

// Redirect if already logged in
if (isLoggedIn()) {
    header('Location: /');
    exit;
}

$error = '';
$username = '';

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request. Please try again.';
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        
        if ($username && $password) {
            $result = authenticateUser($username, $password);
            if ($result['success']) {
                header('Location: /');
                exit;
            } else {
                $error = $result['error'];
            }
        } else {
            $error = 'Please enter both username and password';
        }
    }
}

renderHeader('login');
?>

<style>
.login-page { min-height: calc(100vh - 120px); display: flex; align-items: center; justify-content: center; padding: 20px; }
.login-container { background: #fff; padding: 20px; border: 1px solid #ddd; border-radius: 6px; width: 100%; max-width: 400px; }
.login-header { text-align: center; margin-bottom: 16px; }
.login-header h1 { color: #333; font-size: 22px; margin-bottom: 6px; }
.login-header p { color: #666; font-size: 14px; }
.form-group { margin-bottom: 12px; }
.form-group label { display: block; margin-bottom: 4px; color: #333; font-weight: 500; }
.form-group input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; font-size: 15px; }
.form-group input:focus { outline: none; border-color: #333; }
.error-message { color: #c62828; padding: 8px; border-radius: 4px; margin-bottom: 12px; background: #ffebee; border: 1px solid #ffcdd2; }
.btn { width: 100%; padding: 10px; background: #333; color: white; border: none; border-radius: 4px; font-size: 15px; cursor: pointer; }
.btn:hover { background: #555; }
.form-footer { text-align: center; margin-top: 12px; color: #666; font-size: 14px; }
.form-footer a, .back-link a { color: #333; text-decoration: none; }
.form-footer a:hover, .back-link a:hover { text-decoration: underline; }
.back-link { text-align: center; margin-top: 12px; }
</style>

<div class="login-page">
    <div class="login-container">
        <div class="login-header">
            <h1>Sign In</h1>
            <p>Welcome back to your Budget Tracker</p>
        </div>
        
        <?php if ($error): ?>
            <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(getCsrfToken()); ?>">
            <div class="form-group">
                <label for="username">Username or Email</label>
                <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($username); ?>" required autofocus>
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            
            <button type="submit" class="btn">Sign In</button>
        </form>
        
        <div class="form-footer">
            Don't have an account? <a href="<?php echo rtrim(getBaseUrl(), '/'); ?>/?page=register">Sign up here</a>
        </div>
        
        <div class="back-link">
            <a href="<?php echo rtrim(getBaseUrl(), '/'); ?>/">← Back to Home</a>
        </div>
    </div>
</div>

<?php renderFooter(); ?>
