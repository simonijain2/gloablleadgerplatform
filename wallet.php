<?php

require_once 'config.php';
require_once 'backend/helpers.php';
requireAuth();

$user = getCurrentUser();
$activePage = 'wallet';

// Handle POST actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'add_funds') {
        $currency = htmlspecialchars(trim($_POST['currency'] ?? ''));
        $amount = floatval($_POST['amount'] ?? 0);
        if ($amount > 0 && isset($EXCHANGE_RATES[$currency])) {
            $current = getWalletBalance($user['id'], $currency);
            updateWalletBalance($user['id'], $currency, $current + $amount);
        }
        header('Location: wallet.php?msg=funds_added');
        exit;
    }
    if ($action === 'reset') {
        initUserWallets($user['id'], $DEFAULT_WALLETS);
        header('Location: wallet.php?msg=reset');
        exit;
    }
}

$wallets = getUserWallets($user['id']);
$totalINR = getTotalBalanceINR($user['id']);
$msg = $_GET['msg'] ?? '';
$colorMap = ['INR'=>'inr','USD'=>'usd','EUR'=>'eur','GBP'=>'gbp','JPY'=>'jpy','CNY'=>'cny'];
$barColors = ['INR'=>'#00d4aa','USD'=>'#00b4d8','EUR'=>'#7b61ff','GBP'=>'#f0c040','JPY'=>'#ff6b9d','CNY'=>'#ff8c42'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Wallets | GATE Platform</title>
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
          <h1>Digital Wallets</h1>
        </div>
        <div class="top-bar-right">
          <a href="exchange.php" class="btn btn-primary btn-sm">🔄 Exchange Currency</a>
        </div>
      </div>

      <div class="page-content">
        <?php if ($msg === 'funds_added'): ?>
          <div style="background:rgba(0,212,170,0.1);border:1px solid rgba(0,212,170,0.2);border-radius:var(--radius-md);padding:1rem 1.5rem;margin-bottom:1.5rem;color:var(--accent-primary);">✅ Funds added successfully!</div>
        <?php elseif ($msg === 'reset'): ?>
          <div style="background:rgba(0,180,216,0.1);border:1px solid rgba(0,180,216,0.2);border-radius:var(--radius-md);padding:1rem 1.5rem;margin-bottom:1.5rem;color:var(--accent-secondary);">🔃 Wallets reset to default values!</div>
        <?php endif; ?>

        <!-- Portfolio Summary -->
        <div class="fade-in-up" style="background:linear-gradient(135deg,rgba(0,212,170,0.06),rgba(123,97,255,0.04));border:1px solid rgba(0,212,170,0.1);border-radius:var(--radius-xl);padding:2.5rem;margin-bottom:2rem;position:relative;overflow:hidden;">
          <div style="position:absolute;top:-40%;right:-10%;width:300px;height:300px;border-radius:50%;background:rgba(0,212,170,0.04);filter:blur(60px);"></div>
          <div style="position:relative;z-index:1;">
            <div style="font-size:0.88rem;color:var(--text-secondary);margin-bottom:0.5rem;">Total Portfolio Value</div>
            <div style="font-family:var(--font-display);font-size:2.8rem;font-weight:800;color:var(--text-white);margin-bottom:0.5rem;">₹ <?php echo number_format($totalINR, 0); ?></div>
            <div style="display:flex;align-items:center;gap:1rem;flex-wrap:wrap;">
              <span class="stat-change positive" style="font-size:0.85rem;">↑ 2.4% this week</span>
              <span style="font-size:0.85rem;color:var(--text-muted);">across <?php echo count($wallets); ?> wallets</span>
            </div>
          </div>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:2rem;margin-bottom:2rem;">
          <!-- Wallet Cards -->
          <div class="fade-in-up">
            <h3 style="font-family:var(--font-display);font-size:1.15rem;font-weight:600;color:var(--text-white);margin-bottom:1.5rem;">Your Wallets</h3>
            <div style="display:flex;flex-direction:column;gap:1rem;">
              <?php foreach ($wallets as $code => $balance):
                $info = $EXCHANGE_RATES[$code] ?? [];
                $valueINR = $balance / ($info['rate'] ?? 1);
                $pct = $totalINR > 0 ? ($valueINR / $totalINR) * 100 : 0;
              ?>
              <div class="wallet-card <?php echo $colorMap[$code] ?? 'inr'; ?>" style="cursor:pointer;" onclick="window.location.href='exchange.php'">
                <div class="wallet-header">
                  <div class="wallet-currency"><span class="flag"><?php echo $info['flag'] ?? '🏦'; ?></span> <?php echo $info['name'] ?? $code; ?></div>
                  <span style="font-size:0.75rem;opacity:0.7;"><?php echo number_format($pct, 1); ?>%</span>
                </div>
                <div class="wallet-balance"><?php echo ($info['symbol'] ?? '') . ' ' . number_format($balance, 2); ?></div>
                <div class="wallet-label">≈ ₹ <?php echo number_format($valueINR, 0); ?> INR</div>
              </div>
              <?php endforeach; ?>
            </div>
          </div>

          <!-- Distribution & Actions -->
          <div class="fade-in-up fade-in-delay-2">
            <h3 style="font-family:var(--font-display);font-size:1.15rem;font-weight:600;color:var(--text-white);margin-bottom:1.5rem;">Portfolio Distribution</h3>
            <div class="card" style="padding:2rem;">
              <?php foreach ($wallets as $code => $balance):
                $info = $EXCHANGE_RATES[$code] ?? [];
                $valueINR = $balance / ($info['rate'] ?? 1);
                $pct = $totalINR > 0 ? ($valueINR / $totalINR) * 100 : 0;
                $color = $barColors[$code] ?? '#888';
              ?>
              <div style="margin-bottom:1.2rem;">
                <div style="display:flex;justify-content:space-between;margin-bottom:0.4rem;">
                  <span style="font-size:0.88rem;font-weight:600;color:var(--text-white);"><?php echo ($info['flag'] ?? '') . ' ' . $code; ?></span>
                  <span style="font-size:0.85rem;color:var(--text-secondary);"><?php echo number_format($pct, 1); ?>%</span>
                </div>
                <div style="width:100%;height:8px;background:rgba(255,255,255,0.05);border-radius:4px;overflow:hidden;">
                  <div style="width:<?php echo $pct; ?>%;height:100%;background:<?php echo $color; ?>;border-radius:4px;transition:width 0.8s ease;"></div>
                </div>
              </div>
              <?php endforeach; ?>
            </div>

            <!-- Quick Actions -->
            <div class="card" style="padding:2rem;margin-top:1.5rem;">
              <h4 style="color:var(--text-white);font-size:1rem;margin-bottom:1.2rem;">Quick Actions</h4>
              <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.8rem;">
                <a href="exchange.php" class="btn btn-secondary" style="justify-content:flex-start;gap:0.5rem;">🔄 Exchange</a>
                <form method="POST" style="margin:0;" onsubmit="return confirm('Reset all wallets to default?')">
                  <input type="hidden" name="action" value="reset">
                  <button type="submit" class="btn btn-secondary" style="width:100%;justify-content:flex-start;gap:0.5rem;">🔃 Reset Demo</button>
                </form>
                <a href="transactions.php" class="btn btn-secondary" style="justify-content:flex-start;gap:0.5rem;">📋 History</a>
                <button class="btn btn-secondary" style="justify-content:flex-start;gap:0.5rem;" onclick="document.getElementById('addFundsModal').style.display='flex'">➕ Add Funds</button>
              </div>
            </div>
          </div>
        </div>

        <!-- Wallet Table -->
        <div class="dashboard-section fade-in-up">
          <div class="section-top"><h3>Detailed Wallet Information</h3></div>
          <div class="table-container" style="border:none;">
            <table class="data-table">
              <thead><tr><th>Currency</th><th>Code</th><th>Balance</th><th>Value in INR</th><th>Portfolio %</th><th>Action</th></tr></thead>
              <tbody>
                <?php foreach ($wallets as $code => $balance):
                  $info = $EXCHANGE_RATES[$code] ?? [];
                  $valueINR = $balance / ($info['rate'] ?? 1);
                  $pct = $totalINR > 0 ? ($valueINR / $totalINR) * 100 : 0;
                ?>
                <tr>
                  <td><div style="display:flex;align-items:center;gap:0.8rem;"><span style="font-size:1.4rem;"><?php echo $info['flag'] ?? ''; ?></span><span style="font-weight:600;"><?php echo $info['name'] ?? $code; ?></span></div></td>
                  <td><span class="badge badge-info"><?php echo $code; ?></span></td>
                  <td style="font-family:var(--font-display);font-weight:700;color:var(--text-white);"><?php echo ($info['symbol'] ?? '') . ' ' . number_format($balance, 2); ?></td>
                  <td style="font-family:var(--font-display);font-weight:600;">₹ <?php echo number_format($valueINR, 0); ?></td>
                  <td>
                    <div style="display:flex;align-items:center;gap:0.5rem;">
                      <div style="width:60px;height:6px;background:rgba(255,255,255,0.05);border-radius:3px;overflow:hidden;">
                        <div style="width:<?php echo $pct; ?>%;height:100%;background:var(--accent-primary);border-radius:3px;"></div>
                      </div>
                      <span style="font-size:0.82rem;color:var(--text-secondary);"><?php echo number_format($pct, 1); ?>%</span>
                    </div>
                  </td>
                  <td><a href="exchange.php" class="btn btn-sm btn-secondary" style="font-size:0.78rem;">Exchange</a></td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </main>
  </div>

  <!-- Add Funds Modal -->
  <div id="addFundsModal" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,0.7);backdrop-filter:blur(5px);align-items:center;justify-content:center;">
    <div class="card-glass" style="width:420px;padding:2.5rem;">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.5rem;">
        <h3 style="font-size:1.15rem;color:var(--text-white);">Add Demo Funds</h3>
        <button onclick="document.getElementById('addFundsModal').style.display='none'" style="color:var(--text-muted);font-size:1.5rem;cursor:pointer;background:none;border:none;">✕</button>
      </div>
      <form method="POST" action="wallet.php">
        <input type="hidden" name="action" value="add_funds">
        <div class="form-group">
          <label class="form-label">Select Currency</label>
          <select name="currency" class="form-select">
            <?php foreach ($EXCHANGE_RATES as $code => $info): ?>
              <option value="<?php echo $code; ?>"><?php echo $info['flag'] . ' ' . $code . ' - ' . $info['name']; ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Amount</label>
          <input type="number" name="amount" class="form-input" placeholder="Enter amount" min="1" value="10000" required>
        </div>
        <button type="submit" class="btn btn-primary btn-lg" style="width:100%;">Add Funds</button>
      </form>
    </div>
  </div>

  <script src="assets/js/app.js"></script>
</body>
</html>
