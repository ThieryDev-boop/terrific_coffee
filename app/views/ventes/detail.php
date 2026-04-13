<div style="display:grid;grid-template-columns:1fr 1.4fr;gap:18px" class="cl-layout">

  <!-- Résumé de la vente -->
  <div class="card" style="margin-bottom:0">
    <div class="card-head">
      <div class="card-title">&#129534; Vente #<?= $vente['id_vente'] ?></div>
      <a href="index.php?page=ventes" class="btn btn-secondary btn-sm">&#8592; Retour</a>
    </div>
    <div class="card-body">
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;font-size:13px;margin-bottom:16px">
        <div><div style="color:#7A6055;font-size:11px">&#128197; Date</div><strong><?= date('d/m/Y H\hi', strtotime($vente['date_vente'])) ?></strong></div>
        <div><div style="color:#7A6055;font-size:11px">&#128101; Client</div><strong><?= $vente['client_nom'] ? htmlspecialchars($vente['client_nom']) : 'Anonyme' ?></strong></div>
        <div><div style="color:#7A6055;font-size:11px">&#129534; Caissier</div><strong><?= htmlspecialchars($vente['caissier_nom']) ?></strong></div>
        <div><div style="color:#7A6055;font-size:11px">&#128204; Statut</div>
          <span class="badge <?= $vente['statut']==='validee'?'b-ok':'b-err' ?>">
            <?= $vente['statut']==='validee' ? '&#10003; Validée' : '&#10007; Annulée' ?>
          </span>
        </div>
      </div>

      <div style="border-top:2px solid #2C1810;padding-top:14px;display:flex;justify-content:space-between;font-size:18px;font-weight:700;color:#2C1810">
        <span>TOTAL</span>
        <span><?= number_format($vente['montant_total'], 0, ',', ' ') ?> FCFA</span>
      </div>

      <div style="margin-top:14px;display:flex;gap:8px;flex-wrap:wrap">
        <!-- Bouton Imprimer la facture -->
        <a href="index.php?page=ventes&action=facture&id=<?= $vente['id_vente'] ?>"
           target="_blank" class="btn btn-primary btn-sm">
          &#128424; Imprimer la facture
        </a>
        <?php if ($vente['statut'] === 'validee'): ?>
        <a href="index.php?page=ventes&action=annuler&id=<?= $vente['id_vente'] ?>"
           class="btn btn-danger btn-sm"
           onclick="return confirm('Annuler cette vente ? Le stock sera remis à jour.')">
          &#10007; Annuler la vente
        </a>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Détail des lignes -->
  <div class="card" style="margin-bottom:0">
    <div class="card-head"><div class="card-title">&#128230; Produits achetés</div></div>
    <div class="twrap">
      <table>
        <thead>
          <tr><th>Produit</th><th>Prix/u</th><th>Qté</th><th>Sous-total</th></tr>
        </thead>
        <tbody>
          <?php foreach ($lignes as $l): ?>
          <tr>
            <td><?= htmlspecialchars($l['nom_produit']) ?></td>
            <td><?= number_format($l['prix_unitaire'], 0, ',', ' ') ?> F</td>
            <td><?= $l['quantite'] ?></td>
            <td><strong><?= number_format($l['sous_total'], 0, ',', ' ') ?> F</strong></td>
          </tr>
          <?php endforeach; ?>
          <tr style="background:#F0EBE3">
            <td colspan="3" style="font-weight:700;text-align:right">TOTAL</td>
            <td><strong><?= number_format($vente['montant_total'], 0, ',', ' ') ?> FCFA</strong></td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>

</div>
