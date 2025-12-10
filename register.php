<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/components/layout.php';

// Redirect if already logged in
if (isLoggedIn()) {
    header('Location: /');
    exit;
}

$error = '';
$success = '';
$formData = [
    'username' => '',
    'email' => '',
    'full_name' => ''
];

// Handle registration form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request. Please try again.';
    } else {
        $formData['username'] = trim($_POST['username'] ?? '');
        $formData['email'] = trim($_POST['email'] ?? '');
        $formData['full_name'] = trim($_POST['full_name'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        
        if (!$formData['username'] || !$formData['email'] || !$password || !$confirmPassword) {
            $error = 'All fields are required';
        } elseif ($password !== $confirmPassword) {
            $error = 'Passwords do not match';
        } else {
            $result = createUser($formData['username'], $formData['email'], $password, $formData['full_name']);
            if ($result['success']) {
                $success = 'Account created successfully! You can now sign in.';
                $formData = ['username' => '', 'email' => '', 'full_name' => ''];
            } else {
                $error = $result['error'];
            }
        }
    }
}

renderHeader('register');
?>

<div class="content">
    <div class="container">
<style>
.register-page { min-height: calc(100vh - 120px); display: flex; align-items: center; justify-content: center; padding: 20px; }
.register-container { background: #fff; padding: 20px; border: 1px solid #ddd; border-radius: 6px; width: 100%; max-width: 400px; }
.register-header { text-align: center; margin-bottom: 16px; }
.register-header h1 { color: #333; font-size: 22px; margin-bottom: 6px; }
.register-header p { color: #666; font-size: 14px; }
.form-group { margin-bottom: 12px; }
.form-group label { display: block; margin-bottom: 4px; color: #333; font-weight: 500; }
.form-group input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; font-size: 15px; }
.form-group input:focus { outline: none; border-color: #333; }
.error-message { color: #c62828; padding: 8px; border-radius: 4px; margin-bottom: 12px; background: #ffebee; border: 1px solid #ffcdd2; }
.success-message { color: #2e7d32; padding: 8px; border-radius: 4px; margin-bottom: 12px; background: #e8f5e8; border: 1px solid #c8e6c9; }
.btn { width: 100%; padding: 10px; background: #333; color: white; border: none; border-radius: 4px; font-size: 15px; cursor: pointer; }
.btn:hover { background: #555; }
.form-footer { text-align: center; margin-top: 12px; color: #666; font-size: 14px; }
.form-footer a, .back-link a { color: #333; text-decoration: none; }
.form-footer a:hover, .back-link a:hover { text-decoration: underline; }
.back-link { text-align: center; margin-top: 12px; }
</style>

<div class="register-page">
    <div class="register-container">
        <div class="register-header">
            <h1>Create Account</h1>
            <p>Join Budget Tracker today</p>
        </div>
        
        <?php if ($error): ?>
            <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="success-message"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(getCsrfToken()); ?>">
            <div class="form-group">
                <label for="username">Username *</label>
                <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($formData['username']); ?>" required autofocus>
            </div>
            
            <div class="form-group">
                <label for="email">Email *</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($formData['email']); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="full_name">Full Name</label>
                <input type="text" id="full_name" name="full_name" value="<?php echo htmlspecialchars($formData['full_name']); ?>">
            </div>
            
            <div class="form-group">
                <label for="password">Password *</label>
                <input type="password" id="password" name="password" required>
            </div>
            
            <div class="form-group">
                <label for="confirm_password">Confirm Password *</label>
                <input type="password" id="confirm_password" name="confirm_password" required>
            </div>
            
            <button type="submit" class="btn">Create Account</button>
        </form>
        
        <div class="form-footer">
            Already have an account? <a href="<?php echo rtrim(getBaseUrl(), '/'); ?>/?page=login">Sign in here</a>
        </div>
        
        <div class="back-link">
            <a href="<?php echo rtrim(getBaseUrl(), '/'); ?>/">← Back to Home</a>
        </div>
    </div>
</div>

<?php renderFooter(); ?>
