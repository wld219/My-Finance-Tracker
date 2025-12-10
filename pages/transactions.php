<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../components/layout.php';

// Check if user is logged in
if (!isLoggedIn()) {
    header('Location: /login.php');
    exit;
}

$user = getCurrentUser();

try {
    // Get user-specific transactions
    $stmt = $pdo->prepare("SELECT id, description, amount, type, category, transaction_date, created_at FROM transactions WHERE user_id = :user_id ORDER BY created_at DESC");
    $stmt->execute([':user_id' => $user['id']]);
    $transactions = $stmt->fetchAll();
    
    // Get user-specific summary statistics
    $incomeStmt = $pdo->prepare("SELECT COALESCE(SUM(amount), 0) as total FROM transactions WHERE user_id = :user_id AND type = 'income'");
    $incomeStmt->execute([':user_id' => $user['id']]);
    $totalIncome = (float)$incomeStmt->fetch()['total'];
    
    $expenseStmt = $pdo->prepare("SELECT COALESCE(SUM(amount), 0) as total FROM transactions WHERE user_id = :user_id AND type = 'expense'");
    $expenseStmt->execute([':user_id' => $user['id']]);
    $totalExpenses = (float)$expenseStmt->fetch()['total'];
    
    $balance = $totalIncome - $totalExpenses;
    
} catch (Exception $e) {
    $transactions = [];
    $totalIncome = 0;
    $totalExpenses = 0;
    $balance = 0;
}
?>

<div class="main-content">
    <div class="transactions-container">
        <h2>My Transactions</h2>
        
        <!-- Add Transaction Form -->
        <div class="add-transaction-section">
            <h3>Add New Transaction</h3>
            <form id="transaction-form" class="transaction-form">
                <div class="form-row">
                    <div class="form-group">
                        <label for="description">Description</label>
                        <input id="description" name="description" type="text" placeholder="Groceries, Salary..." required>
                    </div>
                    <div class="form-group">
                        <label for="amount">Amount</label>
                        <input id="amount" name="amount" type="number" step="0.01" placeholder="0.00" required>
                    </div>
                    <div class="form-group">
                        <label for="category">Category</label>
                        <select id="category" name="category" required>
                            <option value="food">Food</option>
                            <option value="transport">Transport</option>
                            <option value="utilities">Utilities</option>
                            <option value="entertainment">Entertainment</option>
                            <option value="shopping">Shopping</option>
                            <option value="salary">Salary</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="type">Type</label>
                        <select id="type" name="type" required>
                            <option value="expense">Expense</option>
                            <option value="income">Income</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="transaction_date">Date</label>
                        <input id="transaction_date" name="transaction_date" type="date" required>
                    </div>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn-primary">Add Transaction</button>
                    <button type="button" class="btn-cancel" onclick="cancelEdit()" style="display: none;">Cancel</button>
                </div>
                <div id="form-message" class="form-message"></div>
            </form>
        </div>
        
        <!-- Summary Cards -->
        <div class="summary-cards">
            <div class="summary-card balance">
                <h3>Current Balance</h3>
                <p class="amount">$<?php echo number_format($balance, 2); ?></p>
            </div>
            <div class="summary-card income">
                <h3>Total Income</h3>
                <p class="amount">$<?php echo number_format($totalIncome, 2); ?></p>
            </div>
            <div class="summary-card expenses">
                <h3>Total Expenses</h3>
                <p class="amount">$<?php echo number_format($totalExpenses, 2); ?></p>
            </div>
            <div class="summary-card transactions">
                <h3>Total Transactions</h3>
                <p class="amount"><?php echo count($transactions); ?></p>
            </div>
        </div>
        
        <!-- Transactions Table -->
        <div class="transactions-table-container">
            <h3>All Transactions</h3>
            <?php if (count($transactions) > 0): ?>
                <table class="transactions-table">
                    <thead>
                        <tr>
                            <th>Description</th>
                            <th>Amount</th>
                            <th>Type</th>
                            <th>Category</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($transactions as $tx): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($tx['description']); ?></td>
                                <td>$<?php echo number_format($tx['amount'], 2); ?></td>
                                <td>
                                    <span class="type-badge <?php echo $tx['type']; ?>">
                                        <?php echo ucfirst($tx['type']); ?>
                                    </span>
                                </td>
                                <td><?php echo ucfirst($tx['category']); ?></td>
                                <td><?php echo date('M j, Y', strtotime($tx['transaction_date'])); ?></td>
                                <td>
                                    <button class="btn-edit" onclick="editTransaction(<?php echo $tx['id']; ?>)" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn-delete" onclick="deleteTransaction(<?php echo $tx['id']; ?>)" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p class="empty-message">No transactions yet. Add your first transaction above.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
.main-content {
    padding: 20px;
    max-width: 1200px;
    margin: 0 auto;
}

.transactions-container {
    padding: 20px 0;
}

.add-transaction-section {
    background: #ffffff;
    border-radius: 12px;
    padding: 20px;
    border: 1px solid #e0e0e0;
    margin-bottom: 20px;
}

.add-transaction-section h3 {
    margin-bottom: 15px;
    color: #333;
}

.transaction-form {
    max-width: 600px;
}

.form-row {
    display: grid;
    grid-template-columns: 2fr 1fr 1fr;
    gap: 15px;
    margin-bottom: 15px;
}

.form-group label {
    display: block;
    margin-bottom: 5px;
    font-weight: 500;
    color: #555;
}

.form-group input,
.form-group select {
    width: 100%;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 6px;
    font-size: 0.95rem;
}

.form-group input:focus,
.form-group select:focus {
    outline: none;
    border-color: #3f51b5;
    box-shadow: 0 0 0 2px rgba(63, 81, 181, 0.15);
}

.form-actions {
    display: flex;
    gap: 10px;
    align-items: center;
}

.btn-primary {
    padding: 10px 20px;
    border: none;
    border-radius: 6px;
    background: #3f51b5;
    color: white;
    font-weight: 500;
    cursor: pointer;
    transition: background 0.2s ease;
}

.btn-primary:hover {
    background: #303f9f;
}

.btn-cancel {
    padding: 10px 20px;
    border: 1px solid #ddd;
    border-radius: 6px;
    background: white;
    color: #666;
    font-weight: 500;
    cursor: pointer;
    transition: background 0.2s ease;
}

.btn-cancel:hover {
    background: #f5f5f5;
}

.form-message {
    margin-top: 10px;
    font-size: 0.9rem;
    color: #f44336;
}

.summary-cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-bottom: 20px;
}

.summary-card {
    background: #ffffff;
    border-radius: 12px;
    padding: 20px;
    border: 1px solid #e0e0e0;
    text-align: center;
}

.summary-card h3 {
    font-size: 0.9rem;
    color: #666;
    margin-bottom: 8px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.summary-card .amount {
    font-size: 1.8rem;
    font-weight: 700;
    color: #333;
}

.summary-card.balance .amount {
    color: #3f51b5;
}

.summary-card.income .amount {
    color: #4caf50;
}

.summary-card.expenses .amount {
    color: #f44336;
}

.transactions-table-container {
    background: #ffffff;
    border-radius: 12px;
    padding: 20px;
    border: 1px solid #e0e0e0;
}

.transactions-table-container h3 {
    margin-bottom: 15px;
    color: #333;
}

.transactions-table {
    width: 100%;
    border-collapse: collapse;
}

.transactions-table th,
.transactions-table td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid #f0f0f0;
}

.transactions-table th {
    font-weight: 600;
    color: #666;
    font-size: 0.9rem;
}

.transactions-table tbody tr:hover {
    background: #f9f9f9;
}

.type-badge {
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 0.8rem;
    font-weight: 500;
    text-transform: uppercase;
}

.type-badge.income {
    background: #e8f5e8;
    color: #2e7d32;
}

.type-badge.expense {
    background: #ffebee;
    color: #c62828;
}

.btn-edit,
.btn-delete {
    border: none;
    border-radius: 4px;
    padding: 6px 8px;
    font-size: 0.8rem;
    cursor: pointer;
    transition: background 0.15s ease;
    margin-right: 4px;
}

.btn-edit {
    background: #e3f2fd;
    color: #1976d2;
}

.btn-edit:hover {
    background: #bbdefb;
}

.btn-delete {
    background: #ffebee;
    color: #c62828;
}

.btn-delete:hover {
    background: #ffcdd2;
}

.empty-message {
    color: #999;
    text-align: center;
    padding: 40px;
    font-size: 1.1rem;
}

.empty-message a {
    color: #3f51b5;
    text-decoration: none;
}

.empty-message a:hover {
    text-decoration: underline;
}

@media (max-width: 768px) {
    .form-row {
        grid-template-columns: 1fr;
    }
    
    .summary-cards {
        grid-template-columns: repeat(2, 1fr);
        gap: 15px;
    }
    
    .transactions-table {
        font-size: 0.9rem;
    }
    
    .transactions-table th,
    .transactions-table td {
        padding: 8px;
    }
    
    .transactions-table th:nth-child(4),
    .transactions-table td:nth-child(4) {
        display: none;
    }
}

@media (max-width: 480px) {
    .summary-cards {
        grid-template-columns: 1fr;
    }
    
    .form-actions {
        flex-direction: column;
    }
    
    .btn-edit,
    .btn-delete {
        padding: 4px 6px;
        font-size: 0.75rem;
    }
}
</style>

<script>
// Edit transaction function
function editTransaction(id) {
    fetch(`api.php?action=get&id=${id}`)
        .then(r => r.json())
        .then(data => {
            if (!data.success) return;
            const tx = data.transaction;
            const form = document.getElementById('transaction-form');
            document.getElementById('description').value = tx.description;
            document.getElementById('amount').value = tx.amount;
            document.getElementById('type').value = tx.type;
            document.getElementById('category').value = tx.category;
            document.getElementById('transaction_date').value = tx.transaction_date;

            let idInput = form.querySelector('input[name="id"]');
            if (!idInput) {
                idInput = document.createElement('input');
                idInput.type = 'hidden';
                idInput.name = 'id';
                form.prepend(idInput);
            }
            idInput.value = id;

            let actionInput = form.querySelector('input[name="action"]');
            if (!actionInput) {
                actionInput = document.createElement('input');
                actionInput.type = 'hidden';
                actionInput.name = 'action';
                form.prepend(actionInput);
            }
            actionInput.value = 'update';

            const submitBtn = form.querySelector('.btn-primary');
            const cancelBtn = form.querySelector('.btn-cancel');
            if (submitBtn) submitBtn.textContent = 'Update Transaction';
            if (cancelBtn) cancelBtn.style.display = '';

            document.querySelector('.add-transaction-section').scrollIntoView({ behavior: 'smooth' });
        })
        .catch(error => {
            console.error('Error loading transaction:', error);
            alert('Error loading transaction for editing');
        });
}

// Cancel edit function
function cancelEdit() {
    const form = document.getElementById('transaction-form');
    const submitBtn = form.querySelector('.btn-primary');
    const cancelBtn = form.querySelector('.btn-cancel');
    const idInput = form.querySelector('input[name="id"]');
    const actionInput = form.querySelector('input[name="action"]');
    if (idInput) idInput.remove();
    if (actionInput) actionInput.remove();
    document.getElementById('description').value = '';
    document.getElementById('amount').value = '';
    document.getElementById('type').value = 'expense';
    document.getElementById('category').value = 'other';
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('transaction_date').value = today;
    if (submitBtn) submitBtn.textContent = 'Add Transaction';
    if (cancelBtn) cancelBtn.style.display = 'none';
}

// Delete transaction function
function deleteTransaction(id) {
    if (!confirm('Are you sure you want to delete this transaction?')) return;
    
    const formData = new FormData();
    formData.append('action', 'delete');
    formData.append('id', id);
    
    fetch('api.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Reload page to refresh data
            location.reload();
        } else {
            alert('Error deleting transaction');
        }
    })
    .catch(error => {
        console.error('Error deleting transaction:', error);
        alert('Error deleting transaction');
    });
}

// Enhanced form submission for both add and update
function handleFormSubmit(e) {
    e.preventDefault();
    const form = e.target;
    const formData = new FormData(form);
    const idInput = form.querySelector('input[name="id"]');
    const actionInput = form.querySelector('input[name="action"]');
    if (idInput && !actionInput) {
        formData.append('action', 'update');
    } else if (!actionInput) {
        formData.append('action', 'add');
    }
    fetch('api.php', { method: 'POST', body: formData })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                cancelEdit();
                location.reload();
            } else {
                document.getElementById('form-message').textContent = data.error || 'Error processing transaction';
            }
        })
        .catch(err => {
            console.error('Error processing transaction:', err);
            document.getElementById('form-message').textContent = 'Error processing transaction';
        });
}

// Add form submit listener
document.addEventListener('DOMContentLoaded', function() {
    // Set today's date as default
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('transaction_date').value = today;
    
    document.addEventListener('submit', handleFormSubmit);
});
</script>
