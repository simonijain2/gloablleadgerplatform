<?php

require_once 'config.php';
require_once 'backend/helpers.php';
requireAuth();

$user = getCurrentUser();
$wallets = getUserWallets($user['id']);
$totalINR = getTotalBalanceINR($user['id']);
$transactions = getUserTransactions($user['id'], 6);
$stats = getTransactionStats($user['id']);
$activePage = 'dashboard';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard | Global Ledger</title>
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
          <h1>Dashboard</h1>
          <span class="badge badge-success">● Live</span>
        </div>
        <div class="top-bar-right">
          <div class="search-input"><span class="search-icon">🔍</span><input type="text" placeholder="Search transactions..."></div>
          <button class="btn btn-icon btn-secondary notification-btn">🔔<span class="notif-dot"></span></button>
        </div>
      </div>

      <div class="page-content">
        <!-- Welcome Banner -->
        <div style="background:linear-gradient(135deg,rgba(0,212,170,0.08),rgba(0,180,216,0.05));border:1px solid rgba(0,212,170,0.12);border-radius:var(--radius-lg);padding:1.5rem 2rem;margin-bottom:2rem;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:1rem;">
          <div>
            <h2 style="font-family:var(--font-display);font-size:1.3rem;color:var(--text-white);margin-bottom:0.3rem;">
              Welcome back, <span class="text-gradient"><?php echo htmlspecialchars(explode(' ', $user['name'])[0]); ?></span> 👋
            </h2>
            <p style="color:var(--text-secondary);font-size:0.92rem;">Here's your financial overview for today.</p>
          </div>
          <a href="exchange.php" class="btn btn-primary">Quick Exchange →</a>
        </div>

        <!-- Stats -->
        <div class="stats-grid fade-in-up">
          <div class="stat-card teal">
            <div class="stat-icon">💰</div>
            <div class="stat-label">Total Portfolio (INR)</div>
            <div class="stat-value">₹ <?php echo number_format($totalINR, 0); ?></div>
            <div class="stat-change positive">↑ 2.4% this week</div>
          </div>
          <div class="stat-card blue">
            <div class="stat-icon">🔄</div>
            <div class="stat-label">Total Transactions</div>
            <div class="stat-value"><?php echo $stats['total']; ?></div>
            <div class="stat-change positive">↑ 12% this month</div>
          </div>
          <div class="stat-card gold">
            <div class="stat-icon">👛</div>
            <div class="stat-label">Active Wallets</div>
            <div class="stat-value"><?php echo count($wallets); ?></div>
            <div class="stat-change positive"><?php echo count($wallets); ?> currencies</div>
          </div>
          <div class="stat-card purple">
            <div class="stat-icon">📈</div>
            <div class="stat-label">Exchange Volume</div>
            <div class="stat-value">₹ <?php echo number_format($stats['volume'], 0); ?></div>
            <div class="stat-change positive">↑ 8.1% this month</div>
          </div>
        </div>

        <!-- Dashboard Grid -->
        <div class="dashboard-grid">
          <!-- Recent Transactions -->
          <div class="dashboard-section fade-in-up">
            <div class="section-top">
              <h3>Recent Transactions</h3>
              <a href="transactions.php" class="btn btn-ghost btn-sm">View All →</a>
            </div>
            <div class="section-body">
              <?php if (empty($transactions)): ?>
                <div class="empty-state"><div class="empty-icon">📋</div><h3>No transactions yet</h3><p>Start by exchanging some currency!</p></div>
              <?php else: ?>
                <?php foreach ($transactions as $tx): ?>
                <div class="transaction-item">
                  <div class="tx-icon exchange">🔄</div>
                  <div class="tx-info">
                    <div class="tx-name"><?php echo $tx['from_currency'] . ' → ' . $tx['to_currency']; ?></div>
                    <div class="tx-date"><?php echo formatRelativeTime($tx['created_at']) . ' · ' . formatTime($tx['created_at']); ?></div>
                  </div>
                  <div class="tx-amount">
                    <div class="amount debit">-<?php echo formatCurrency($tx['from_amount'], $tx['from_currency']); ?></div>
                    <div class="tx-status" style="color:var(--accent-primary);">+<?php echo formatCurrency($tx['to_amount'], $tx['to_currency']); ?></div>
                  </div>
                </div>
                <?php endforeach; ?>
              <?php endif; ?>
            </div>
          </div>

          <!-- Live Rates -->
          <div class="dashboard-section fade-in-up">
            <div class="section-top">
              <h3>Live Rates</h3>
              <span class="badge badge-success" style="font-size:0.7rem;">● LIVE</span>
            </div>
            <div class="section-body">
              <div class="rate-list">
                <?php
                $showCurrencies = ['USD','EUR','GBP','JPY','CNY','AED'];
                foreach ($showCurrencies as $code):
                  $info = $EXCHANGE_RATES[$code];
                  $trend = rand(0,1);
                ?>
                <div class="rate-item">
                  <div class="currency-info">
                    <span class="currency-flag"><?php echo $info['flag']; ?></span>
                    <div>
                      <div class="currency-name"><?php echo $code; ?></div>
                      <div class="currency-code"><?php echo $info['name']; ?></div>
                    </div>
                  </div>
                  <div class="currency-rate">
                    <div class="rate-value"><?php echo number_format($info['rate'], 5); ?></div>
                    <div class="rate-change <?php echo $trend ? 'up' : 'down'; ?>"><?php echo $trend ? '↑' : '↓'; ?> <?php echo number_format(rand(10,150)/100, 2); ?>%</div>
                  </div>
                </div>
                <?php endforeach; ?>
              </div>
            </div>
          </div>
        </div>

        <!-- Wallet Cards -->
        <div style="margin-top:2rem;">
          <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.5rem;">
            <h3 style="font-family:var(--font-display);font-size:1.2rem;font-weight:600;color:var(--text-white);">Wallet Balances</h3>
            <a href="wallet.php" class="btn btn-ghost btn-sm">Manage Wallets →</a>
          </div>
          <div class="wallet-grid fade-in-up">
            <?php
            $colorMap = ['INR'=>'inr','USD'=>'usd','EUR'=>'eur','GBP'=>'gbp','JPY'=>'jpy','CNY'=>'cny'];
            foreach ($wallets as $code => $balance):
              $info = $EXCHANGE_RATES[$code] ?? [];
            ?>
            <div class="wallet-card <?php echo $colorMap[$code] ?? 'inr'; ?>">
              <div class="wallet-header">
                <div class="wallet-currency"><span class="flag"><?php echo $info['flag'] ?? '🏦'; ?></span> <?php echo $code; ?> Wallet</div>
                <span style="font-size:0.75rem;opacity:0.6;">CBDC</span>
              </div>
              <div class="wallet-balance"><?php echo ($info['symbol'] ?? '') . ' ' . number_format($balance, 2); ?></div>
              <div class="wallet-label">Available Balance</div>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </main>
  </div>

  <script src="assets/js/app.js"></script>
</body>
</html>
