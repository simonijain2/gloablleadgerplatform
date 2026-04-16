<?php
/**
 * Manages wallet operations: view, add funds, reset
 */

require_once __DIR__ . '/helpers.php';

if (!isLoggedIn()) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Not authenticated']);
    exit;
}

$userId = $_SESSION['user_id'];
$response = ['success' => false, 'message' => 'Invalid request'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    switch ($action) {
        case 'add_funds':
            $currency = htmlspecialchars(trim($_POST['currency'] ?? ''));
            $amount   = floatval($_POST['amount'] ?? 0);
            
            global $EXCHANGE_RATES;
            if (!isset($EXCHANGE_RATES[$currency])) {
                $response = ['success' => false, 'message' => 'Invalid currency'];
                break;
            }
            if ($amount <= 0) {
                $response = ['success' => false, 'message' => 'Invalid amount'];
                break;
            }
            
            $currentBalance = getWalletBalance($userId, $currency);
            updateWalletBalance($userId, $currency, $currentBalance + $amount);
            $response = ['success' => true, 'message' => 'Funds added successfully', 'new_balance' => $currentBalance + $amount];
            break;
            
        case 'reset':
            global $DEFAULT_WALLETS;
            initUserWallets($userId, $DEFAULT_WALLETS);
            $response = ['success' => true, 'message' => 'Wallets reset to default values'];
            break;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $action = $_GET['action'] ?? 'list';
    
    if ($action === 'list') {
        $wallets = getUserWallets($userId);
        $totalINR = getTotalBalanceINR($userId);
        $response = ['success' => true, 'wallets' => $wallets, 'total_inr' => $totalINR];
    }
}

header('Content-Type: application/json');
echo json_encode($response);
exit;
?>
