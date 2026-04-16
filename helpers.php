<?php
/**
 * GATE - Backend Helper Functions
 * Handles data operations for both JSON and MySQL storage modes
 */

require_once __DIR__ . '/../config.php';

// ============================================================
// USER FUNCTIONS
// ============================================================

function getUsers() {
    if (STORAGE_MODE === 'mysql') {
        global $db;
        $result = $db->query("SELECT * FROM users");
        $users = [];
        while ($row = $result->fetch_assoc()) $users[] = $row;
        return $users;
    }
    $data = file_get_contents(USERS_FILE);
    return json_decode($data, true) ?: [];
}

function findUserByEmail($email) {
    $users = getUsers();
    foreach ($users as $user) {
        if ($user['email'] === $email) return $user;
    }
    return null;
}

function findUserById($id) {
    $users = getUsers();
    foreach ($users as $user) {
        if ($user['id'] === $id) return $user;
    }
    return null;
}

function createUser($name, $email, $password) {
    $users = getUsers();
    
    // Check if email exists
    foreach ($users as $user) {
        if ($user['email'] === $email) return ['success' => false, 'message' => 'Email already registered'];
    }
    
    $newId = 'USR' . str_pad(count($users) + 1, 3, '0', STR_PAD_LEFT);
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
    $newUser = [
        'id'         => $newId,
        'name'       => htmlspecialchars($name),
        'email'      => htmlspecialchars($email),
        'password'   => $hashedPassword,
        'created_at' => date('Y-m-d H:i:s'),
    ];
    
    if (STORAGE_MODE === 'mysql') {
        global $db;
        $stmt = $db->prepare("INSERT INTO users (id, name, email, password, created_at) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $newUser['id'], $newUser['name'], $newUser['email'], $newUser['password'], $newUser['created_at']);
        $stmt->execute();
    } else {
        $users[] = $newUser;
        file_put_contents(USERS_FILE, json_encode($users, JSON_PRETTY_PRINT));
    }
    
    // Create default wallets
    global $DEFAULT_WALLETS;
    initUserWallets($newId, $DEFAULT_WALLETS);
    
    return ['success' => true, 'user' => $newUser];
}

function validateLogin($email, $password) {
    $user = findUserByEmail($email);
    if (!$user) return ['success' => false, 'message' => 'Invalid email or password'];
    
    if (password_verify($password, $user['password'])) {
        return ['success' => true, 'user' => $user];
    }
    return ['success' => false, 'message' => 'Invalid email or password'];
}

// ============================================================
// WALLET FUNCTIONS
// ============================================================

function getAllWallets() {
    if (STORAGE_MODE === 'mysql') {
        global $db;
        $result = $db->query("SELECT * FROM wallets");
        $wallets = [];
        while ($row = $result->fetch_assoc()) {
            $wallets[$row['user_id']][$row['currency']] = (float)$row['balance'];
        }
        return $wallets;
    }
    $data = file_get_contents(WALLETS_FILE);
    return json_decode($data, true) ?: [];
}

function getUserWallets($userId) {
    $wallets = getAllWallets();
    return $wallets[$userId] ?? [];
}

function getWalletBalance($userId, $currency) {
    $wallets = getUserWallets($userId);
    return $wallets[$currency] ?? 0;
}

function initUserWallets($userId, $balances) {
    if (STORAGE_MODE === 'mysql') {
        global $db;
        foreach ($balances as $currency => $balance) {
            $stmt = $db->prepare("INSERT INTO wallets (user_id, currency, balance) VALUES (?, ?, ?)");
            $stmt->bind_param("ssd", $userId, $currency, $balance);
            $stmt->execute();
        }
    } else {
        $allWallets = getAllWallets();
        $allWallets[$userId] = $balances;
        file_put_contents(WALLETS_FILE, json_encode($allWallets, JSON_PRETTY_PRINT));
    }
}

function updateWalletBalance($userId, $currency, $newBalance) {
    if (STORAGE_MODE === 'mysql') {
        global $db;
        $stmt = $db->prepare("UPDATE wallets SET balance = ? WHERE user_id = ? AND currency = ?");
        $stmt->bind_param("dss", $newBalance, $userId, $currency);
        $stmt->execute();
    } else {
        $allWallets = getAllWallets();
        if (!isset($allWallets[$userId])) $allWallets[$userId] = [];
        $allWallets[$userId][$currency] = $newBalance;
        file_put_contents(WALLETS_FILE, json_encode($allWallets, JSON_PRETTY_PRINT));
    }
}

function getTotalBalanceINR($userId) {
    global $EXCHANGE_RATES;
    $wallets = getUserWallets($userId);
    $total = 0;
    foreach ($wallets as $code => $balance) {
        $rate = $EXCHANGE_RATES[$code]['rate'] ?? 1;
        $total += $balance / $rate;
    }
    return $total;
}

// ============================================================
// EXCHANGE FUNCTIONS
// ============================================================

function getExchangeRate($from, $to) {
    global $EXCHANGE_RATES;
    $fromRate = $EXCHANGE_RATES[$from]['rate'] ?? 0;
    $toRate   = $EXCHANGE_RATES[$to]['rate'] ?? 0;
    if ($fromRate == 0 || $toRate == 0) return 0;
    return $toRate / $fromRate;
}

function convertCurrency($amount, $from, $to) {
    $rate = getExchangeRate($from, $to);
    return [
        'converted' => round($amount * $rate, 4),
        'rate'      => $rate,
    ];
}

function executeExchange($userId, $fromCurrency, $toCurrency, $amount) {
    // Validate
    if ($fromCurrency === $toCurrency) {
        return ['success' => false, 'message' => 'Cannot exchange same currency'];
    }
    
    $fromBalance = getWalletBalance($userId, $fromCurrency);
    if ($fromBalance < $amount) {
        return ['success' => false, 'message' => 'Insufficient balance in ' . $fromCurrency . ' wallet'];
    }
    
    $conversion = convertCurrency($amount, $fromCurrency, $toCurrency);
    $convertedAmount = $conversion['converted'];
    $rate = $conversion['rate'];
    
    // Update balances
    $newFromBalance = round($fromBalance - $amount, 4);
    $toBalance = getWalletBalance($userId, $toCurrency);
    $newToBalance = round($toBalance + $convertedAmount, 4);
    
    updateWalletBalance($userId, $fromCurrency, $newFromBalance);
    updateWalletBalance($userId, $toCurrency, $newToBalance);
    
    // Log transaction
    $txn = [
        'id'            => 'TXN' . substr(time(), -8) . rand(10, 99),
        'user_id'       => $userId,
        'type'          => 'exchange',
        'from_currency' => $fromCurrency,
        'to_currency'   => $toCurrency,
        'from_amount'   => $amount,
        'to_amount'     => $convertedAmount,
        'rate'          => $rate,
        'status'        => 'completed',
        'created_at'    => date('Y-m-d H:i:s'),
    ];
    
    addTransaction($txn);
    
    return ['success' => true, 'transaction' => $txn];
}

// ============================================================
// TRANSACTION FUNCTIONS
// ============================================================

function getAllTransactions() {
    if (STORAGE_MODE === 'mysql') {
        global $db;
        $result = $db->query("SELECT * FROM transactions ORDER BY created_at DESC");
        $txns = [];
        while ($row = $result->fetch_assoc()) $txns[] = $row;
        return $txns;
    }
    $data = file_get_contents(TRANSACTIONS_FILE);
    return json_decode($data, true) ?: [];
}

function getUserTransactions($userId, $limit = null) {
    $all = getAllTransactions();
    $userTx = array_filter($all, fn($tx) => $tx['user_id'] === $userId);
    $userTx = array_values($userTx);
    // Sort by date descending
    usort($userTx, fn($a, $b) => strtotime($b['created_at']) - strtotime($a['created_at']));
    if ($limit) return array_slice($userTx, 0, $limit);
    return $userTx;
}

function addTransaction($txn) {
    if (STORAGE_MODE === 'mysql') {
        global $db;
        $stmt = $db->prepare("INSERT INTO transactions (id, user_id, type, from_currency, to_currency, from_amount, to_amount, rate, status, created_at) VALUES (?,?,?,?,?,?,?,?,?,?)");
        $stmt->bind_param("sssssdddss", $txn['id'], $txn['user_id'], $txn['type'], $txn['from_currency'], $txn['to_currency'], $txn['from_amount'], $txn['to_amount'], $txn['rate'], $txn['status'], $txn['created_at']);
        $stmt->execute();
    } else {
        $all = getAllTransactions();
        array_unshift($all, $txn);
        file_put_contents(TRANSACTIONS_FILE, json_encode($all, JSON_PRETTY_PRINT));
    }
}

function getTransactionStats($userId) {
    $transactions = getUserTransactions($userId);
    $thisMonth = array_filter($transactions, function($tx) {
        return date('Y-m', strtotime($tx['created_at'])) === date('Y-m');
    });
    return [
        'total'      => count($transactions),
        'this_month' => count($thisMonth),
        'completed'  => count(array_filter($transactions, fn($tx) => $tx['status'] === 'completed')),
        'pending'    => count(array_filter($transactions, fn($tx) => $tx['status'] === 'pending')),
        'volume'     => array_sum(array_column($transactions, 'from_amount')),
    ];
}

// ============================================================
// FORMATTING HELPERS
// ============================================================

function formatCurrency($amount, $currencyCode) {
    global $EXCHANGE_RATES;
    $info = $EXCHANGE_RATES[$currencyCode] ?? null;
    $symbol = $info ? $info['symbol'] : '';
    return $symbol . ' ' . number_format($amount, 2);
}

function formatDate($dateStr) {
    return date('d M Y', strtotime($dateStr));
}

function formatTime($dateStr) {
    return date('h:i A', strtotime($dateStr));
}

function formatRelativeTime($dateStr) {
    $now = time();
    $date = strtotime($dateStr);
    $diff = $now - $date;
    
    if ($diff < 60) return 'Just now';
    if ($diff < 3600) return floor($diff / 60) . 'm ago';
    if ($diff < 86400) return floor($diff / 3600) . 'h ago';
    if ($diff < 604800) return floor($diff / 86400) . 'd ago';
    return formatDate($dateStr);
}
?>
