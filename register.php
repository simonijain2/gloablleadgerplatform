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
  <meta name="description" content="Create your GATE CBDC Exchange account">
  <title>Register | GATE Platform</title>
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
        <h1>Create Account</h1>
        <p class="subtitle">Join GATE and explore cross-border CBDC exchange.</p>

        <?php if ($error): ?>
          <div class="form-error" style="margin-bottom:1rem;padding:0.8rem;background:rgba(255,107,157,0.08);border-radius:var(--radius-sm);text-align:center;">
            <?php echo htmlspecialchars($error); ?>
          </div>
        <?php endif; ?>

        <form action="backend/auth.php" method="POST" id="registerForm" onsubmit="return validateForm()">
          <input type="hidden" name="action" value="register">
          <div class="form-group">
            <label class="form-label" for="regName">Full Name</label>
            <div class="form-input-icon"><span class="icon">👤</span><input type="text" name="name" id="regName" class="form-input" placeholder="Enter your full name" required autocomplete="name"></div>
          </div>
          <div class="form-group">
            <label class="form-label" for="regEmail">Email Address</label>
            <div class="form-input-icon"><span class="icon">✉</span><input type="email" name="email" id="regEmail" class="form-input" placeholder="you@example.com" required autocomplete="email"></div>
          </div>
          <div class="form-group">
            <label class="form-label" for="regPassword">Password</label>
            <div class="form-input-icon" style="position:relative;"><span class="icon">🔑</span><input type="password" name="password" id="regPassword" class="form-input" placeholder="Create a strong password" required minlength="6" autocomplete="new-password"><span class="password-toggle" onclick="togglePassword('regPassword',this)">👁</span></div>
          </div>
          <div class="form-group">
            <label class="form-label" for="regConfirm">Confirm Password</label>
            <div class="form-input-icon" style="position:relative;"><span class="icon">🔑</span><input type="password" name="confirm_password" id="regConfirm" class="form-input" placeholder="Re-enter your password" required minlength="6" autocomplete="new-password"><span class="password-toggle" onclick="togglePassword('regConfirm',this)">👁</span></div>
          </div>
          <div style="margin-bottom:var(--space-xl);">
            <label class="form-checkbox"><input type="checkbox" required> I agree to the <a href="#" style="color:var(--accent-primary);font-weight:500;">Terms of Service</a></label>
          </div>
          <div id="formError" class="form-error" style="display:none;margin-bottom:1rem;padding:0.8rem;background:rgba(255,107,157,0.08);border-radius:var(--radius-sm);text-align:center;"></div>
          <button type="submit" class="btn btn-primary btn-lg" style="width:100%;">Create Account</button>
        </form>
        <div class="form-footer" style="margin-top:1.5rem;">Already have an account? <a href="login.php">Sign in here</a></div>
      </div>
    </div>

    <div class="auth-right">
      <div class="auth-right-content">
        <div style="font-size:4rem;margin-bottom:1.5rem;">🚀</div>
        <h2>Start Your<br><span class="text-gradient">Digital Journey</span></h2>
        <p style="margin-top:1rem;">Get instant access to multi-currency wallets, real-time exchange rates, and transparent transaction tracking.</p>
        <div style="margin-top:2.5rem;text-align:left;">
          <div style="display:flex;align-items:center;gap:1rem;margin-bottom:1rem;"><span style="color:var(--accent-primary);font-size:1.2rem;">✓</span><span style="color:var(--text-secondary);">Pre-loaded demo wallets with 6 currencies</span></div>
          <div style="display:flex;align-items:center;gap:1rem;margin-bottom:1rem;"><span style="color:var(--accent-primary);font-size:1.2rem;">✓</span><span style="color:var(--text-secondary);">Instant currency exchange simulation</span></div>
          <div style="display:flex;align-items:center;gap:1rem;margin-bottom:1rem;"><span style="color:var(--accent-primary);font-size:1.2rem;">✓</span><span style="color:var(--text-secondary);">Full transaction history & tracking</span></div>
          <div style="display:flex;align-items:center;gap:1rem;"><span style="color:var(--accent-primary);font-size:1.2rem;">✓</span><span style="color:var(--text-secondary);">Completely free — no hidden charges</span></div>
        </div>
      </div>
    </div>
  </div>

  <script>
    function togglePassword(id, el) { const i=document.getElementById(id); i.type=i.type==='password'?'text':'password'; el.textContent=i.type==='password'?'👁':'🙈'; }
    function validateForm() {
      const p1 = document.getElementById('regPassword').value;
      const p2 = document.getElementById('regConfirm').value;
      if (p1 !== p2) { document.getElementById('formError').textContent='Passwords do not match!'; document.getElementById('formError').style.display='block'; return false; }
      return true;
    }
  </script>
</body>
</html>
