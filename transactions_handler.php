<?php
/**
 * Fetches and exports transaction data
 */

require_once __DIR__ . '/helpers.php';

if (!isLoggedIn()) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Not authenticated']);
    exit;
}

$userId = $_SESSION['user_id'];
$action = $_GET['action'] ?? 'list';

switch ($action) {
    case 'list':
        $limit = isset($_GET['limit']) ? intval($_GET['limit']) : null;
        $transactions = getUserTransactions($userId, $limit);
        $stats = getTransactionStats($userId);
        
        header('Content-Type: application/json');
        echo json_encode([
            'success'      => true,
            'transactions' => $transactions,
            'stats'        => $stats,
        ]);
        break;
        
    case 'export':
        $transactions = getUserTransactions($userId);
        
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="gate_transactions_' . date('Y-m-d') . '.csv"');
        
        $output = fopen('php://output', 'w');
        fputcsv($output, ['Transaction ID', 'Date', 'From', 'To', 'Amount Sent', 'Amount Received', 'Rate', 'Status']);
        
        foreach ($transactions as $tx) {
            fputcsv($output, [
                $tx['id'],
                $tx['created_at'],
                $tx['from_currency'],
                $tx['to_currency'],
                $tx['from_amount'],
                $tx['to_amount'],
                $tx['rate'],
                $tx['status'],
            ]);
        }
        
        fclose($output);
        break;
        
    default:
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
}
exit;
?>
