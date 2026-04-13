<?php
// Données reçues depuis DashboardController :
// $stats_jour, $stats_mois, $ca_semaine, $top_produits, $alertes, $nb_clients, $dernieres
?>

<?php if (!empty($alertes)): ?>
<div class="alerte-bar">
  &#9888; <strong><?= count($alertes) ?> produit(s)</strong> en dessous du seuil d'alerte —
  <a href="index.php?page=produits">Voir les produits</a>
</div>
<?php endif; ?>

<!-- Statistiques -->
<div class="stats-grid">
  <div class="stat-card s-or">
    <div class="stat-lbl">Chiffre d'affaires</div>
    <div class="stat-val"><?= number_format($stats_mois['ca_mois'], 0, ',', ' ') ?></div>
    <div class="stat-sub">FCFA — ce mois</div>
    <div class="stat-ico">&#128181;</div>
  </div>
  <div class="stat-card s-vert">
    <div class="stat-lbl">Ventes du jour</div>
    <div class="stat-val"><?= $stats_jour['nb_ventes'] ?></div>
    <div class="stat-sub">CA : <?= number_format($stats_jour['ca_jour'], 0, ',', ' ') ?> F</div>
    <div class="stat-ico">&#129534;</div>
  </div>
  <div class="stat-card s-rouge">
    <div class="stat-lbl">Alertes stock</div>
    <div class="stat-val"><?= count($alertes) ?></div>
    <div class="stat-sub">Produit(s) en alerte</div>
    <div class="stat-ico">&#128230;</div>
  </div>
  <div class="stat-card s-bleu">
    <div class="stat-lbl">Clients enregistrés</div>
    <div class="stat-val"><?= $nb_clients ?></div>
    <div class="stat-sub">Total base clients</div>
    <div class="stat-ico">&#128101;</div>
  </div>
</div>

<!-- Graphique + Top produits -->
<div class="dash-mid">
  <!-- Graphique 7 jours -->
  <div class="card">
    <div class="card-head">
      <div class="card-title">Ventes — 7 derniers jours</div>
      <span class="badge b-or">FCFA</span>
    </div>
    <div class="card-body">
      <?php
      // Calcul du maximum pour l'échelle
      $max_ca = 1;
      foreach ($ca_semaine as $j) {
          if ($j['ca'] > $max_ca) $max_ca = $j['ca'];
      }
      ?>
      <div class="chart-wrap">
        <?php foreach ($ca_semaine as $j):
          $hauteur = round(($j['ca'] / $max_ca) * 100);
          $date    = date('D', strtotime($j['jour']));
        ?>
        <div class="chart-col">
          <div class="chart-bar" style="height:<?= $hauteur ?>%"></div>
          <div class="chart-val"><?= number_format($j['ca']/1000, 0) ?>k</div>
          <div class="chart-day"><?= $date ?></div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <!-- Top produits -->
  <div class="card">
    <div class="card-head"><div class="card-title">Top produits vendus</div></div>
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
        <p class="text-muted">Aucune vente enregistrée.</p>
      <?php endif; ?>
    </div>
  </div>
</div>

<!-- Dernières ventes -->
<div class="card">
  <div class="card-head">
    <div class="card-title">Dernières ventes</div>
    <a href="index.php?page=ventes" class="btn btn-secondary btn-sm">Voir tout &#8594;</a>
  </div>
  <div class="twrap">
    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>Date</th>
          <th class="hd-hide">Client</th>
          <th class="hd-hide">Caissier</th>
          <th>Montant</th>
          <th>Statut</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($dernieres as $v): ?>
        <tr>
          <td><strong>#<?= $v['id_vente'] ?></strong></td>
          <td><?= date('d/m H\hi', strtotime($v['date_vente'])) ?></td>
          <td class="hd-hide"><?= $v['client_nom'] ? htmlspecialchars($v['client_nom']) : '<em>Anonyme</em>' ?></td>
          <td class="hd-hide"><?= htmlspecialchars($v['caissier_nom']) ?></td>
          <td><strong><?= number_format($v['montant_total'], 0, ',', ' ') ?> F</strong></td>
          <td>
            <span class="badge <?= $v['statut']==='validee' ? 'b-ok' : 'b-err' ?>">
              <?= $v['statut']==='validee' ? '&#10003; Validée' : '&#10007; Annulée' ?>
            </span>
          </td>
          <td>
            <a href="index.php?page=ventes&action=detail&id=<?= $v['id_vente'] ?>"
               class="btn btn-secondary btn-sm">&#128065;</a>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($dernieres)): ?>
        <tr><td colspan="7" style="text-align:center;color:#7A6055;padding:20px">Aucune vente enregistrée.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
