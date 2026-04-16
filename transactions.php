<?php

require_once 'config.php';
require_once 'backend/helpers.php';
requireAuth();

$user = getCurrentUser();
$transactions = getUserTransactions($user['id']);
$stats = getTransactionStats($user['id']);
$activePage = 'transactions';

// Handle CSV export
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="gate_transactions_' . date('Y-m-d') . '.csv"');
    $output = fopen('php://output', 'w');
    fputcsv($output, ['Transaction ID','Date','From','To','Amount Sent','Amount Received','Rate','Status']);
    foreach ($transactions as $tx) {
        fputcsv($output, [$tx['id'], $tx['created_at'], $tx['from_currency'], $tx['to_currency'], $tx['from_amount'], $tx['to_amount'], $tx['rate'], $tx['status']]);
    }
    fclose($output);
    exit;
}

// Filters
$filterCurrency = htmlspecialchars($_GET['currency'] ?? '');
$filterStatus   = htmlspecialchars($_GET['status'] ?? '');
$searchQuery    = htmlspecialchars($_GET['search'] ?? '');

$filtered = $transactions;
if ($filterCurrency) {
    $filtered = array_filter($filtered, fn($tx) => $tx['from_currency'] === $filterCurrency || $tx['to_currency'] === $filterCurrency);
}
if ($filterStatus) {
    $filtered = array_filter($filtered, fn($tx) => $tx['status'] === $filterStatus);
}
if ($searchQuery) {
    $q = strtolower($searchQuery);
    $filtered = array_filter($filtered, fn($tx) =>
        stripos($tx['id'], $q) !== false ||
        stripos($tx['from_currency'], $q) !== false ||
        stripos($tx['to_currency'], $q) !== false ||
        stripos((string)$tx['from_amount'], $q) !== false
    );
}
$filtered = array_values($filtered);

// Pagination
$perPage = 10;
$totalPages = max(1, ceil(count($filtered) / $perPage));
$currentPage = max(1, min($totalPages, intval($_GET['page'] ?? 1)));
$offset = ($currentPage - 1) * $perPage;
$pageItems = array_slice($filtered, $offset, $perPage);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Transactions | GATE Platform</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🌐</text></svg>">
</head>
<body>
  <div class="bg-mesh"><div class="floating-orb"></div><div class="floating-orb"></div></div>

  <div class="dashboard-layout">
    <?php include 'includes/sidebar.php'; ?>

    <main class="main-content">
      <div class="top-bar">
        <div class="top-bar-left">
          <button class="btn btn-icon btn-secondary" onclick="document.getElementById('sidebar').classList.toggle('open')" id="menuToggle">☰</button>
          <h1>Transaction History</h1>
        </div>
        <div class="top-bar-right">
          <a href="exchange.php" class="btn btn-primary btn-sm">+ New Exchange</a>
        </div>
      </div>

      <div class="page-content">
        <!-- Stats -->
        <div class="stats-grid fade-in-up" style="grid-template-columns:repeat(3,1fr);margin-bottom:2rem;">
          <div class="stat-card teal">
            <div class="stat-icon">📋</div>
            <div class="stat-label">Total Transactions</div>
            <div class="stat-value"><?php echo $stats['total']; ?></div>
          </div>
          <div class="stat-card blue">
            <div class="stat-icon">✅</div>
            <div class="stat-label">Completed</div>
            <div class="stat-value"><?php echo $stats['completed']; ?></div>
          </div>
          <div class="stat-card gold">
            <div class="stat-icon">⏳</div>
            <div class="stat-label">Pending</div>
            <div class="stat-value"><?php echo $stats['pending']; ?></div>
          </div>
        </div>

        <!-- Filters -->
        <div class="card fade-in-up" style="padding:1.2rem 1.5rem;margin-bottom:1.5rem;">
          <form method="GET" action="transactions.php" style="display:flex;gap:1rem;flex-wrap:wrap;align-items:center;">
            <div style="flex:1;min-width:200px;">
              <input type="text" name="search" class="form-input" placeholder="🔍 Search by ID, currency, or amount..." value="<?php echo $searchQuery; ?>" style="padding:0.7rem 1rem;">
            </div>
            <select name="currency" class="form-select" style="width:auto;min-width:150px;padding:0.7rem 1rem;">
              <option value="">All Currencies</option>
              <?php foreach (['INR','USD','EUR','GBP','JPY','CNY'] as $c): ?>
                <option value="<?php echo $c; ?>" <?php echo $filterCurrency===$c?'selected':''; ?>><?php echo $EXCHANGE_RATES[$c]['flag'].' '.$c; ?></option>
              <?php endforeach; ?>
            </select>
            <select name="status" class="form-select" style="width:auto;min-width:140px;padding:0.7rem 1rem;">
              <option value="">All Status</option>
              <option value="completed" <?php echo $filterStatus==='completed'?'selected':''; ?>>✅ Completed</option>
              <option value="pending" <?php echo $filterStatus==='pending'?'selected':''; ?>>⏳ Pending</option>
            </select>
            <button type="submit" class="btn btn-secondary btn-sm">🔍 Filter</button>
            <a href="transactions.php?export=csv" class="btn btn-secondary btn-sm">📥 Export CSV</a>
          </form>
        </div>

        <!-- Table -->
        <div class="dashboard-section fade-in-up">
          <?php if (empty($pageItems)): ?>
            <div class="empty-state">
              <div class="empty-icon">📋</div>
              <h3>No transactions found</h3>
              <p>Try adjusting your filters or make your first exchange.</p>
              <a href="exchange.php" class="btn btn-primary" style="margin-top:1rem;">Go to Exchange</a>
            </div>
          <?php else: ?>
            <div class="table-container" style="border:none;">
              <table class="data-table">
                <thead>
                  <tr>
                    <th>Transaction ID</th>
                    <th>Date & Time</th>
                    <th>From</th>
                    <th>To</th>
                    <th>Amount Sent</th>
                    <th>Amount Received</th>
                    <th>Rate</th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($pageItems as $tx):
                    $fromInfo = $EXCHANGE_RATES[$tx['from_currency']] ?? [];
                    $toInfo   = $EXCHANGE_RATES[$tx['to_currency']] ?? [];
                  ?>
                  <tr>
                    <td><span style="font-family:var(--font-display);font-weight:600;color:var(--accent-secondary);font-size:0.85rem;"><?php echo $tx['id']; ?></span></td>
                    <td>
                      <div style="font-weight:500;"><?php echo formatDate($tx['created_at']); ?></div>
                      <div style="font-size:0.78rem;color:var(--text-muted);"><?php echo formatTime($tx['created_at']); ?></div>
                    </td>
                    <td><div style="display:flex;align-items:center;gap:0.5rem;"><span style="font-size:1.1rem;"><?php echo $fromInfo['flag'] ?? ''; ?></span><span style="font-weight:600;"><?php echo $tx['from_currency']; ?></span></div></td>
                    <td><div style="display:flex;align-items:center;gap:0.5rem;"><span style="font-size:1.1rem;"><?php echo $toInfo['flag'] ?? ''; ?></span><span style="font-weight:600;"><?php echo $tx['to_currency']; ?></span></div></td>
                    <td style="font-family:var(--font-display);font-weight:600;color:var(--accent-pink);">-<?php echo formatCurrency($tx['from_amount'], $tx['from_currency']); ?></td>
                    <td style="font-family:var(--font-display);font-weight:600;color:var(--accent-primary);">+<?php echo formatCurrency($tx['to_amount'], $tx['to_currency']); ?></td>
                    <td style="font-size:0.85rem;color:var(--text-secondary);"><?php echo number_format($tx['rate'], 5); ?></td>
                    <td><span class="badge <?php echo $tx['status']==='completed'?'badge-success':'badge-warning'; ?>"><?php echo $tx['status']==='completed'?'✓ Completed':'⏳ Pending'; ?></span></td>
                  </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php endif; ?>
        </div>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
        <div style="display:flex;justify-content:space-between;align-items:center;margin-top:1.5rem;flex-wrap:wrap;gap:1rem;">
          <span style="font-size:0.88rem;color:var(--text-muted);">Showing <?php echo $offset+1; ?>-<?php echo min($offset+$perPage, count($filtered)); ?> of <?php echo count($filtered); ?> transactions</span>
          <div style="display:flex;gap:0.5rem;">
            <?php if ($currentPage > 1): ?>
              <a href="?page=<?php echo $currentPage-1; ?>&currency=<?php echo $filterCurrency; ?>&status=<?php echo $filterStatus; ?>&search=<?php echo $searchQuery; ?>" class="btn btn-secondary btn-sm">← Prev</a>
            <?php endif; ?>
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
              <a href="?page=<?php echo $i; ?>&currency=<?php echo $filterCurrency; ?>&status=<?php echo $filterStatus; ?>&search=<?php echo $searchQuery; ?>" class="btn <?php echo $i===$currentPage?'btn-primary':'btn-secondary'; ?> btn-sm"><?php echo $i; ?></a>
            <?php endfor; ?>
            <?php if ($currentPage < $totalPages): ?>
              <a href="?page=<?php echo $currentPage+1; ?>&currency=<?php echo $filterCurrency; ?>&status=<?php echo $filterStatus; ?>&search=<?php echo $searchQuery; ?>" class="btn btn-secondary btn-sm">Next →</a>
            <?php endif; ?>
          </div>
        </div>
        <?php endif; ?>
      </div>
    </main>
  </div>

  <script src="assets/js/app.js"></script>
</body>
</html>
