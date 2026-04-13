<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($titre ?? 'Terrific Coffee') ?> — Terrific Coffee</title>
  <link rel="stylesheet" href="public/css/style.css">
</head>
<body>
<div class="app-layout">

  <!-- ===== SIDEBAR ===== -->
  <?php require 'app/views/layout/sidebar.php'; ?>

  <!-- ===== CONTENU PRINCIPAL ===== -->
  <main class="main">
    <div class="topbar">
      <button class="btn-hamburger" id="btn-menu" onclick="toggleSidebar()">&#9776;</button>
      <h1 class="topbar-title"><?= htmlspecialchars($titre ?? '') ?></h1>
      <div class="topbar-right">
        <span class="topbar-user">
          <?= htmlspecialchars($_SESSION['user']['prenom'] . ' ' . $_SESSION['user']['nom']) ?>
          <span class="badge-role"><?= $_SESSION['user']['role'] ?></span>
        </span>
        <a href="index.php?page=auth&action=logout" class="btn btn-secondary btn-sm">Déconnexion</a>
      </div>
    </div>

    <?php if (!empty($_SESSION['succes'])): ?>
      <div class="alert alert-success">
        ✅ <?= htmlspecialchars($_SESSION['succes']); unset($_SESSION['succes']); ?>
      </div>
    <?php endif; ?>

    <?php if (!empty($_SESSION['erreur'])): ?>
      <div class="alert alert-danger">
        ❌ <?= htmlspecialchars($_SESSION['erreur']); unset($_SESSION['erreur']); ?>
      </div>
    <?php endif; ?>

    <div class="content">
