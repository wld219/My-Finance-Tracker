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
    // Get user-specific summary statistics
    $incomeStmt = $pdo->prepare("SELECT COALESCE(SUM(amount), 0) as total FROM transactions WHERE type = 'income' AND user_id = :user_id");
    $incomeStmt->execute([':user_id' => $user['id']]);
    $totalIncome = (float)$incomeStmt->fetch()['total'];
    
    $expenseStmt = $pdo->prepare("SELECT COALESCE(SUM(amount), 0) as total FROM transactions WHERE type = 'expense' AND user_id = :user_id");
    $expenseStmt->execute([':user_id' => $user['id']]);
    $totalExpenses = (float)$expenseStmt->fetch()['total'];
    
    $balance = $totalIncome - $totalExpenses;
    
    $countStmt = $pdo->prepare("SELECT COUNT(*) as count FROM transactions WHERE user_id = :user_id");
    $countStmt->execute([':user_id' => $user['id']]);
    $transactionCount = (int)$countStmt->fetch()['count'];
    
    // Get recent transactions for this user
    $recentStmt = $pdo->prepare("SELECT id, description, amount, type, created_at FROM transactions WHERE user_id = :user_id ORDER BY created_at DESC LIMIT 5");
    $recentStmt->execute([':user_id' => $user['id']]);
    $recentTransactions = $recentStmt->fetchAll();
    
} catch (Exception $e) {
    $totalIncome = 0;
    $totalExpenses = 0;
    $balance = 0;
    $transactionCount = 0;
    $recentTransactions = [];
}
?>

<div class="main-content">
    <div class="dashboard-container">
        <h2>Dashboard</h2>
        
        <!-- Welcome Message -->
        <div class="welcome-message">
            <h3>Welcome back, <?php echo htmlspecialchars($user['username']); ?>!</h3>
            <p>Here's your financial overview.</p>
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
                <p class="amount"><?php echo $transactionCount; ?></p>
            </div>
        </div>
        
        <!-- Recent Transactions -->
        <div class="recent-transactions">
            <h3>Recent Transactions</h3>
            <?php if (count($recentTransactions) > 0): ?>
                <table class="transactions-table">
                    <thead>
                        <tr>
                            <th>Description</th>
                            <th>Amount</th>
                            <th>Type</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentTransactions as $tx): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($tx['description']); ?></td>
                                <td>$<?php echo number_format($tx['amount'], 2); ?></td>
                                <td>
                                    <span class="type-badge <?php echo $tx['type']; ?>">
                                        <?php echo ucfirst($tx['type']); ?>
                                    </span>
                                </td>
                                <td><?php echo date('M j, Y', strtotime($tx['created_at'])); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <p class="view-all-link">
                    <a href="/?page=transactions">View all transactions →</a>
                </p>
            <?php else: ?>
                <p class="empty-message">No transactions yet. <a href="/">Add your first transaction</a>.</p>
            <?php endif; ?>
        </div>
        
        <!-- Quick Actions -->
        <div class="quick-actions">
            <h3>Quick Actions</h3>
            <div class="action-buttons">
                <a href="/" class="btn-action">
                    <i class="fas fa-plus"></i>
                    Add Transaction
                </a>
                <a href="/?page=transactions" class="btn-action">
                    <i class="fas fa-list"></i>
                    View All
                </a>
                <a href="/profile.php" class="btn-action">
                    <i class="fas fa-user"></i>
                    Profile
                </a>
            </div>
        </div>
    </div>
</div>

<style>
.main-content {
    padding: 20px;
    max-width: 1200px;
    margin: 0 auto;
}

.dashboard-container {
    padding: 20px 0;
}

.welcome-message {
    background: #ffffff;
    border-radius: 12px;
    padding: 20px;
    border: 1px solid #e0e0e0;
    margin-bottom: 20px;
}

.welcome-message h3 {
    color: #333;
    margin-bottom: 5px;
}

.welcome-message p {
    color: #666;
    margin: 0;
}

.summary-cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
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

.recent-transactions {
    background: #ffffff;
    border-radius: 12px;
    padding: 20px;
    border: 1px solid #e0e0e0;
    margin-bottom: 20px;
}

.recent-transactions h3 {
    margin-bottom: 15px;
    color: #333;
}

.transactions-table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 15px;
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

.view-all-link {
    text-align: right;
    margin: 0;
}

.view-all-link a {
    color: #3f51b5;
    text-decoration: none;
    font-weight: 500;
}

.view-all-link a:hover {
    text-decoration: underline;
}

.empty-message {
    color: #999;
    text-align: center;
    padding: 20px;
}

.empty-message a {
    color: #3f51b5;
    text-decoration: none;
}

.empty-message a:hover {
    text-decoration: underline;
}

.quick-actions {
    background: #ffffff;
    border-radius: 12px;
    padding: 20px;
    border: 1px solid #e0e0e0;
}

.quick-actions h3 {
    margin-bottom: 15px;
    color: #333;
}

.action-buttons {
    display: flex;
    gap: 15px;
    flex-wrap: wrap;
}

.btn-action {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 16px;
    border-radius: 8px;
    background: #3f51b5;
    color: white;
    text-decoration: none;
    font-weight: 500;
    transition: background 0.2s ease;
}

.btn-action:hover {
    background: #303f9f;
}

@media (max-width: 768px) {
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
    
    .action-buttons {
        flex-direction: column;
    }
}

@media (max-width: 480px) {
    .summary-cards {
        grid-template-columns: 1fr;
    }
}
</style>