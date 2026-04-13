<?php $edition = !empty($client['id_client']); ?>
<div class="card">
  <div class="card-head">
    <div class="card-title"><?= $edition ? '&#9998; Modifier le client' : '&#10133; Nouveau client' ?></div>
    <a href="index.php?page=clients" class="btn btn-secondary btn-sm">&#8592; Retour</a>
  </div>
  <div class="card-body">
    <form method="POST" action="index.php?page=clients&action=<?= $edition ? 'update' : 'store' ?>">
      <?php if ($edition): ?>
        <input type="hidden" name="id" value="<?= $client['id_client'] ?>">
      <?php endif; ?>

      <div class="frow f2">
        <div class="fg">
          <label for="nom">Nom *</label>
          <input type="text" id="nom" name="nom" required placeholder="Mbarga"
                 value="<?= htmlspecialchars($client['nom'] ?? '') ?>">
        </div>
        <div class="fg">
          <label for="prenom">Prénom *</label>
          <input type="text" id="prenom" name="prenom" required placeholder="Jean-Paul"
                 value="<?= htmlspecialchars($client['prenom'] ?? '') ?>">
        </div>
      </div>
      <div class="frow f2">
        <div class="fg">
          <label for="telephone">Téléphone</label>
          <input type="tel" id="telephone" name="telephone" placeholder="6XX XXX XXX"
                 value="<?= htmlspecialchars($client['telephone'] ?? '') ?>">
        </div>
        <div class="fg">
          <label for="email">Email</label>
          <input type="email" id="email" name="email" placeholder="email@example.cm"
                 value="<?= htmlspecialchars($client['email'] ?? '') ?>">
        </div>
      </div>
      <div class="frow">
        <div class="fg">
          <label for="adresse">Adresse</label>
          <input type="text" id="adresse" name="adresse" placeholder="Yaoundé, quartier..."
                 value="<?= htmlspecialchars($client['adresse'] ?? '') ?>">
        </div>
      </div>

      <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:8px">
        <button type="submit" class="btn btn-primary">
          &#128190; <?= $edition ? 'Enregistrer les modifications' : 'Ajouter le client' ?>
        </button>
        <a href="index.php?page=clients" class="btn btn-secondary">Annuler</a>
      </div>
    </form>
  </div>
</div>
