<?php
$statut_badge = [
    'validee'  => 'b-ok',
    'annulee'  => 'b-err',
    'archivee' => 'b-or',
];
$statut_label = [
    'validee'  => '&#10003; Validée',
    'annulee'  => '&#10007; Annulée',
    'archivee' => '&#128193; Archivée',
];
?>

<!-- FILTRES -->
<div class="card" style="margin-bottom:16px">
  <div class="card-head"><div class="card-title">&#128269; Filtres de recherche</div></div>
  <div class="card-body">
    <form method="GET" action="index.php">
      <input type="hidden" name="page" value="ventes">
      <div class="frow f3" style="margin-bottom:12px">
        <div class="fg">
          <label>Date début</label>
          <input type="date" name="date_debut" value="<?= htmlspecialchars($filtres['date_debut']) ?>">
        </div>
        <div class="fg">
          <label>Date fin</label>
          <input type="date" name="date_fin" value="<?= htmlspecialchars($filtres['date_fin']) ?>">
        </div>
        <div class="fg">
          <label>Statut</label>
          <select name="statut">
            <option value="">Tous les statuts</option>
            <option value="validee"  <?= $filtres['statut']==='validee'  ? 'selected':'' ?>>Validée</option>
            <option value="annulee"  <?= $filtres['statut']==='annulee'  ? 'selected':'' ?>>Annulée</option>
            <option value="archivee" <?= $filtres['statut']==='archivee' ? 'selected':'' ?>>Archivée</option>
          </select>
        </div>
      </div>
      <div class="frow f3" style="margin-bottom:12px">
        <div class="fg">
          <label>Caissier</label>
          <select name="id_user">
            <option value="">Tous les caissiers</option>
            <?php foreach ($caissiers as $u): ?>
            <option value="<?= $u['id_user'] ?>"
              <?= $filtres['id_user'] == $u['id_user'] ? 'selected':'' ?>>
              <?= htmlspecialchars($u['prenom'].' '.$u['nom']) ?>
            </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="fg">
          <label>Recherche (client / N° vente)</label>
          <input type="text" name="q" placeholder="ex: Mbarga ou 1042"
                 value="<?= htmlspecialchars($filtres['q']) ?>">
        </div>
        <div class="fg" style="justify-content:flex-end">
          <label>&nbsp;</label>
          <div style="display:flex;gap:8px">
            <button type="submit" class="btn btn-primary">&#128269; Filtrer</button>
            <a href="index.php?page=ventes" class="btn btn-secondary">&#10005; Effacer</a>
          </div>
        </div>
      </div>
    </form>
  </div>
</div>

<!-- ARCHIVAGE PAR PÉRIODE (Admin) -->
<?php if (($_SESSION['user']['role'] ?? '') === 'admin'): ?>
<div class="card" style="margin-bottom:16px;border-left:4px solid #C8973A">
  <div class="card-head"><div class="card-title">&#128193; Archiver une période</div></div>
  <div class="card-body">
    <form method="POST" action="index.php?page=ventes&action=archiverPeriode"
          onsubmit="return confirm('Archiver toutes les ventes validées de cette période ?')">
      <div style="display:flex;align-items:flex-end;gap:12px;flex-wrap:wrap">
        <div class="fg"><label>Du</label><input type="date" name="date_debut" required></div>
        <div class="fg"><label>Au</label><input type="date" name="date_fin" required></div>
        <button type="submit" class="btn btn-secondary" style="border-color:#C8973A;color:#B7770D">
          &#128193; Archiver cette période
        </button>
        <a href="index.php?page=ventes&action=archives" class="btn btn-secondary">
          &#128194; Voir les archives
        </a>
      </div>
    </form>
  </div>
</div>
<?php endif; ?>

<!-- RÉSUMÉ -->
<?php
$total_affiche = 0;
foreach ($ventes as $v) {
    if ($v['statut'] === 'validee') $total_affiche += $v['montant_total'];
}
?>
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;flex-wrap:wrap;gap:8px">
  <div style="font-size:13px;color:#7A6055">
    <strong><?= count($ventes) ?></strong> vente(s) —
    CA validé : <strong><?= number_format($total_affiche, 0, ',', ' ') ?> FCFA</strong>
  </div>
  <a href="index.php?page=ventes&action=nouvelle" class="btn btn-primary btn-sm">+ Nouvelle vente</a>
</div>

<!-- TABLEAU -->
<div class="card">
  <div class="twrap">
    <table>
      <thead>
        <tr>
          <th>#</th><th>Date</th>
          <th class="hd-hide">Client</th>
          <th class="hd-hide">Caissier</th>
          <th class="hd-hide">Articles</th>
          <th>Montant</th><th>Statut</th><th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($ventes as $v): ?>
        <tr <?= $v['statut']==='archivee' ? 'style="opacity:.7"' : '' ?>>
          <td><strong>#<?= $v['id_vente'] ?></strong></td>
          <td><?= date('d/m/Y H\hi', strtotime($v['date_vente'])) ?></td>
          <td class="hd-hide">
            <?= $v['client_nom'] ? htmlspecialchars($v['client_nom']) : '<em style="color:#7A6055">Anonyme</em>' ?>
          </td>
          <td class="hd-hide"><?= htmlspecialchars($v['caissier_nom']) ?></td>
          <td class="hd-hide"><span class="badge b-info"><?= $v['nb_articles'] ?> art.</span></td>
          <td><strong><?= number_format($v['montant_total'], 0, ',', ' ') ?> F</strong></td>
          <td>
            <span class="badge <?= $statut_badge[$v['statut']] ?? 'b-info' ?>">
              <?= $statut_label[$v['statut']] ?? $v['statut'] ?>
            </span>
          </td>
          <td>
            <div style="display:flex;gap:4px;flex-wrap:wrap">
              <a href="index.php?page=ventes&action=facture&id=<?= $v['id_vente'] ?>"
                 target="_blank" class="btn btn-secondary btn-sm" title="Imprimer facture">&#128424;</a>
              <a href="index.php?page=ventes&action=detail&id=<?= $v['id_vente'] ?>"
                 class="btn btn-secondary btn-sm" title="Détail">&#128065;</a>
              <?php if ($v['statut'] === 'validee'): ?>
                <a href="index.php?page=ventes&action=annuler&id=<?= $v['id_vente'] ?>"
                   class="btn btn-danger btn-sm"
                   onclick="return confirm('Annuler cette vente ?')">&#10007;</a>
                <?php if (($_SESSION['user']['role']??'') === 'admin'): ?>
                <a href="index.php?page=ventes&action=archiver&id=<?= $v['id_vente'] ?>"
                   class="btn btn-secondary btn-sm" style="border-color:#C8973A;color:#B7770D"
                   title="Archiver" onclick="return confirm('Archiver ?')">&#128193;</a>
                <?php endif; ?>
              <?php endif; ?>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($ventes)): ?>
        <tr><td colspan="8" style="text-align:center;padding:24px;color:#7A6055">Aucune vente trouvée.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
