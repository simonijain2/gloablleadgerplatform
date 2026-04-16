<?php
/**
 * GATE - Landing Page
 */
require_once 'config.php';
$pageTitle = 'GATE | Cross-Border Digital Currency Exchange';
$pageDesc = 'Experience seamless CBDC transactions, digital wallet management, and real-time currency conversions.';
$isLoggedIn = isLoggedIn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="<?php echo $pageDesc; ?>">
  <title><?php echo $pageTitle; ?></title>
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🌐</text></svg>">
</head>
<body>
  <div class="bg-mesh">
    <div class="floating-orb"></div>
    <div class="floating-orb"></div>
    <div class="floating-orb"></div>
  </div>

  <!-- Navigation -->
  <nav class="navbar" id="navbar">
    <div class="container">
      <a href="index.php" class="nav-logo">
        <div class="logo-icon">G</div>
        GATE
      </a>
      <div class="nav-links" id="navLinks">
        <a href="#features">Features</a>
        <a href="#how-it-works">How It Works</a>
        <a href="#rates">Live Rates</a>
        <a href="#about">About</a>
      </div>
      <div class="nav-actions">
        <?php if ($isLoggedIn): ?>
          <a href="dashboard.php" class="btn btn-primary">Dashboard</a>
        <?php else: ?>
          <a href="login.php" class="btn btn-ghost">Login</a>
          <a href="register.php" class="btn btn-primary">Get Started</a>
        <?php endif; ?>
      </div>
      <div class="nav-mobile-toggle" onclick="document.getElementById('navLinks').classList.toggle('show')">
        <span></span><span></span><span></span>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <section class="hero" id="hero">
    <div class="container" style="display:flex;align-items:center;justify-content:space-between;position:relative;">
      <div class="hero-content fade-in-up">
        <div class="hero-eyebrow">
          <span class="dot"></span>
          Powered by CBDC Technology
        </div>
        <h1>The Future of<br><span class="text-gradient">Cross-Border</span><br>Currency Exchange</h1>
        <p>Experience seamless digital currency exchange with GATE. Convert currencies instantly, manage digital wallets, and track transactions — all powered by Central Bank Digital Currencies.</p>
        <div class="hero-actions">
          <a href="<?php echo $isLoggedIn ? 'dashboard.php' : 'register.php'; ?>" class="btn btn-primary btn-lg">
            <?php echo $isLoggedIn ? 'Go to Dashboard' : 'Start Trading Now'; ?>
            <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M8 1l7 7-7 7M1 8h14" stroke="currentColor" stroke-width="2" fill="none"/></svg>
          </a>
          <a href="#features" class="btn btn-secondary btn-lg">Explore Features</a>
        </div>
        <div style="display:flex;gap:2rem;margin-top:2.5rem;flex-wrap:wrap;">
          <div style="text-align:center;"><div style="font-family:var(--font-display);font-size:1.5rem;font-weight:700;color:var(--accent-primary);">10+</div><div style="font-size:0.8rem;color:var(--text-muted);">Currencies</div></div>
          <div style="text-align:center;"><div style="font-family:var(--font-display);font-size:1.5rem;font-weight:700;color:var(--accent-secondary);">0.1s</div><div style="font-size:0.8rem;color:var(--text-muted);">Settlement</div></div>
          <div style="text-align:center;"><div style="font-family:var(--font-display);font-size:1.5rem;font-weight:700;color:var(--accent-gold);">0%</div><div style="font-size:0.8rem;color:var(--text-muted);">Hidden Fees</div></div>
          <div style="text-align:center;"><div style="font-family:var(--font-display);font-size:1.5rem;font-weight:700;color:var(--accent-purple);">24/7</div><div style="font-size:0.8rem;color:var(--text-muted);">Availability</div></div>
        </div>
      </div>
      <div class="hero-visual">
        <div class="hero-card-floating">
          <div class="hero-exchange-card">
            <div class="card-header"><span class="card-title">Live Exchange</span><span class="live-badge"><span class="live-dot"></span> LIVE</span></div>
            <?php
            $heroPairs = [['INR','USD'],['INR','EUR'],['INR','GBP'],['INR','JPY']];
            foreach ($heroPairs as $pair):
              $rate = $EXCHANGE_RATES[$pair[1]]['rate'];
              $flag = $EXCHANGE_RATES[$pair[0]]['flag'];
            ?>
            <div class="mini-rate" <?php echo $pair[1]==='JPY'?'style="margin-bottom:0;"':''; ?>>
              <div class="currency-pair"><span class="flag"><?php echo $flag; ?></span><span class="pair-name"><?php echo $pair[0].' → '.$pair[1]; ?></span></div>
              <span class="rate-value"><?php echo number_format($rate, 5); ?></span>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Features Section -->
  <section class="section" id="features">
    <div class="container">
      <div class="section-header fade-in-up">
        <div class="section-label">— Platform Features</div>
        <h2>Revolutionizing Digital<br><span class="text-gradient">Currency Exchange</span></h2>
        <p>Built on the principles of Central Bank Digital Currencies, GATE offers a complete ecosystem for cross-border transactions.</p>
      </div>
      <div class="features-grid">
        <?php
        $features = [
          ['⚡','Instant Conversion','Experience near real-time currency conversions powered by CBDC technology. No waiting periods, no intermediaries.'],
          ['👛','Digital Wallets','Manage multiple currency wallets in one place. Track balances, view histories, and control your digital assets.'],
          ['🔒','Secure Transactions','Bank-grade security with encrypted sessions, input sanitization, and comprehensive access controls.'],
          ['📊','Live Exchange Rates','Dynamic exchange rates that reflect real-world market conditions with transparent conversion formulas.'],
          ['📋','Transaction Logs','Complete transparency with detailed transaction records including timestamps, amounts, and status tracking.'],
          ['📱','Responsive Design','Seamlessly works across all devices — desktop, tablet, and mobile with an adaptive, fluid interface.'],
        ];
        foreach ($features as $i => $f):
        ?>
        <div class="card feature-card fade-in-up fade-in-delay-<?php echo ($i % 4) + 1; ?>">
          <div class="feature-icon"><?php echo $f[0]; ?></div>
          <h3><?php echo $f[1]; ?></h3>
          <p><?php echo $f[2]; ?></p>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- How It Works -->
  <section class="section" id="how-it-works" style="background:rgba(12,18,40,0.5);">
    <div class="container">
      <div class="section-header fade-in-up">
        <div class="section-label">— How It Works</div>
        <h2>Exchange in <span class="text-gradient">Four Simple Steps</span></h2>
        <p>Getting started with cross-border CBDC exchange has never been this easy.</p>
      </div>
      <div class="steps-grid">
        <div class="step-card fade-in-up fade-in-delay-1"><div class="step-number">1</div><h3>Create Account</h3><p>Sign up and get instant access with pre-loaded demo wallets.</p></div>
        <div class="step-card fade-in-up fade-in-delay-2"><div class="step-number">2</div><h3>Fund Wallet</h3><p>Access your multi-currency digital wallets pre-loaded with CBDC currencies.</p></div>
        <div class="step-card fade-in-up fade-in-delay-3"><div class="step-number">3</div><h3>Exchange Currency</h3><p>Select currencies, enter amount, and convert instantly with transparent rates.</p></div>
        <div class="step-card fade-in-up fade-in-delay-4"><div class="step-number">4</div><h3>Track & Manage</h3><p>View transaction history, monitor balances, and manage your portfolio.</p></div>
      </div>
    </div>
  </section>

  <!-- Live Rates -->
  <section class="section" id="rates">
    <div class="container">
      <div class="section-header fade-in-up">
        <div class="section-label">— Live Rates</div>
        <h2>Real-Time <span class="text-gradient">Exchange Rates</span></h2>
        <p>Transparent rates updated dynamically across all supported CBDC currencies.</p>
      </div>
      <div class="card-glass fade-in-up" style="max-width:800px;margin:0 auto;">
        <div class="table-container" style="border:none;">
          <table class="data-table">
            <thead><tr><th>Currency</th><th>Code</th><th>Rate (vs INR)</th><th>Trend</th></tr></thead>
            <tbody>
            <?php foreach ($EXCHANGE_RATES as $code => $info):
              if ($code === 'INR') continue;
            ?>
              <tr>
                <td><div style="display:flex;align-items:center;gap:0.8rem;"><span style="font-size:1.4rem;"><?php echo $info['flag']; ?></span><span style="font-weight:600;"><?php echo $info['name']; ?></span></div></td>
                <td><span class="badge badge-info"><?php echo $code; ?></span></td>
                <td style="font-family:var(--font-display);font-weight:700;"><?php echo number_format($info['rate'], 5); ?></td>
                <td><span class="stat-change positive">↑ <?php echo number_format(rand(10,200)/100, 2); ?>%</span></td>
              </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </section>

  <!-- About CBDCs -->
  <section class="section" id="about" style="background:rgba(12,18,40,0.5);">
    <div class="container">
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:4rem;align-items:center;">
        <div class="fade-in-up">
          <div class="section-label">— About CBDCs</div>
          <h2 style="font-family:var(--font-display);font-size:2rem;font-weight:700;color:var(--text-white);margin-bottom:1.5rem;line-height:1.3;">What are Central Bank<br><span class="text-gradient">Digital Currencies?</span></h2>
          <p style="color:var(--text-secondary);line-height:1.8;margin-bottom:1.5rem;">CBDCs are digital forms of a country's fiat currency, issued and regulated by the central bank. Unlike cryptocurrencies, CBDCs are centrally controlled and backed by full faith of the issuing government.</p>
          <p style="color:var(--text-secondary);line-height:1.8;margin-bottom:2rem;">GATE simulates how these digital currencies could revolutionize cross-border payments — eliminating intermediaries, reducing fees, and enabling near-instant settlement.</p>
          <a href="register.php" class="btn btn-primary">Experience GATE Platform</a>
        </div>
        <div class="fade-in-up fade-in-delay-2">
          <div class="card" style="padding:2rem;">
            <h3 style="color:var(--text-white);margin-bottom:1.5rem;font-size:1.1rem;">Key Benefits of CBDCs</h3>
            <div style="display:flex;flex-direction:column;gap:1rem;">
              <?php
              $benefits = [
                ['🚀','Faster Settlements','Near-instant cross-border transfers','var(--accent-primary)'],
                ['💰','Lower Costs','Eliminate intermediary fees','var(--accent-secondary)'],
                ['🔍','Full Transparency','Traceable, immutable records','var(--accent-purple)'],
                ['🌍','Financial Inclusion','Accessible to everyone globally','var(--accent-gold)'],
              ];
              foreach ($benefits as $b):
              ?>
              <div style="display:flex;align-items:center;gap:1rem;padding:0.8rem;background:rgba(255,255,255,0.02);border-radius:var(--radius-md);">
                <span style="font-size:1.5rem;"><?php echo $b[0]; ?></span>
                <div><div style="font-weight:600;color:var(--text-white);font-size:0.92rem;"><?php echo $b[1]; ?></div><div style="font-size:0.82rem;color:var(--text-muted);"><?php echo $b[2]; ?></div></div>
              </div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA -->
  <section class="section cta-section">
    <div class="container">
      <div class="cta-box fade-in-up">
        <h2>Ready to Experience the <span class="text-gradient">Future of Finance?</span></h2>
        <p>Join GATE today and explore how CBDCs are transforming cross-border transactions worldwide.</p>
        <div style="display:flex;gap:1rem;justify-content:center;flex-wrap:wrap;position:relative;">
          <a href="register.php" class="btn btn-primary btn-lg">Create Free Account</a>
          <a href="login.php" class="btn btn-secondary btn-lg">Sign In</a>
        </div>
      </div>
    </div>
  </section>

  <?php include 'includes/footer.php'; ?>

  <script>
    // Intersection Observer for animations
    document.addEventListener("DOMContentLoaded", () => {
      const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) { entry.target.style.opacity = "1"; entry.target.style.transform = "translateY(0)"; }
        });
      }, { threshold: 0.1, rootMargin: "0px 0px -50px 0px" });
      document.querySelectorAll('.fade-in-up').forEach(el => {
        el.style.opacity = "0"; el.style.transform = "translateY(30px)"; el.style.transition = "opacity 0.6s ease, transform 0.6s ease";
        observer.observe(el);
      });
    });
  </script>
</body>
</html>
