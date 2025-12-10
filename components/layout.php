<?php
// Header component with functional navigation
function renderHeader($currentPage = 'home') {
    $user = getCurrentUser();
    $isLoggedIn = isLoggedIn();
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>My Budget Tracker</title>
        <link rel="stylesheet" href="<?php echo rtrim(getBaseUrl(), '/'); ?>/assets/style.css">
        <style>
            .mobile-toggle { display: none; background: none; border: none; color: #fff; font-size: 20px; cursor: pointer; }
            @media (max-width: 768px) {
                .nav-menu { display: none; position: absolute; top: 100%; left: 0; width: 100%; background: #0b5bd3; flex-direction: column; }
                .nav-menu.active { display: flex; }
                .mobile-toggle { display: block; }
            }
        </style>
        <script>
            function toggleMobileMenu() {
                const navMenu = document.querySelector('.nav-menu');
                navMenu.classList.toggle('active');
            }

            // Close mobile menu when clicking outside
            document.addEventListener('click', function(e) {
                const navMenu = document.querySelector('.nav-menu');
                const mobileToggle = document.querySelector('.mobile-toggle');
                
                if (!navMenu.contains(e.target) && !mobileToggle.contains(e.target)) {
                    navMenu.classList.remove('active');
                }
            });
        </script>
    </head>
    <body>
        <header class="header">
            <nav class="nav-container">
                <div class="logo">My Budget Tracker</div>
                
                <button class="mobile-toggle" onclick="toggleMobileMenu()">Menu</button>
                
                <ul class="nav-menu">
                    <li><a href="<?php echo rtrim(getBaseUrl(), '/'); ?>/" class="<?php echo $currentPage === 'home' ? 'active' : ''; ?>">Home</a></li>
                    <li><a href="<?php echo rtrim(getBaseUrl(), '/'); ?>/?page=dashboard" class="<?php echo $currentPage === 'dashboard' ? 'active' : ''; ?>">Dashboard</a></li>
                    <li><a href="<?php echo rtrim(getBaseUrl(), '/'); ?>/?page=transactions" class="<?php echo $currentPage === 'transactions' ? 'active' : ''; ?>">Transactions</a></li>
                    <li><a href="<?php echo rtrim(getBaseUrl(), '/'); ?>/?page=reports" class="<?php echo $currentPage === 'reports' ? 'active' : ''; ?>">Reports</a></li>
                    <li><a href="<?php echo rtrim(getBaseUrl(), '/'); ?>/?page=about" class="<?php echo $currentPage === 'about' ? 'active' : ''; ?>">About</a></li>
                    <li><a href="<?php echo rtrim(getBaseUrl(), '/'); ?>/?page=tips" class="<?php echo $currentPage === 'tips' ? 'active' : ''; ?>">Tips</a></li>
                    <li><a href="<?php echo rtrim(getBaseUrl(), '/'); ?>/?page=formulas" class="<?php echo $currentPage === 'formulas' ? 'active' : ''; ?>">Formulas</a></li>
                </ul>
                
                <div class="user-menu">
                    <?php if ($isLoggedIn && $user): ?>
                        <div class="user-info">
                            <div class="user-avatar">
                                <?php echo strtoupper(substr($user['username'], 0, 1)); ?>
                            </div>
                            <span><?php echo htmlspecialchars($user['username']); ?></span>
                        </div>
                        <a href="<?php echo rtrim(getBaseUrl(), '/'); ?>/profile.php" class="btn-logout">Profile</a>
                        <a href="<?php echo rtrim(getBaseUrl(), '/'); ?>/logout.php" class="btn-logout">Logout</a>
                    <?php else: ?>
                        <a href="<?php echo rtrim(getBaseUrl(), '/'); ?>/login.php" class="btn-login">Login</a>
                        <a href="<?php echo rtrim(getBaseUrl(), '/'); ?>/register.php" class="btn-login">Register</a>
                    <?php endif; ?>
                </div>
            </nav>
        </header>
        
        <?php if ($currentPage === 'home'): ?>
        <section class="hero">
            <div class="hero-content">
                <h1>Take Control of Your Finances</h1>
                <p>Track your income and expenses, set budgets, and achieve your financial goals with our powerful budget tracking tool.</p>
                <div class="hero-buttons">
                    <a href="<?php echo rtrim(getBaseUrl(), '/'); ?>/register.php" class="btn-primary">Get Started Free</a>
                    <a href="<?php echo rtrim(getBaseUrl(), '/'); ?>/?page=dashboard" class="btn-secondary">View Demo</a>
                </div>
            </div>
        </section>
        <?php endif; ?>
    <?php
}

function renderFooter() {
    ?>
        <footer>
            <div>
                <div>
                    <div>
                        <h3>My Budget Tracker</h3>
                        <p>Take control of your finances with our powerful budget tracking tool. Track expenses, manage income, and achieve your financial goals.</p>
                    </div>
                    <div>
                        <h4>Quick Links</h4>
                        <ul>
                            <li><a href="<?php echo rtrim(getBaseUrl(), '/'); ?>/">Home</a></li>
                            <li><a href="<?php echo rtrim(getBaseUrl(), '/'); ?>/?page=dashboard">Dashboard</a></li>
                            <li><a href="<?php echo rtrim(getBaseUrl(), '/'); ?>/?page=transactions">Transactions</a></li>
                            <li><a href="<?php echo rtrim(getBaseUrl(), '/'); ?>/?page=reports">Reports</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4>Support</h4>
                        <ul>
                            <li><a href="<?php echo rtrim(getBaseUrl(), '/'); ?>/?page=about">About Us</a></li>
                            <li><a href="<?php echo rtrim(getBaseUrl(), '/'); ?>/?page=contact">Contact</a></li>
                            <li><a href="<?php echo rtrim(getBaseUrl(), '/'); ?>/?page=settings">Settings</a></li>
                        </ul>
                    </div>
                </div>
                <div>
                    <p>Built with HTML, CSS, JavaScript, PHP & MySQL</p>
                </div>
            </div>
        </footer>
    </body>
    </html>
    <?php
}
?>
