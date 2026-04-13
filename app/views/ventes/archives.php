<?php
// Vue Archives — ventes archivées avec stats de la période
?>

<!-- Filtres période -->
<div class="card" style="margin-bottom:16px">
  <div class="card-head"><div class="card-title">&#128194; Archives — Filtrer par période</div></div>
  <div class="card-body">
    <form method="GET" action="index.php">
      <input type="hidden" name="page"   value="ventes">
      <input type="hidden" name="action" value="archives">
      <div style="display:flex;align-items:flex-end;gap:12px;flex-wrap:wrap">
        <div class="fg">
          <label>Du</label>
          <input type="date" name="date_debut" value="<?= htmlspecialchars($filtres['date_debut']) ?>">
        </div>
        <div class="fg">
          <label>Au</label>
          <input type="date" name="date_fin" value="<?= htmlspecialchars($filtres['date_fin']) ?>">
        </div>
        <button type="submit" class="btn btn-primary">&#128269; Filtrer</button>
        <a href="index.php?page=ventes" class="btn btn-secondary">&#8592; Retour aux ventes</a>
      </div>
    </form>
  </div>
</div>

<!-- Stats de la période -->
<div class="stats-grid" style="margin-bottom:18px">
  <div class="stat-card s-or">
    <div class="stat-lbl">CA archivé</div>
    <div class="stat-val"><?= number_format($stats['ca_total'] ?? 0, 0, ',', ' ') ?></div>
    <div class="stat-sub">FCFA sur la période</div>
    <div class="stat-ico">&#128181;</div>
  </div>
  <div class="stat-card s-bleu">
    <div class="stat-lbl">Nb ventes</div>
    <div class="stat-val"><?= $stats['nb_ventes'] ?? 0 ?></div>
    <div class="stat-sub">Ventes archivées</div>
    <div class="stat-ico">&#128194;</div>
  </div>
  <div class="stat-card s-vert">
    <div class="stat-lbl">Panier moyen</div>
    <div class="stat-val"><?= number_format($stats['panier_moyen'] ?? 0, 0, ',', ' ') ?></div>
    <div class="stat-sub">FCFA / vente</div>
    <div class="stat-ico">&#128200;</div>
  </div>
  <div class="stat-card s-rouge">
    <div class="stat-lbl">Vente max</div>
    <div class="stat-val"><?= number_format($stats['vente_max'] ?? 0, 0, ',', ' ') ?></div>
    <div class="stat-sub">FCFA</div>
    <div class="stat-ico">&#11088;</div>
  </div>
</div>

<!-- Tableau des ventes archivées -->
<div class="card">
  <div class="card-head">
    <div class="card-title">
      &#128193; Ventes archivées
      (<?= htmlspecialchars($filtres['date_debut']) ?>
      &#8594;
      <?= htmlspecialchars($filtres['date_fin']) ?>)
    </div>
    <button onclick="window.print()" class="btn btn-secondary btn-sm">&#128424; Imprimer</button>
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
          <th>Facture</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($ventes as $v): ?>
        <tr>
          <td><strong>#<?= $v['id_vente'] ?></strong></td>
          <td><?= date('d/m/Y H\hi', strtotime($v['date_vente'])) ?></td>
          <td class="hd-hide">
            <?= $v['client_nom']
                ? htmlspecialchars($v['client_nom'])
                : '<em style="color:#7A6055">Anonyme</em>' ?>
          </td>
          <td class="hd-hide"><?= htmlspecialchars($v['caissier_nom']) ?></td>
          <td><strong><?= number_format($v['montant_total'], 0, ',', ' ') ?> F</strong></td>
          <td>
            <a href="index.php?page=ventes&action=facture&id=<?= $v['id_vente'] ?>"
               target="_blank" class="btn btn-secondary btn-sm">&#128424; Facture</a>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($ventes)): ?>
        <tr>
          <td colspan="6" style="text-align:center;padding:24px;color:#7A6055">
            Aucune vente archivée sur cette période.
          </td>
        </tr>
        <?php endif; ?>
        <!-- Total -->
        <?php if (!empty($ventes)): ?>
        <tr style="background:#F0EBE3;font-weight:700">
          <td colspan="4" style="text-align:right;padding:11px 13px">TOTAL</td>
          <td><?= number_format(array_sum(array_column($ventes,'montant_total')), 0, ',', ' ') ?> FCFA</td>
          <td></td>
        </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
