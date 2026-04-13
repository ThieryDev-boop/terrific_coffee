<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Connexion — Terrific Coffee</title>
  <link rel="stylesheet" href="public/css/style.css">
</head>
<body class="login-body">

<div class="login-wrap">
  <div class="login-card">
    <div class="login-logo">
      <span class="login-cup">&#9749;</span>
      <div class="login-brand">Terrific Coffee</div>
      <div class="login-sub">Système de gestion des ventes</div>
    </div>

    <?php if (!empty($_SESSION['erreur'])): ?>
      <div class="alert alert-danger">
        &#10060; <?= htmlspecialchars($_SESSION['erreur']); unset($_SESSION['erreur']); ?>
      </div>
    <?php endif; ?>

    <form method="POST" action="index.php?page=auth&action=connexion">
      <div class="fgroup">
        <label for="login">Identifiant</label>
        <input type="text" id="login" name="login"
               placeholder="Votre login" required autofocus
               value="<?= htmlspecialchars($_POST['login'] ?? '') ?>">
      </div>
      <div class="fgroup">
        <label for="mot_de_passe">Mot de passe</label>
        <input type="password" id="mot_de_passe" name="mot_de_passe"
               placeholder="••••••••" required>
      </div>
      <button type="submit" class="btn btn-primary btn-full">
        Se connecter &#8594;
      </button>
    </form>

    <!-- <p class="login-hint">
      Logins de test : <strong>admin</strong> / <strong>rodrigue</strong> / <strong>aissatou</strong><br>
      Mot de passe : <strong>password</strong>
    </p> -->
  </div>
</div>

</body>
</html>
