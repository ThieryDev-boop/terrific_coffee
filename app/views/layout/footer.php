    </div><!-- /.content -->
  </main><!-- /.main -->
</div><!-- /.app-layout -->

<!-- Barre de navigation mobile (bas de page) -->
<?php
$page_active = $_GET['page'] ?? 'dashboard';
$action      = $_GET['action'] ?? 'index';
$role        = $_SESSION['user']['role'] ?? 'caissier';
?>
<nav class="bottomnav">
  <a href="index.php?page=dashboard"              class="<?= $page_active==='dashboard' ? 'active':'' ?>"><span>&#128202;</span>Accueil</a>
  <a href="index.php?page=ventes&action=nouvelle" class="<?= $page_active==='ventes' && $action==='nouvelle' ? 'active':'' ?>"><span>&#129534;</span>Vente</a>
  <?php if($role==='admin'): ?>
  <a href="index.php?page=produits"               class="<?= $page_active==='produits'  ? 'active':'' ?>"><span>&#128230;</span>Produits</a>
  <a href="index.php?page=clients"                class="<?= $page_active==='clients'   ? 'active':'' ?>"><span>&#128101;</span>Clients</a>
  <a href="index.php?page=rapports"               class="<?= $page_active==='rapports'  ? 'active':'' ?>"><span>&#128200;</span>Rapports</a>
  <?php else: ?>
  <a href="index.php?page=ventes"                 class="<?= $page_active==='ventes' && $action!=='nouvelle' ? 'active':'' ?>"><span>&#128176;</span>Historique</a>
  <?php endif; ?>
</nav>

<script src="public/js/app.js"></script>
</body>
</html>
