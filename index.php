<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/components/layout.php';

// Handle page routing
$page = $_GET['page'] ?? 'home';

// Validate page parameter to prevent directory traversal
$allowedPages = ['home', 'dashboard', 'transactions', 'reports', 'about', 'tips', 'formulas', 'settings', 'users'];
if (!in_array($page, $allowedPages)) {
    $page = 'home';
}

// Get current user if logged in
$currentUser = getCurrentUser();

// If accessing a protected page, check authentication
$protectedPages = ['dashboard', 'transactions', 'reports', 'settings'];
if (in_array($page, $protectedPages) && !isLoggedIn()) {
    $base = rtrim(getBaseUrl(), '/');
    header('Location: ' . $base . '/login.php');
    exit;
}

// Render header with current page
renderHeader($page);

// Include the appropriate page content
if ($page !== 'home') {
    $pageFile = __DIR__ . '/pages/' . $page . '.php';
    if (file_exists($pageFile)) {
        require_once $pageFile;
        renderFooter();
        exit;
    }
}
?>

<div class="hero-section">
    <div class="hero-content">
        <h1>Personal Budget Tracker</h1>
        <p>Track your income, expenses, and balance in real time.</p>
        <?php if (!$currentUser): ?>
            <div class="hero-actions">
                <a href="<?php echo rtrim(getBaseUrl(), '/'); ?>/login.php" class="btn-hero btn-hero-primary">Get Started</a>
                <a href="<?php echo rtrim(getBaseUrl(), '/'); ?>/register.php" class="btn-hero btn-hero-secondary">Sign Up</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="main-content">
    <div class="budget-app-container">
        <!-- Balance Section -->
        <section class="balance-section">
            <h2>Current Balance</h2>
            <p id="balance" class="balance-amount">$0.00</p>
        </section>

        <!-- Summary Section -->
        <section class="summary-section">
            <div class="summary-card income">
                <h3>Total Income</h3>
                <p id="total-income" class="summary-amount">$0.00</p>
            </div>
            <div class="summary-card expenses">
                <h3>Total Expenses</h3>
                <p id="total-expenses" class="summary-amount">$0.00</p>
            </div>
        </section>

        <!-- Add Transaction Form -->
        <section class="add-transaction-section">
            <h2>Add Transaction</h2>
            <form id="transaction-form">
                <div class="form-group">
                    <label for="description">Description</label>
                    <input id="description" name="description" type="text" placeholder="Groceries, Salary..." required>
                </div>
                <div class="form-group">
                    <label for="amount">Amount</label>
                    <input id="amount" name="amount" type="number" step="0.01" placeholder="0.00" required>
                </div>
                <div class="form-group">
                    <label for="type">Type</label>
                    <select id="type" name="type" style="width: 100%; padding: 8px 10px; border-radius: 8px; border: 1px solid #ccc; font-size: 0.95rem;">
                        <option value="expense">Expense</option>
                        <option value="income">Income</option>
                    </select>
                </div>
                <button type="submit" class="btn-primary">Add Transaction</button>
                <div id="form-message" class="form-message"></div>
            </form>
        </section>

        <!-- Transactions List -->
        <section class="transactions-section">
            <h2>Recent Transactions</h2>
            <ul id="transaction-list" class="transaction-list">
                <li class="empty-message">No transactions yet. Add your first transaction above.</li>
            </ul>
        </section>

        <!-- Footer -->
        <footer class="app-footer">
            <p>Built with HTML, CSS, JavaScript, PHP & MySQL</p>
        </footer>
    </div>
</div>

<style>
/* Main content styling */
.main-content {
    padding: 20px;
    max-width: 1200px;
    margin: 0 auto;
}

.budget-app-container {
    width: 100%;
    max-width: 800px;
    background: #ffffff;
    border-radius: 16px;
    padding: 24px 20px 16px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    margin: 0 auto;
}

/* Balance Section */
.balance-section {
    text-align: center;
    margin-bottom: 20px;
}

.balance-section h2 {
    font-size: 1.1rem;
    color: #555;
    margin-bottom: 6px;
}

.balance-amount {
    font-size: 2rem;
    font-weight: 700;
}

/* Summary Section */
.summary-section {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 16px;
    margin-bottom: 24px;
}

.summary-card {
    border-radius: 12px;
    padding: 12px 16px;
    background: #f3f4ff;
    border: 1px solid #e0e0e0;
}

.summary-card h3 {
    font-size: 0.95rem;
    margin-bottom: 8px;
}

.summary-amount {
    font-size: 1.3rem;
    font-weight: 600;
}

.summary-card.income {
    border-color: #4caf50;
}

.summary-card.expenses {
    border-color: #f44336;
}

/* Add Transaction Section */
.add-transaction-section {
    margin-bottom: 24px;
}

.add-transaction-section h2 {
    font-size: 1.2rem;
    margin-bottom: 12px;
}

.form-group {
    margin-bottom: 12px;
}

label {
    display: block;
    margin-bottom: 4px;
    font-size: 0.9rem;
}

input[type="text"],
input[type="number"] {
    width: 100%;
    padding: 8px 10px;
    border-radius: 8px;
    border: 1px solid #ccc;
    font-size: 0.95rem;
}

input:focus {
    outline: none;
    border-color: #3f51b5;
    box-shadow: 0 0 0 2px rgba(63, 81, 181, 0.15);
}

.btn-primary {
    margin-top: 4px;
    padding: 8px 16px;
    border-radius: 999px;
    border: none;
    background: #3f51b5;
    color: #fff;
    font-size: 0.95rem;
    cursor: pointer;
    transition: transform 0.05s ease, box-shadow 0.1s ease, background 0.2s ease;
}

.btn-primary:hover {
    background: #303f9f;
    box-shadow: 0 3px 8px rgba(63, 81, 181, 0.35);
}

.btn-primary:active {
    transform: translateY(1px);
    box-shadow: none;
}

.form-message {
    margin-top: 6px;
    font-size: 0.85rem;
    color: #f44336;
}

/* Transactions Section */
.transactions-section h2 {
    font-size: 1.2rem;
    margin-bottom: 10px;
}

.transaction-list {
    list-style: none;
    margin-bottom: 8px;
}

.transaction-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 8px 10px;
    border-radius: 10px;
    margin-bottom: 6px;
    border: 1px solid #e0e0e0;
}

.transaction-main {
    display: flex;
    flex-direction: column;
}

.transaction-description {
    font-size: 0.95rem;
    font-weight: 500;
}

.transaction-meta {
    font-size: 0.75rem;
    color: #777;
}

.transaction-amount {
    font-weight: 600;
    margin-right: 8px;
}

.transaction-amount.income {
    color: #2e7d32;
}

.transaction-amount.expense {
    color: #c62828;
}

.btn-delete {
    border: none;
    border-radius: 999px;
    padding: 4px 10px;
    font-size: 0.8rem;
    background: #ffebee;
    color: #c62828;
    cursor: pointer;
    transition: background 0.15s ease;
}

.btn-delete:hover {
    background: #ffcdd2;
}

.empty-message {
    font-size: 0.85rem;
    color: #777;
}

/* Footer */
.app-footer {
    margin-top: 16px;
    text-align: center;
    font-size: 0.8rem;
    color: #999;
}

/* Responsive */
@media (max-width: 600px) {
    .main-content {
        padding: 16px 12px 10px;
    }

    .budget-app-container {
        padding: 16px 12px 10px;
    }

    .balance-amount {
        font-size: 1.7rem;
    }

    .summary-section {
        grid-template-columns: 1fr;
    }
}
</style>

<script>
    // JavaScript functionality
    const isLoggedIn = <?php echo json_encode((bool)$currentUser); ?>;
    const API_BASE = '<?php echo rtrim(getBaseUrl(), '/'); ?>/api.php';
    let transactions = [];
    let editingId = null;

    // Load transactions on page load
    document.addEventListener('DOMContentLoaded', function() {
        if (isLoggedIn) {
            loadTransactions();
        } else {
            document.getElementById('transaction-list').innerHTML = '<li class="empty-message">No transactions yet. Please login to view and manage your transactions.</li>';
        }
    });

    // Load transactions from API
    async function loadTransactions() {
        try {
            const response = await fetch(`${API_BASE}?action=list`);
            if (response.status === 401) {
                document.getElementById('transaction-list').innerHTML = '<li class="empty-message">Please login to view your transactions.</li>';
                return;
            }
            const data = await response.json();
            if (data.transactions) {
                transactions = data.transactions;
                updateUI();
            }
        } catch (error) {
            console.error('Error loading transactions:', error);
            document.getElementById('transaction-list').innerHTML = '<li class="empty-message">Please login to view your transactions.</li>';
        }
    }

    // Update UI with current data
    function updateUI() {
        // Calculate totals
        let totalIncome = 0;
        let totalExpenses = 0;
        
        transactions.forEach(tx => {
            if (tx.type === 'income') {
                totalIncome += parseFloat(tx.amount);
            } else {
                totalExpenses += parseFloat(tx.amount);
            }
        });
        
        const balance = totalIncome - totalExpenses;
        
        // Update display
        document.getElementById('balance').textContent = `$${balance.toFixed(2)}`;
        document.getElementById('total-income').textContent = `$${totalIncome.toFixed(2)}`;
        document.getElementById('total-expenses').textContent = `$${totalExpenses.toFixed(2)}`;
        
        // Update transaction list
        const listElement = document.getElementById('transaction-list');
        if (transactions.length === 0) {
            listElement.innerHTML = '<li class="empty-message">No transactions yet. Add your first transaction above.</li>';
        } else {
            listElement.innerHTML = transactions.map(tx => `
                <li class="transaction-item">
                    <div class="transaction-main">
                        <div class="transaction-description">${tx.description}</div>
                        <div class="transaction-meta">${new Date(tx.created_at).toLocaleDateString()}</div>
                    </div>
                    <div style="display: flex; align-items: center;">
                        <span class="transaction-amount ${tx.type}">${tx.type === 'income' ? '+' : '-'}$${Math.abs(parseFloat(tx.amount)).toFixed(2)}</span>
                        <button class="btn-delete" onclick="deleteTransaction(${tx.id})">Delete</button>
                    </div>
                </li>
            `).join('');
        }
    }

    // Handle form submission
    document.getElementById('transaction-form').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const formData = new FormData();
        formData.append('action', 'add');
        formData.append('description', document.getElementById('description').value);
        formData.append('amount', document.getElementById('amount').value);
        formData.append('type', document.getElementById('type').value);
        
        try {
            const response = await fetch(API_BASE, {
                method: 'POST',
                body: formData
            });
            
            const data = await response.json();
            
            if (data.success) {
                // Clear form
                document.getElementById('description').value = '';
                document.getElementById('amount').value = '';
                document.getElementById('type').value = 'expense';
                document.getElementById('form-message').textContent = '';
                
                // Reload transactions
                await loadTransactions();
            } else {
                document.getElementById('form-message').textContent = data.error || 'Error adding transaction';
            }
        } catch (error) {
            console.error('Error adding transaction:', error);
            document.getElementById('form-message').textContent = 'Error adding transaction';
        }
    });

    // Delete transaction
    async function deleteTransaction(id) {
        if (!confirm('Are you sure you want to delete this transaction?')) return;
        
        try {
            const formData = new FormData();
            formData.append('action', 'delete');
            formData.append('id', id);
            
            const response = await fetch('api.php', {
                method: 'POST',
                body: formData
            });
            
            const data = await response.json();
            
            if (data.success) {
                await loadTransactions();
            } else {
                alert('Error deleting transaction');
            }
        } catch (error) {
            console.error('Error deleting transaction:', error);
            alert('Error deleting transaction');
        }
    }
</script>

<?php renderFooter(); ?>
