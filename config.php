<?php
/**
 * Global leadger platform
 * Application Configuration
 */

session_start();

// ============ App Settings ============
define('APP_NAME', 'GATE');
define('APP_DESC', 'Cross-Border Digital Currency Exchange Platform');
define('APP_VERSION', '1.0.0');
define('APP_URL', 'http://localhost/GATE-CBDC-Platform');
define('APP_ROOT', __DIR__);

// ============ Storage Mode ============
// Set to 'json' for file-based storage, 'mysql' for database
define('STORAGE_MODE', 'json');

// ============ JSON Data Paths ============
define('DATA_DIR', APP_ROOT . '/data');
define('USERS_FILE', DATA_DIR . '/users.json');
define('WALLETS_FILE', DATA_DIR . '/wallets.json');
define('TRANSACTIONS_FILE', DATA_DIR . '/transactions.json');

// ============ MySQL Config (Optional) ============
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'gate_cbdc');

// ============ Exchange Rates ============
$EXCHANGE_RATES = [
    'INR' => ['name' => 'Indian Rupee',      'symbol' => '₹',    'flag' => '🇮🇳', 'rate' => 1.0000],
    'USD' => ['name' => 'US Dollar',          'symbol' => '$',    'flag' => '🇺🇸', 'rate' => 0.01190],
    'EUR' => ['name' => 'Euro',               'symbol' => '€',    'flag' => '🇪🇺', 'rate' => 0.01095],
    'GBP' => ['name' => 'British Pound',      'symbol' => '£',    'flag' => '🇬🇧', 'rate' => 0.00945],
    'JPY' => ['name' => 'Japanese Yen',       'symbol' => '¥',    'flag' => '🇯🇵', 'rate' => 1.78000],
    'CNY' => ['name' => 'Chinese Yuan',       'symbol' => '¥',    'flag' => '🇨🇳', 'rate' => 0.08650],
    'AED' => ['name' => 'UAE Dirham',         'symbol' => 'د.إ',  'flag' => '🇦🇪', 'rate' => 0.04370],
    'AUD' => ['name' => 'Australian Dollar',  'symbol' => 'A$',   'flag' => '🇦🇺', 'rate' => 0.01830],
    'CAD' => ['name' => 'Canadian Dollar',    'symbol' => 'C$',   'flag' => '🇨🇦', 'rate' => 0.01620],
    'SGD' => ['name' => 'Singapore Dollar',   'symbol' => 'S$',   'flag' => '🇸🇬', 'rate' => 0.01600],
];

// ============ Default Wallet Balances ============
$DEFAULT_WALLETS = [
    'INR' => 500000,
    'USD' => 2500,
    'EUR' => 2000,
    'GBP' => 1500,
    'JPY' => 150000,
    'CNY' => 8000,
];

// ============ MySQL Connection (if using database) ============
$db = null;
if (STORAGE_MODE === 'mysql') {
    try {
        $db = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if ($db->connect_error) {
            die("Database connection failed: " . $db->connect_error);
        }
        $db->set_charset("utf8mb4");
    } catch (Exception $e) {
        die("Database error: " . $e->getMessage());
    }
}

// ============ Helper: Check Auth ============
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function requireAuth() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

function getCurrentUser() {
    if (!isLoggedIn()) return null;
    return [
        'id'    => $_SESSION['user_id'],
        'name'  => $_SESSION['user_name'],
        'email' => $_SESSION['user_email'],
    ];
}

// ============ Ensure Data Directory Exists ============
if (STORAGE_MODE === 'json') {
    if (!is_dir(DATA_DIR)) {
        mkdir(DATA_DIR, 0755, true);
    }
    if (!file_exists(USERS_FILE)) {
        // Create default user
        $defaultUser = [
            [
                'id'       => 'USR001',
                'name'     => 'Anil Jain',
                'email'    => 'anil@gate.com',
                'password' => password_hash('password123', PASSWORD_DEFAULT),
                'created_at' => date('Y-m-d H:i:s'),
            ]
        ];
        file_put_contents(USERS_FILE, json_encode($defaultUser, JSON_PRETTY_PRINT));
    }
    if (!file_exists(WALLETS_FILE)) {
        global $DEFAULT_WALLETS;
        $wallets = ['USR001' => $DEFAULT_WALLETS];
        file_put_contents(WALLETS_FILE, json_encode($wallets, JSON_PRETTY_PRINT));
    }
    if (!file_exists(TRANSACTIONS_FILE)) {
        $sampleTx = [
            ['id' => 'TXN001', 'user_id' => 'USR001', 'type' => 'exchange', 'from_currency' => 'INR', 'to_currency' => 'USD', 'from_amount' => 50000, 'to_amount' => 595, 'rate' => 0.0119, 'status' => 'completed', 'created_at' => date('Y-m-d H:i:s', strtotime('-1 day'))],
            ['id' => 'TXN002', 'user_id' => 'USR001', 'type' => 'exchange', 'from_currency' => 'USD', 'to_currency' => 'EUR', 'from_amount' => 200, 'to_amount' => 184, 'rate' => 0.92, 'status' => 'completed', 'created_at' => date('Y-m-d H:i:s', strtotime('-2 days'))],
            ['id' => 'TXN003', 'user_id' => 'USR001', 'type' => 'exchange', 'from_currency' => 'INR', 'to_currency' => 'GBP', 'from_amount' => 100000, 'to_amount' => 945, 'rate' => 0.00945, 'status' => 'completed', 'created_at' => date('Y-m-d H:i:s', strtotime('-3 days'))],
            ['id' => 'TXN004', 'user_id' => 'USR001', 'type' => 'exchange', 'from_currency' => 'EUR', 'to_currency' => 'JPY', 'from_amount' => 500, 'to_amount' => 81250, 'rate' => 162.5, 'status' => 'completed', 'created_at' => date('Y-m-d H:i:s', strtotime('-4 days'))],
            ['id' => 'TXN005', 'user_id' => 'USR001', 'type' => 'exchange', 'from_currency' => 'GBP', 'to_currency' => 'INR', 'from_amount' => 300, 'to_amount' => 31746, 'rate' => 105.82, 'status' => 'completed', 'created_at' => date('Y-m-d H:i:s', strtotime('-5 days'))],
            ['id' => 'TXN006', 'user_id' => 'USR001', 'type' => 'exchange', 'from_currency' => 'INR', 'to_currency' => 'CNY', 'from_amount' => 75000, 'to_amount' => 6487, 'rate' => 0.0865, 'status' => 'pending', 'created_at' => date('Y-m-d H:i:s', strtotime('-6 days'))],
            ['id' => 'TXN007', 'user_id' => 'USR001', 'type' => 'exchange', 'from_currency' => 'JPY', 'to_currency' => 'USD', 'from_amount' => 50000, 'to_amount' => 334.8, 'rate' => 0.006696, 'status' => 'completed', 'created_at' => date('Y-m-d H:i:s', strtotime('-7 days'))],
            ['id' => 'TXN008', 'user_id' => 'USR001', 'type' => 'exchange', 'from_currency' => 'USD', 'to_currency' => 'INR', 'from_amount' => 1000, 'to_amount' => 84034, 'rate' => 84.034, 'status' => 'completed', 'created_at' => date('Y-m-d H:i:s', strtotime('-8 days'))],
        ];
        file_put_contents(TRANSACTIONS_FILE, json_encode($sampleTx, JSON_PRETTY_PRINT));
    }
}
?>
