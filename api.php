<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit;
}

require_once __DIR__ . '/config.php';

// Helper function to check if user is logged in
function requireApiLogin() {
    if (!isset($_SESSION['user_id'])) {
        http_response_code(401);
        echo json_encode(["error" => "Authentication required"]);
        exit;
    }
}

// Get current user ID
function getCurrentUserId() {
    return $_SESSION['user_id'] ?? null;
}

// Get action from request
$action = $_REQUEST['action'] ?? '';

// List all transactions for logged-in user
if ($action === 'list') {
    requireApiLogin();
    $userId = getCurrentUserId();
    
    try {
        $stmt = $pdo->prepare("SELECT id, description, amount, type, category, transaction_date, created_at FROM transactions WHERE user_id = :user_id ORDER BY created_at DESC");
        $stmt->execute([':user_id' => $userId]);
        $transactions = $stmt->fetchAll();
        
        echo json_encode([
            "success" => true,
            "transactions" => $transactions
        ]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(["error" => "Failed to fetch transactions"]);
    }
    exit;
}

// Add new transaction for logged-in user
if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    requireApiLogin();
    $userId = getCurrentUserId();
    
    $description = trim($_POST['description'] ?? '');
    $amountRaw = $_POST['amount'] ?? '';
    $type = $_POST['type'] ?? 'expense';
    $category = $_POST['category'] ?? 'other';
    $transactionDate = $_POST['transaction_date'] ?? date('Y-m-d');
    
    // Validation
    if ($description === '' || $amountRaw === '' || !is_numeric($amountRaw)) {
        http_response_code(400);
        echo json_encode(["error" => "Invalid description or amount"]);
        exit;
    }
    
    if (!in_array($type, ['income', 'expense'])) {
        http_response_code(400);
        echo json_encode(["error" => "Invalid transaction type"]);
        exit;
    }
    
    $amount = (float)$amountRaw;
    
    try {
        $stmt = $pdo->prepare("INSERT INTO transactions (user_id, description, amount, type, category, transaction_date) VALUES (:user_id, :description, :amount, :type, :category, :transaction_date)");
        $stmt->execute([
            ':user_id' => $userId,
            ':description' => $description,
            ':amount' => $amount,
            ':type' => $type,
            ':category' => $category,
            ':transaction_date' => $transactionDate
        ]);
        
        $transactionId = $pdo->lastInsertId();
        
        echo json_encode([
            "success" => true,
            "transaction" => [
                "id" => (int)$transactionId,
                "description" => $description,
                "amount" => $amount,
                "type" => $type,
                "category" => $category,
                "transaction_date" => $transactionDate,
                "created_at" => date('Y-m-d H:i:s')
            ]
        ]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(["error" => "Failed to add transaction: " . $e->getMessage()]);
    }
    exit;
}

// Delete transaction for logged-in user
if ($action === 'delete' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    requireApiLogin();
    $userId = getCurrentUserId();
    $id = filter_var($_POST['id'] ?? 0, FILTER_VALIDATE_INT);
    
    if (!$id) {
        http_response_code(400);
        echo json_encode(["error" => "Invalid transaction ID"]);
        exit;
    }
    
    try {
        // Ensure transaction belongs to current user
        $stmt = $pdo->prepare("DELETE FROM transactions WHERE id = :id AND user_id = :user_id");
        $stmt->execute([':id' => $id, ':user_id' => $userId]);
        
        if ($stmt->rowCount() > 0) {
            echo json_encode(["success" => true]);
        } else {
            http_response_code(404);
            echo json_encode(["error" => "Transaction not found"]);
        }
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(["error" => "Failed to delete transaction"]);
    }
    exit;
}

// Update transaction for logged-in user
if ($action === 'update' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    requireApiLogin();
    $userId = getCurrentUserId();
    
    $id = filter_var($_POST['id'] ?? 0, FILTER_VALIDATE_INT);
    $description = trim($_POST['description'] ?? '');
    $amountRaw = $_POST['amount'] ?? '';
    $type = $_POST['type'] ?? 'expense';
    $category = $_POST['category'] ?? 'other';
    $transactionDate = $_POST['transaction_date'] ?? date('Y-m-d');
    
    if (!$id || $description === '' || $amountRaw === '' || !is_numeric($amountRaw)) {
        http_response_code(400);
        echo json_encode(["error" => "Invalid input"]);
        exit;
    }
    
    if (!in_array($type, ['income', 'expense'])) {
        http_response_code(400);
        echo json_encode(["error" => "Invalid transaction type"]);
        exit;
    }
    
    $amount = (float)$amountRaw;
    
    try {
        // Ensure transaction belongs to current user
        $stmt = $pdo->prepare("UPDATE transactions SET description = :description, amount = :amount, type = :type, category = :category, transaction_date = :transaction_date WHERE id = :id AND user_id = :user_id");
        $stmt->execute([
            ':id' => $id,
            ':description' => $description,
            ':amount' => $amount,
            ':type' => $type,
            ':category' => $category,
            ':transaction_date' => $transactionDate,
            ':user_id' => $userId
        ]);
        
        if ($stmt->rowCount() > 0) {
            echo json_encode([
                "success" => true,
                "transaction" => [
                    "id" => $id,
                    "description" => $description,
                    "amount" => $amount,
                    "type" => $type,
                    "category" => $category,
                    "transaction_date" => $transactionDate
                ]
            ]);
        } else {
            http_response_code(404);
            echo json_encode(["error" => "Transaction not found"]);
        }
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(["error" => "Failed to update transaction"]);
    }
    exit;
}

// Get single transaction for logged-in user
if ($action === 'get' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    requireApiLogin();
    $userId = getCurrentUserId();
    $id = filter_var($_GET['id'] ?? 0, FILTER_VALIDATE_INT);
    
    if (!$id) {
        http_response_code(400);
        echo json_encode(["error" => "Invalid transaction ID"]);
        exit;
    }
    
    try {
        $stmt = $pdo->prepare("SELECT id, description, amount, type, category, transaction_date, created_at FROM transactions WHERE id = :id AND user_id = :user_id");
        $stmt->execute([':id' => $id, ':user_id' => $userId]);
        $transaction = $stmt->fetch();
        
        if ($transaction) {
            echo json_encode([
                "success" => true,
                "transaction" => $transaction
            ]);
        } else {
            http_response_code(404);
            echo json_encode(["error" => "Transaction not found"]);
        }
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(["error" => "Failed to fetch transaction"]);
    }
    exit;
}

// Get summary statistics for logged-in user
if ($action === 'summary' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    requireApiLogin();
    $userId = getCurrentUserId();
    
    try {
        // Get total income for user
        $incomeStmt = $pdo->prepare("SELECT COALESCE(SUM(amount), 0) as total FROM transactions WHERE user_id = :user_id AND type = 'income'");
        $incomeStmt->execute([':user_id' => $userId]);
        $totalIncome = (float)$incomeStmt->fetch()['total'];
        
        // Get total expenses for user
        $expenseStmt = $pdo->prepare("SELECT COALESCE(SUM(amount), 0) as total FROM transactions WHERE user_id = :user_id AND type = 'expense'");
        $expenseStmt->execute([':user_id' => $userId]);
        $totalExpenses = (float)$expenseStmt->fetch()['total'];
        
        // Get transaction count for user
        $countStmt = $pdo->prepare("SELECT COUNT(*) as count FROM transactions WHERE user_id = :user_id");
        $countStmt->execute([':user_id' => $userId]);
        $transactionCount = (int)$countStmt->fetch()['count'];
        
        echo json_encode([
            "success" => true,
            "summary" => [
                "total_income" => $totalIncome,
                "total_expenses" => $totalExpenses,
                "balance" => $totalIncome - $totalExpenses,
                "transaction_count" => $transactionCount
            ]
        ]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(["error" => "Failed to fetch summary"]);
    }
    exit;
}

// Invalid action
http_response_code(404);
echo json_encode(["error" => "Invalid action"]);
exit;