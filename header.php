<?php
/**
 * GATE - Common Header Include
 * Usage: include 'includes/header.php';
 * Set $pageTitle and $pageDesc before including
 */
$pageTitle = $pageTitle ?? 'GATE Platform';
$pageDesc = $pageDesc ?? 'GATE - Cross-Border Digital Currency Exchange Platform';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="<?php echo htmlspecialchars($pageDesc); ?>">
  <title><?php echo htmlspecialchars($pageTitle); ?></title>
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🌐</text></svg>">
</head>
<body>
  <div class="bg-mesh">
    <div class="floating-orb"></div>
    <div class="floating-orb"></div>
    <div class="floating-orb"></div>
  </div>
