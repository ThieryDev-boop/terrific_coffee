<?php if (!empty($alertes)): ?>
<div class="alerte-bar">
  &#9888; <strong><?= count($alertes) ?> produit(s)</strong> en stock faible :
  <?= implode(', ', array_map(fn($a) => htmlspecialchars($a['nom_produit']), $alertes)) ?>
</div>
<?php endif; ?>

<div class="card-head-actions">
  <div class="search-bar">
    <span>&#128269;</span>
    <input type="text" id="searchProduit" placeholder="Rechercher un produit..."
           onkeyup="filtrerTableau('searchProduit','tableProduits')">
  </div>
  <div style="display:flex;gap:8px;flex-wrap:wrap">
    <a href="index.php?page=categories" class="btn btn-secondary btn-sm">&#127991; Catégories</a>
    <a href="index.php?page=produits&action=create" class="btn btn-primary btn-sm">+ Ajouter un produit</a>
  </div>
</div>

<div class="card">
  <div class="twrap">
    <table id="tableProduits">
      <thead>
        <tr>
          <th>Produit</th>
          <th class="hd-hide">Catégorie</th>
          <th>Prix unitaire</th>
          <th>Stock</th>
          <th class="hd-hide">Seuil</th>
          <th>Statut</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($produits as $p):
          $en_alerte = $p['quantite_stock'] <= $p['seuil_alerte'];
        ?>
        <tr <?= $en_alerte ? 'style="background:#FEF9F0"' : '' ?>>
          <td><strong><?= htmlspecialchars($p['nom_produit']) ?></strong></td>
          <td class="hd-hide">
            <span class="badge b-info"><?= htmlspecialchars($p['nom_categorie']) ?></span>
          </td>
          <td><?= number_format($p['prix_unitaire'], 0, ',', ' ') ?> F</td>
          <td <?= $en_alerte ? 'style="color:#C0392B;font-weight:700"' : '' ?>>
            <?= $p['quantite_stock'] ?>
          </td>
          <td class="hd-hide"><?= $p['seuil_alerte'] ?></td>
          <td>
            <?php if ($en_alerte): ?>
              <span class="badge b-err">&#9888; Alerte</span>
            <?php else: ?>
              <span class="badge b-ok">&#10003; OK</span>
            <?php endif; ?>
          </td>
          <td style="display:flex;gap:5px;flex-wrap:wrap">
            <a href="index.php?page=produits&action=edit&id=<?= $p['id_produit'] ?>"
               class="btn btn-secondary btn-sm">&#9998; Modifier</a>
            <a href="index.php?page=produits&action=delete&id=<?= $p['id_produit'] ?>"
               class="btn btn-danger btn-sm"
               onclick="return confirm('Supprimer ce produit ?')">&#128465;</a>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($produits)): ?>
        <tr><td colspan="7" style="text-align:center;padding:20px;color:#7A6055">Aucun produit enregistré.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
