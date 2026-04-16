<?php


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
        case 'exchange':
            $fromCurrency = htmlspecialchars(trim($_POST['from_currency'] ?? ''));
            $toCurrency   = htmlspecialchars(trim($_POST['to_currency'] ?? ''));
            $amount       = floatval($_POST['amount'] ?? 0);
            
            if (empty($fromCurrency) || empty($toCurrency)) {
                $response = ['success' => false, 'message' => 'Please select both currencies'];
                break;
            }
            if ($amount <= 0) {
                $response = ['success' => false, 'message' => 'Please enter a valid amount'];
                break;
            }
            
            global $EXCHANGE_RATES;
            if (!isset($EXCHANGE_RATES[$fromCurrency]) || !isset($EXCHANGE_RATES[$toCurrency])) {
                $response = ['success' => false, 'message' => 'Invalid currency selected'];
                break;
            }
            
            $response = executeExchange($userId, $fromCurrency, $toCurrency, $amount);
            break;
            
        case 'get_rate':
            $from = htmlspecialchars(trim($_POST['from'] ?? 'INR'));
            $to   = htmlspecialchars(trim($_POST['to'] ?? 'USD'));
            $rate = getExchangeRate($from, $to);
            $response = ['success' => true, 'rate' => $rate, 'from' => $from, 'to' => $to];
            break;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $action = $_GET['action'] ?? '';
    
    if ($action === 'rates') {
        global $EXCHANGE_RATES;
        $response = ['success' => true, 'rates' => $EXCHANGE_RATES];
    }
    
    if ($action === 'balance') {
        $currency = htmlspecialchars(trim($_GET['currency'] ?? ''));
        if ($currency) {
            $balance = getWalletBalance($userId, $currency);
            $response = ['success' => true, 'currency' => $currency, 'balance' => $balance];
        }
    }
}

header('Content-Type: application/json');
echo json_encode($response);
exit;
?>
