<?php
/**
 * Header / Navigation Component
 * Mark Bonilla Portfolio
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="<?php echo $page_description ?? 'Mark Bonilla - Designer & Developer crafting digital experiences that convert and captivate.'; ?>">
  <title><?php echo ($page_title ?? 'Home') . ' | Mark Bonilla'; ?></title>

  <!-- Preload Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

  <!-- Stylesheet -->
  <link rel="stylesheet" href="css/style.css">

  <!-- Favicon placeholder -->
  <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>M</text></svg>">
</head>
<body>

  <!-- Loading Screen -->
  <div class="loader" id="loader">
    <div class="loader-bar"></div>
  </div>

  <!-- Cursor Glow -->
  <div class="cursor-glow" id="cursorGlow"></div>

  <!-- Navigation -->
  <nav class="nav" id="navbar">
    <div class="nav-inner">
      <a href="index.php" class="nav-logo">mark<span>.</span>bonilla</a>

      <div class="nav-links" id="navLinks">
        <a href="index.php" class="<?php echo ($current_page ?? 'home') === 'home' ? 'active' : ''; ?>">Home</a>
        <a href="about.php" class="<?php echo ($current_page ?? '') === 'about' ? 'active' : ''; ?>">About</a>
        <a href="portfolio.php" class="<?php echo ($current_page ?? '') === 'portfolio' ? 'active' : ''; ?>">Portfolio</a>
        <a href="contact.php" class="nav-cta">Let's Talk</a>
      </div>

      <button class="nav-toggle" id="navToggle" aria-label="Toggle navigation">
        <span></span>
        <span></span>
        <span></span>
      </button>
    </div>
  </nav>
