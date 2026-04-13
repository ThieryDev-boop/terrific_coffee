<div style="display:grid;grid-template-columns:1fr 1.6fr;gap:18px" class="cl-layout">

  <!-- Fiche client -->
  <div class="card" style="margin-bottom:0">
    <div class="card-head">
      <div class="card-title">&#128203; Fiche client</div>
      <a href="index.php?page=clients" class="btn btn-secondary btn-sm">&#8592; Retour</a>
    </div>
    <div class="card-body">
      <div style="display:flex;align-items:center;gap:14px;margin-bottom:18px">
        <div class="cav" style="width:50px;height:50px;font-size:18px">
          <?= strtoupper(substr($client['nom'],0,1).substr($client['prenom'],0,1)) ?>
        </div>
        <div>
          <div style="font-size:17px;font-weight:600"><?= htmlspecialchars($client['nom'].' '.$client['prenom']) ?></div>
          <div style="font-size:12px;color:#7A6055">Client depuis le <?= date('d/m/Y', strtotime($client['date_inscription'])) ?></div>
        </div>
      </div>

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;font-size:13px;margin-bottom:16px">
        <div><div style="color:#7A6055;font-size:11px">&#128222; Téléphone</div><strong><?= htmlspecialchars($client['telephone'] ?? '—') ?></strong></div>
        <div><div style="color:#7A6055;font-size:11px">&#128231; Email</div><strong><?= htmlspecialchars($client['email'] ?? '—') ?></strong></div>
        <div><div style="color:#7A6055;font-size:11px">&#128205; Adresse</div><strong><?= htmlspecialchars($client['adresse'] ?? '—') ?></strong></div>
        <div><div style="color:#7A6055;font-size:11px">&#128222; Inscrit le</div><strong><?= date('d/m/Y', strtotime($client['date_inscription'])) ?></strong></div>
      </div>

      <div style="display:flex;gap:8px;flex-wrap:wrap">
        <a href="index.php?page=clients&action=edit&id=<?= $client['id_client'] ?>"
           class="btn btn-secondary btn-sm">&#9998; Modifier</a>
        <a href="index.php?page=clients&action=delete&id=<?= $client['id_client'] ?>"
           class="btn btn-danger btn-sm"
           onclick="return confirm('Supprimer ce client ?')">&#128465; Supprimer</a>
      </div>
    </div>
  </div>

  <!-- Historique achats -->
  <div class="card" style="margin-bottom:0">
    <div class="card-head"><div class="card-title">&#128176; Historique des achats (<?= count($achats) ?>)</div></div>
    <div class="twrap">
      <table>
        <thead>
          <tr><th>#</th><th>Date</th><th>Caissier</th><th>Montant</th><th>Statut</th><th>Détail</th></tr>
        </thead>
        <tbody>
          <?php foreach ($achats as $a): ?>
          <tr>
            <td><strong>#<?= $a['id_vente'] ?></strong></td>
            <td><?= date('d/m/Y H\hi', strtotime($a['date_vente'])) ?></td>
            <td><?= htmlspecialchars($a['caissier_prenom'].' '.$a['caissier_nom']) ?></td>
            <td><strong><?= number_format($a['montant_total'], 0, ',', ' ') ?> F</strong></td>
            <td>
              <span class="badge <?= $a['statut']==='validee' ? 'b-ok' : 'b-err' ?>">
                <?= $a['statut']==='validee' ? '&#10003;' : '&#10007;' ?>
              </span>
            </td>
            <td>
              <a href="index.php?page=ventes&action=detail&id=<?= $a['id_vente'] ?>"
                 class="btn btn-secondary btn-sm">&#128065;</a>
            </td>
          </tr>
          <?php endforeach; ?>
          <?php if (empty($achats)): ?>
          <tr><td colspan="6" style="text-align:center;padding:20px;color:#7A6055">Aucun achat enregistré.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

</div>
