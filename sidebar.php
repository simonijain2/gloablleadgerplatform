<?php
/**
 * GATE - Dashboard Sidebar Include
 * Set $activePage before including: 'dashboard', 'exchange', 'wallet', 'transactions'
 */
$activePage = $activePage ?? 'dashboard';
$user = getCurrentUser();
$userInitial = $user ? strtoupper(substr($user['name'], 0, 1)) : 'U';
?>
<aside class="sidebar" id="sidebar">
  <div class="sidebar-header">
    <a href="index.php" class="sidebar-logo">
      <div class="logo-icon">G</div>
      GATE
    </a>
  </div>
  <nav class="sidebar-nav">
    <div class="sidebar-section-label">Main</div>
    <a href="dashboard.php" class="sidebar-link <?php echo $activePage === 'dashboard' ? 'active' : ''; ?>">
      <span class="link-icon">📊</span> Dashboard
    </a>
    <a href="exchange.php" class="sidebar-link <?php echo $activePage === 'exchange' ? 'active' : ''; ?>">
      <span class="link-icon">🔄</span> Exchange
    </a>
    <a href="wallet.php" class="sidebar-link <?php echo $activePage === 'wallet' ? 'active' : ''; ?>">
      <span class="link-icon">👛</span> Wallets
    </a>
    <a href="transactions.php" class="sidebar-link <?php echo $activePage === 'transactions' ? 'active' : ''; ?>">
      <span class="link-icon">📋</span> Transactions
    </a>

    <div class="sidebar-section-label" style="margin-top:1rem;">Settings</div>
    <a href="#" class="sidebar-link">
      <span class="link-icon">⚙️</span> Settings
    </a>
    <a href="logout.php" class="sidebar-link">
      <span class="link-icon">🚪</span> Logout
    </a>
  </nav>
  <div class="sidebar-footer">
    <div class="sidebar-user">
      <div class="user-avatar"><?php echo $userInitial; ?></div>
      <div class="user-info">
        <div class="user-name"><?php echo htmlspecialchars($user['name'] ?? 'User'); ?></div>
        <div class="user-email"><?php echo htmlspecialchars($user['email'] ?? ''); ?></div>
      </div>
    </div>
  </div>
</aside>
