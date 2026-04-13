<?php
$edition = !empty($produit['id_produit']);
?>
<div class="card">
  <div class="card-head">
    <div class="card-title"><?= $edition ? '&#9998; Modifier le produit' : '&#10133; Nouveau produit' ?></div>
    <a href="index.php?page=produits" class="btn btn-secondary btn-sm">&#8592; Retour</a>
  </div>
  <div class="card-body">
    <form method="POST" action="index.php?page=produits&action=<?= $edition ? 'update' : 'store' ?>">
      <?php if ($edition): ?>
        <input type="hidden" name="id" value="<?= $produit['id_produit'] ?>">
      <?php endif; ?>

      <div class="frow f3">
        <div class="fg">
          <label for="nom_produit">Nom du produit *</label>
          <input type="text" id="nom_produit" name="nom_produit" required
                 placeholder="ex: Café Mocha"
                 value="<?= htmlspecialchars($produit['nom_produit'] ?? '') ?>">
        </div>
        <div class="fg">
          <label for="id_categorie">Catégorie *</label>
          <select id="id_categorie" name="id_categorie" required>
            <option value="">-- Choisir --</option>
            <?php foreach ($categories as $cat): ?>
            <option value="<?= $cat['id_categorie'] ?>"
              <?= ($produit['id_categorie'] ?? '') == $cat['id_categorie'] ? 'selected' : '' ?>>
              <?= htmlspecialchars($cat['nom_categorie']) ?>
            </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="fg">
          <label for="prix_unitaire">Prix unitaire (FCFA) *</label>
          <input type="number" id="prix_unitaire" name="prix_unitaire"
                 min="1" step="1" required
                 placeholder="500"
                 value="<?= $produit['prix_unitaire'] ?? '' ?>">
        </div>
      </div>

      <div class="frow f3">
        <div class="fg">
          <label for="quantite_stock">Quantité en stock *</label>
          <input type="number" id="quantite_stock" name="quantite_stock"
                 min="0" required placeholder="0"
                 value="<?= $produit['quantite_stock'] ?? 0 ?>">
        </div>
        <div class="fg">
          <label for="seuil_alerte">Seuil d'alerte *</label>
          <input type="number" id="seuil_alerte" name="seuil_alerte"
                 min="1" required placeholder="5"
                 value="<?= $produit['seuil_alerte'] ?? 5 ?>">
        </div>
        <div class="fg">
          <label for="description">Description</label>
          <input type="text" id="description" name="description"
                 placeholder="Description courte..."
                 value="<?= htmlspecialchars($produit['description'] ?? '') ?>">
        </div>
      </div>

      <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:8px">
        <button type="submit" class="btn btn-primary">
          &#128190; <?= $edition ? 'Enregistrer les modifications' : 'Ajouter le produit' ?>
        </button>
        <a href="index.php?page=produits" class="btn btn-secondary">Annuler</a>
      </div>
    </form>
  </div>
</div>
