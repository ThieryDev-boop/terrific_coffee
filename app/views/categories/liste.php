<div style="display:grid;grid-template-columns:1fr 1fr;gap:18px" class="cl-layout">

  <!-- Liste des catégories -->
  <div class="card" style="margin-bottom:0">
    <div class="card-head"><div class="card-title">&#127991; Catégories (<?= count($categories) ?>)</div></div>
    <div class="twrap">
      <table>
        <thead><tr><th>Nom</th><th class="hd-hide">Description</th><th>Actions</th></tr></thead>
        <tbody>
          <?php foreach ($categories as $c): ?>
          <tr>
            <td><strong><?= htmlspecialchars($c['nom_categorie']) ?></strong></td>
            <td class="hd-hide"><?= htmlspecialchars($c['description'] ?? '—') ?></td>
            <td style="display:flex;gap:5px">
              <a href="index.php?page=categories&action=delete&id=<?= $c['id_categorie'] ?>"
                 class="btn btn-danger btn-sm"
                 onclick="return confirm('Supprimer cette catégorie ?')">&#128465;</a>
            </td>
          </tr>
          <?php endforeach; ?>
          <?php if (empty($categories)): ?>
          <tr><td colspan="3" style="text-align:center;padding:20px;color:#7A6055">Aucune catégorie.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Formulaire ajout -->
  <div class="card" style="margin-bottom:0">
    <div class="card-head"><div class="card-title">&#10133; Ajouter une catégorie</div></div>
    <div class="card-body">
      <form method="POST" action="index.php?page=categories&action=store">
        <div class="frow" style="margin-bottom:13px">
          <div class="fg">
            <label>Nom de la catégorie *</label>
            <input type="text" name="nom_categorie" required placeholder="ex: Boissons chaudes">
          </div>
        </div>
        <div class="frow" style="margin-bottom:13px">
          <div class="fg">
            <label>Description</label>
            <input type="text" name="description" placeholder="Description courte...">
          </div>
        </div>
        <button type="submit" class="btn btn-primary">&#128190; Enregistrer</button>
      </form>
    </div>
  </div>

</div>
