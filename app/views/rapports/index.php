<!-- Stats globales -->
<div class="stats-grid" style="margin-bottom:20px">
  <div class="stat-card s-or">
    <div class="stat-lbl">CA du mois</div>
    <div class="stat-val"><?= number_format($stats_mois['ca_mois'], 0, ',', ' ') ?></div>
    <div class="stat-sub">FCFA</div>
    <div class="stat-ico">&#128181;</div>
  </div>
  <div class="stat-card s-vert">
    <div class="stat-lbl">Nombre de ventes</div>
    <div class="stat-val"><?= $stats_mois['nb_ventes'] ?></div>
    <div class="stat-sub">Ce mois</div>
    <div class="stat-ico">&#129534;</div>
  </div>
  <div class="stat-card s-bleu">
    <div class="stat-lbl">Panier moyen</div>
    <div class="stat-val">
      <?= $stats_mois['nb_ventes'] > 0
          ? number_format($stats_mois['ca_mois'] / $stats_mois['nb_ventes'], 0, ',', ' ')
          : 0 ?>
    </div>
    <div class="stat-sub">FCFA / vente</div>
    <div class="stat-ico">&#128200;</div>
  </div>
  <div class="stat-card s-rouge">
    <div class="stat-lbl">Produits en alerte</div>
    <div class="stat-val"><?= count($alertes ?? []) ?></div>
    <div class="stat-sub">Stock faible</div>
    <div class="stat-ico">&#9888;</div>
  </div>
</div>

<div class="rpt-grid">
  <!-- Top produits vendus -->
  <div class="card">
    <div class="card-head">
      <div class="card-title">Top produits vendus</div>
      <span class="badge b-or">Depuis le début</span>
    </div>
    <div class="card-body">
      <?php
      $max_v = !empty($top_produits) ? $top_produits[0]['total_vendu'] : 1;
      foreach ($top_produits as $p):
          $pct = round(($p['total_vendu'] / $max_v) * 100);
      ?>
      <div class="mbar">
        <div class="mbar-lbl"><?= htmlspecialchars($p['nom_produit']) ?></div>
        <div class="mbar-track"><div class="mbar-fill" style="width:<?= $pct ?>%"></div></div>
        <div class="mbar-val"><?= $p['total_vendu'] ?> vtes</div>
      </div>
      <?php endforeach; ?>
      <?php if (empty($top_produits)): ?>
      <p style="color:#7A6055;font-size:13px">Aucune vente enregistrée.</p>
      <?php endif; ?>
    </div>
  </div>

  <!-- CA des 7 derniers jours -->
  <div class="card">
    <div class="card-head"><div class="card-title">CA — 7 derniers jours</div></div>
    <div class="card-body">
      <?php
      $max_ca = 1;
      foreach ($ca_semaine as $j) { if ($j['ca'] > $max_ca) $max_ca = $j['ca']; }
      foreach ($ca_semaine as $j):
          $pct  = round(($j['ca'] / $max_ca) * 100);
          $jour = date('D d/m', strtotime($j['jour']));
      ?>
      <div class="mbar">
        <div class="mbar-lbl"><?= $jour ?></div>
        <div class="mbar-track"><div class="mbar-fill" style="width:<?= $pct ?>%"></div></div>
        <div class="mbar-val"><?= number_format($j['ca']/1000, 1) ?>k F</div>
      </div>
      <?php endforeach; ?>
      <?php if (empty($ca_semaine)): ?>
      <p style="color:#7A6055;font-size:13px">Aucune donnée disponible.</p>
      <?php endif; ?>
    </div>
  </div>
</div>

<!-- Bouton imprimer -->
<div style="margin-top:18px;display:flex;gap:10px;flex-wrap:wrap">
  <button onclick="window.print()" class="btn btn-secondary">&#128424; Imprimer ce rapport</button>
  <a href="index.php?page=ventes" class="btn btn-primary">&#128176; Voir toutes les ventes</a>
</div>
