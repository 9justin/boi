<?php
$unread  = countUnread();
$pending = countPending();
$role    = getRole();
$cur     = basename($_SERVER['PHP_SELF']);

$menus = [];
if ($role === 'client') {
    $menus = [
        ['url'=>'catalogue.php',      'icon'=>'🍾','label'=>'Catalogue'],
        ['url'=>'mes_commandes.php',  'icon'=>'📦','label'=>'Commandes'],
        ['url'=>'messages.php',       'icon'=>'💬','label'=>'Messages','badge'=>$unread],
    ];
} elseif ($role === 'gerant') {
    $menus = [
        ['url'=>'dashboard.php',      'icon'=>'📊','label'=>'Tableau de bord'],
        ['url'=>'commandes.php',      'icon'=>'📋','label'=>'Commandes','badge'=>$pending],
        ['url'=>'chauffeurs.php',     'icon'=>'🚗','label'=>'Chauffeurs'],
        ['url'=>'gestion_boissons.php','icon'=>'🍾','label'=>'Boissons'],
        ['url'=>'utilisateurs.php',   'icon'=>'👥','label'=>'Utilisateurs'],
        ['url'=>'messages.php',       'icon'=>'💬','label'=>'Messages','badge'=>$unread],
    ];
} elseif ($role === 'comptable') {
    $menus = [
        ['url'=>'comptabilite.php',   'icon'=>'💰','label'=>'Comptabilité'],
        ['url'=>'transactions.php',   'icon'=>'💳','label'=>'Transactions'],
        ['url'=>'messages.php',       'icon'=>'💬','label'=>'Messages','badge'=>$unread],
    ];
} elseif ($role === 'chauffeur') {
    $menus = [
        ['url'=>'mes_livraisons.php', 'icon'=>'🚗','label'=>'Mes Livraisons'],
        ['url'=>'messages.php',       'icon'=>'💬','label'=>'Messages','badge'=>$unread],
    ];
}

// Bottom nav : max 5 items (mobile)
$bottomMenus = array_slice($menus, 0, 5);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1.0,viewport-fit=cover">
  <meta name="mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-capable" content="yes">
  <meta name="theme-color" content="#0f3d25">
  <title><?= htmlspecialchars($pageTitle ?? SITE_NAME) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
  <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🍾</text></svg>">
</head>
<body>
<div class="app-layout">

<!-- ─── SIDEBAR OVERLAY (mobile) ─── -->
<div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

<!-- ─── SIDEBAR (desktop fixe, mobile tiroir) ─── -->
<nav class="sidebar" id="sidebar">
  <div class="sidebar-header">
    <div class="sidebar-logo">
      <div class="logo-icon">🍾</div>
      <div>
        <div class="brand-name"><?= SITE_NAME ?></div>
        <div class="brand-sub">Livraison à domicile</div>
      </div>
    </div>
    <button class="sidebar-close-btn" onclick="closeSidebar()">✕</button>
  </div>

  <div class="user-info-box">
    <div class="user-avatar"><?= strtoupper(mb_substr(getUserNom(), 0, 2)) ?></div>
    <div>
      <div class="user-name"><?= sanitize(getUserNom()) ?></div>
      <span class="role-badge role-<?= $role ?>"><?= ucfirst($role) ?></span>
    </div>
  </div>

  <div class="sidebar-nav">
    <?php foreach ($menus as $m): ?>
      <a href="<?= $m['url'] ?>" class="nav-item <?= $cur === $m['url'] ? 'active' : '' ?>">
        <span class="nav-icon"><?= $m['icon'] ?></span>
        <span class="nav-label"><?= $m['label'] ?></span>
        <?php if (!empty($m['badge']) && $m['badge'] > 0): ?>
          <span class="nav-badge"><?= $m['badge'] ?></span>
        <?php endif; ?>
      </a>
    <?php endforeach; ?>
  </div>

  <div class="sidebar-footer">
    <a href="profile.php" class="nav-item <?= $cur === 'profile.php' ? 'active' : '' ?>">
      <span class="nav-icon">⚙️</span><span class="nav-label">Mon profil</span>
    </a>
    <a href="logout.php" class="nav-item nav-logout">
      <span class="nav-icon">🚪</span><span class="nav-label">Déconnexion</span>
    </a>
  </div>
</nav>

<!-- ─── MAIN CONTENT ─── -->
<div class="main-content">

<!-- Top bar -->
<header class="top-bar">
  <button class="hamburger" onclick="openSidebar()" aria-label="Menu">☰</button>
  <h2 class="page-title"><?= $topIcon ?? '' ?> <span><?= $topTitle ?? '' ?></span></h2>
  <div class="top-actions"><?= $topActions ?? '' ?></div>
</header>

<main class="page-content">
