<?php
$page_active = $_GET['page']   ?? 'dashboard';
$action      = $_GET['action'] ?? 'index';
$role        = $_SESSION['user']['role'] ?? 'caissier';
?>
<nav class="sidebar" id="sidebar">
  <div class="sb-logo">
    <div class="brand">&#9749; Terrific<br>Coffee</div>
    <div class="sub">Gestion des ventes</div>
    <button class="btn-close-sb" onclick="toggleSidebar()">&#10005;</button>
  </div>

  <div class="sb-user">
    <div class="avatar"><?= strtoupper(substr($_SESSION['user']['prenom'],0,1) . substr($_SESSION['user']['nom'],0,1)) ?></div>
    <div>
      <div class="sb-name"><?= htmlspecialchars($_SESSION['user']['prenom'] . ' ' . $_SESSION['user']['nom']) ?></div>
      <div class="sb-role"><?= $_SESSION['user']['role'] ?></div>
    </div>
  </div>

  <div class="sb-nav">
    <div class="nav-lbl">Principal</div>
    <a class="nav-a <?= $page_active === 'dashboard' ? 'active' : '' ?>" href="index.php?page=dashboard">
      <span class="ic">&#128202;</span> Tableau de bord
    </a>
    <a class="nav-a <?= $page_active === 'ventes' && ($_GET['action']??'') === 'nouvelle' ? 'active' : '' ?>"
       href="index.php?page=ventes&action=nouvelle">
      <span class="ic">&#129534;</span> Nouvelle vente
    </a>
    <a class="nav-a <?= $page_active === 'ventes' && ($_GET['action']??'index') === 'index' ? 'active' : '' ?>"
       href="index.php?page=ventes">
      <span class="ic">&#128176;</span> Historique ventes
    </a>

    <?php if ($role === 'admin'): ?>
    <div class="nav-lbl">Gestion</div>
    <a class="nav-a <?= $page_active === 'produits'      ? 'active' : '' ?>" href="index.php?page=produits">
      <span class="ic">&#128230;</span> Produits
    </a>
    <a class="nav-a <?= $page_active === 'clients'       ? 'active' : '' ?>" href="index.php?page=clients">
      <span class="ic">&#128101;</span> Clients
    </a>
    <a class="nav-a <?= $page_active === 'categories'    ? 'active' : '' ?>" href="index.php?page=categories">
      <span class="ic">&#127991;</span> Catégories
    </a>
    <a class="nav-a <?= $page_active === 'utilisateurs'  ? 'active' : '' ?>" href="index.php?page=utilisateurs">
      <span class="ic">&#128101;</span> Utilisateurs
    </a>
    <div class="nav-lbl">Analyse</div>
    <a class="nav-a <?= $page_active === 'rapports'      ? 'active' : '' ?>" href="index.php?page=rapports">
      <span class="ic">&#128200;</span> Rapports
    </a>
    <div class="nav-lbl">Système</div>
    <a class="nav-a <?= $page_active === 'sauvegardes'   ? 'active' : '' ?>" href="index.php?page=sauvegardes">
      <span class="ic">&#128190;</span> Sauvegardes
    </a>
    <?php else: ?>
    <div class="nav-lbl">Mon compte</div>
    <?php endif; ?>
    <a class="nav-a <?= $page_active === 'utilisateurs' && ($action==='profil'||$action==='changerMdp') ? 'active' : '' ?>"
       href="index.php?page=utilisateurs&action=profil">
      <span class="ic">&#128100;</span> Mon profil
    </a>
  </div>

  <div class="sb-foot">
    <a class="nav-a logout" href="index.php?page=auth&action=logout">
      <span class="ic">&#128682;</span> Déconnexion
    </a>
  </div>
</nav>
<div id="overlay" onclick="toggleSidebar()"></div>
