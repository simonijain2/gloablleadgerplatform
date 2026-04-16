<?php

require_once 'config.php';
if (isLoggedIn()) { header('Location: dashboard.php'); exit; }
$error = $_GET['error'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Login to your GATE CBDC Exchange account">
  <title>Login | GATE Platform</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🌐</text></svg>">
</head>
<body>
  <div class="bg-mesh"><div class="floating-orb"></div><div class="floating-orb"></div><div class="floating-orb"></div></div>

  <div class="auth-page">
    <div class="auth-left">
      <div class="auth-form-container fade-in-up">
        <a href="index.php" class="auth-logo">
          <div class="logo-icon" style="width:36px;height:36px;border-radius:10px;background:var(--gradient-primary);display:flex;align-items:center;justify-content:center;font-size:0.95rem;color:var(--bg-primary);font-weight:800;">G</div>
          GATE
        </a>
        <h1>Welcome back</h1>
        <p class="subtitle">Sign in to access your digital currency exchange dashboard.</p>

        <?php if ($error): ?>
          <div class="form-error" style="margin-bottom:1rem;padding:0.8rem;background:rgba(255,107,157,0.08);border-radius:var(--radius-sm);text-align:center;">
            <?php echo htmlspecialchars($error); ?>
          </div>
        <?php endif; ?>

        <form action="backend/auth.php" method="POST" id="loginForm">
          <input type="hidden" name="action" value="login">
          <div class="form-group">
            <label class="form-label" for="loginEmail">Email Address</label>
            <div class="form-input-icon">
              <span class="icon">✉</span>
              <input type="email" name="email" id="loginEmail" class="form-input" placeholder="you@example.com" required autocomplete="email">
            </div>
          </div>
          <div class="form-group">
            <label class="form-label" for="loginPassword">Password</label>
            <div class="form-input-icon" style="position:relative;">
              <span class="icon">🔑</span>
              <input type="password" name="password" id="loginPassword" class="form-input" placeholder="Enter your password" required autocomplete="current-password">
              <span class="password-toggle" onclick="togglePassword('loginPassword', this)">👁</span>
            </div>
          </div>
          <div class="form-row" style="margin-bottom:var(--space-xl);">
            <label class="form-checkbox"><input type="checkbox" checked> Remember me</label>
            <a href="#" style="font-size:0.88rem;color:var(--accent-primary);font-weight:500;">Forgot password?</a>
          </div>
          <button type="submit" class="btn btn-primary btn-lg" style="width:100%;">Sign In</button>
        </form>

        <div class="form-divider">or continue with</div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-bottom:var(--space-lg);">
          <button class="btn btn-secondary" onclick="document.getElementById('loginEmail').value='anil@gate.com';document.getElementById('loginPassword').value='password123';document.getElementById('loginForm').submit();">🎮 Demo Account</button>
          <button class="btn btn-secondary" disabled style="opacity:0.5;">🔗 SSO Login</button>
        </div>
        <div class="form-footer">Don't have an account? <a href="register.php">Create one free</a></div>
      </div>
    </div>

    <div class="auth-right">
      <div class="auth-right-content">
        <div style="font-size:4rem;margin-bottom:1.5rem;">🌐</div>
        <h2>Cross-Border<br><span class="text-gradient">Made Simple</span></h2>
        <p style="margin-top:1rem;">Exchange digital currencies across borders instantly with GATE's CBDC-powered platform.</p>
        <div style="display:flex;gap:2rem;margin-top:2.5rem;justify-content:center;">
          <div><div style="font-family:var(--font-display);font-size:1.8rem;font-weight:700;color:var(--accent-primary);">10+</div><div style="font-size:0.82rem;color:var(--text-muted);">Currencies</div></div>
          <div><div style="font-family:var(--font-display);font-size:1.8rem;font-weight:700;color:var(--accent-secondary);">50K+</div><div style="font-size:0.82rem;color:var(--text-muted);">Transactions</div></div>
          <div><div style="font-family:var(--font-display);font-size:1.8rem;font-weight:700;color:var(--accent-gold);">99.9%</div><div style="font-size:0.82rem;color:var(--text-muted);">Uptime</div></div>
        </div>
      </div>
    </div>
  </div>

  <script>
    function togglePassword(id, el) {
      const input = document.getElementById(id);
      input.type = input.type === 'password' ? 'text' : 'password';
      el.textContent = input.type === 'password' ? '👁' : '🙈';
    }
  </script>
</body>
</html>
