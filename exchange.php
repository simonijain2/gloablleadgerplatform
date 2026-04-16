<?php

require_once 'config.php';
require_once 'backend/helpers.php';
requireAuth();

$user = getCurrentUser();
$wallets = getUserWallets($user['id']);
$recentTx = getUserTransactions($user['id'], 4);
$activePage = 'exchange';

// Handle exchange POST
$success = $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'exchange') {
    $fromCurrency = htmlspecialchars(trim($_POST['from_currency'] ?? ''));
    $toCurrency   = htmlspecialchars(trim($_POST['to_currency'] ?? ''));
    $amount       = floatval($_POST['amount'] ?? 0);

    if ($amount <= 0) {
        $error = 'Please enter a valid amount.';
    } elseif ($fromCurrency === $toCurrency) {
        $error = 'Source and target currencies cannot be the same.';
    } elseif (!isset($EXCHANGE_RATES[$fromCurrency]) || !isset($EXCHANGE_RATES[$toCurrency])) {
        $error = 'Invalid currency selected.';
    } else {
        $result = executeExchange($user['id'], $fromCurrency, $toCurrency, $amount);
        if ($result['success']) {
            $tx = $result['transaction'];
            $success = 'Successfully converted ' . formatCurrency($tx['from_amount'], $tx['from_currency']) . ' to ' . formatCurrency($tx['to_amount'], $tx['to_currency']) . ' (ID: ' . $tx['id'] . ')';
            $wallets = getUserWallets($user['id']);
            $recentTx = getUserTransactions($user['id'], 4);
        } else {
            $error = $result['message'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Exchange | GATE Platform</title>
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
          <h1>Currency Exchange</h1>
        </div>
        <div class="top-bar-right"><span class="badge badge-success">● Rates Live</span></div>
      </div>

      <div class="page-content">
        <?php if ($success): ?>
          <div style="background:rgba(0,212,170,0.1);border:1px solid rgba(0,212,170,0.2);border-radius:var(--radius-md);padding:1rem 1.5rem;margin-bottom:1.5rem;color:var(--accent-primary);display:flex;align-items:center;gap:0.8rem;">
            <span style="font-size:1.3rem;">✅</span> <?php echo htmlspecialchars($success); ?>
          </div>
        <?php endif; ?>
        <?php if ($error): ?>
          <div style="background:rgba(255,107,157,0.1);border:1px solid rgba(255,107,157,0.2);border-radius:var(--radius-md);padding:1rem 1.5rem;margin-bottom:1.5rem;color:var(--accent-pink);display:flex;align-items:center;gap:0.8rem;">
            <span style="font-size:1.3rem;">❌</span> <?php echo htmlspecialchars($error); ?>
          </div>
        <?php endif; ?>

        <div style="display:grid;grid-template-columns:1.2fr 0.8fr;gap:2rem;align-items:start;">
          <!-- Exchange Form -->
          <div class="exchange-container fade-in-up" style="max-width:100%;">
            <div class="exchange-box">
              <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:2rem;">
                <h2 style="font-family:var(--font-display);font-size:1.3rem;font-weight:700;color:var(--text-white);">Convert Currency</h2>
                <span class="badge badge-info">CBDC Exchange</span>
              </div>

              <form method="POST" action="exchange.php" id="exchangeForm">
                <input type="hidden" name="action" value="exchange">

                <!-- From Currency -->
                <div class="currency-input-group">
                  <label>You Send</label>
                  <div class="input-row">
                    <input type="number" name="amount" id="fromAmount" placeholder="0.00" min="0.01" step="0.01" required oninput="calculateRate()">
                    <select name="from_currency" id="fromCurrency" class="currency-selector" style="appearance:auto;background:rgba(255,255,255,0.05);border:none;color:var(--text-white);padding:0.5rem;font-weight:700;font-size:0.95rem;border-radius:var(--radius-md);" onchange="calculateRate()">
                      <?php foreach ($EXCHANGE_RATES as $code => $info): ?>
                        <option value="<?php echo $code; ?>" <?php echo $code==='INR'?'selected':''; ?>><?php echo $info['flag'].' '.$code; ?></option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                  <div style="margin-top:0.5rem;font-size:0.8rem;color:var(--text-muted);">
                    Available balances:
                    <?php foreach ($wallets as $c => $b): ?>
                      <span id="bal_<?php echo $c; ?>" style="display:none;"><?php echo $b; ?></span>
                    <?php endforeach; ?>
                    <span id="availableBalance">₹ <?php echo number_format($wallets['INR'] ?? 0, 2); ?></span>
                  </div>
                </div>

                <div class="swap-btn-wrapper">
                  <button type="button" class="swap-btn" onclick="swapCurrencies()">⇅</button>
                </div>

                <!-- To Currency -->
                <div class="currency-input-group">
                  <label>You Receive (estimated)</label>
                  <div class="input-row">
                    <input type="text" id="toAmount" placeholder="0.00" readonly style="opacity:0.8;font-family:var(--font-display);font-size:1.8rem;font-weight:700;color:var(--text-white);background:transparent;">
                    <select name="to_currency" id="toCurrency" class="currency-selector" style="appearance:auto;background:rgba(255,255,255,0.05);border:none;color:var(--text-white);padding:0.5rem;font-weight:700;font-size:0.95rem;border-radius:var(--radius-md);" onchange="calculateRate()">
                      <?php foreach ($EXCHANGE_RATES as $code => $info): ?>
                        <option value="<?php echo $code; ?>" <?php echo $code==='USD'?'selected':''; ?>><?php echo $info['flag'].' '.$code; ?></option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                </div>

                <!-- Rate Info -->
                <div class="exchange-info">
                  <div class="info-item"><div class="info-label">Exchange Rate</div><div class="info-value" id="rateDisplay">1 INR = <?php echo number_format($EXCHANGE_RATES['USD']['rate'], 5); ?> USD</div></div>
                  <div class="info-item"><div class="info-label">Fee</div><div class="info-value" style="color:var(--accent-primary);">0.00 (Free)</div></div>
                  <div class="info-item"><div class="info-label">Settlement</div><div class="info-value">~ Instant</div></div>
                </div>

                <button type="submit" class="btn btn-primary btn-lg" style="width:100%;margin-top:0.5rem;">Exchange Now</button>
              </form>
            </div>
          </div>

          <!-- Right Side -->
          <div class="fade-in-up fade-in-delay-2">
            <div class="dashboard-section" style="margin-bottom:1.5rem;">
              <div class="section-top"><h3>Popular Rates</h3></div>
              <div class="section-body">
                <div class="rate-list">
                  <?php
                  $pairs = [['INR','USD'],['INR','EUR'],['INR','GBP'],['USD','JPY'],['EUR','GBP']];
                  foreach ($pairs as $p):
                    $rate = getExchangeRate($p[0], $p[1]);
                    $trend = rand(0,1);
                  ?>
                  <div class="rate-item">
                    <div class="currency-info">
                      <span class="currency-flag"><?php echo $EXCHANGE_RATES[$p[0]]['flag']; ?></span>
                      <div><div class="currency-name"><?php echo $p[0].'/'.$p[1]; ?></div></div>
                    </div>
                    <div class="currency-rate">
                      <div class="rate-value"><?php echo number_format($rate, 5); ?></div>
                      <div class="rate-change <?php echo $trend?'up':'down'; ?>"><?php echo $trend?'↑':'↓'; ?> <?php echo number_format(rand(10,100)/100, 2); ?>%</div>
                    </div>
                  </div>
                  <?php endforeach; ?>
                </div>
              </div>
            </div>

            <div class="dashboard-section">
              <div class="section-top"><h3>Recent Exchanges</h3></div>
              <div class="section-body">
                <?php if (empty($recentTx)): ?>
                  <div class="empty-state" style="padding:1.5rem;"><p style="color:var(--text-muted);">No exchanges yet</p></div>
                <?php else: ?>
                  <?php foreach ($recentTx as $tx): ?>
                  <div class="transaction-item">
                    <div class="tx-icon exchange">🔄</div>
                    <div class="tx-info">
                      <div class="tx-name"><?php echo $tx['from_currency'].' → '.$tx['to_currency']; ?></div>
                      <div class="tx-date"><?php echo formatRelativeTime($tx['created_at']); ?></div>
                    </div>
                    <div class="tx-amount"><div class="amount debit">-<?php echo formatCurrency($tx['from_amount'], $tx['from_currency']); ?></div></div>
                  </div>
                  <?php endforeach; ?>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </div>
      </div>
    </main>
  </div>

  <script src="assets/js/app.js"></script>
  <script>
    // Exchange rates from PHP
    const rates = <?php echo json_encode(array_map(fn($r) => $r['rate'], $EXCHANGE_RATES)); ?>;
    const symbols = <?php echo json_encode(array_map(fn($r) => $r['symbol'], $EXCHANGE_RATES)); ?>;

    function calculateRate() {
      const from = document.getElementById('fromCurrency').value;
      const to = document.getElementById('toCurrency').value;
      const amount = parseFloat(document.getElementById('fromAmount').value) || 0;
      const rate = (rates[to] || 0) / (rates[from] || 1);
      document.getElementById('rateDisplay').textContent = '1 ' + from + ' = ' + rate.toFixed(5) + ' ' + to;
      document.getElementById('toAmount').value = amount > 0 ? (amount * rate).toFixed(4) : '';

      // Update available balance
      const balEl = document.getElementById('bal_' + from);
      if (balEl) {
        document.getElementById('availableBalance').textContent = (symbols[from]||'') + ' ' + parseFloat(balEl.textContent).toLocaleString(undefined,{minimumFractionDigits:2});
      }
    }

    function swapCurrencies() {
      const f = document.getElementById('fromCurrency');
      const t = document.getElementById('toCurrency');
      [f.value, t.value] = [t.value, f.value];
      calculateRate();
    }
  </script>
</body>
</html>
