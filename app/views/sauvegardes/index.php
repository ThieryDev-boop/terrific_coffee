<!-- ===== EN-TÊTE + BOUTON CRÉER ===== -->
<div class="card-head-actions" style="margin-bottom:16px">
  <div>
    <div style="font-size:13px;color:#7A6055">
      <?= count($sauvegardes) ?> sauvegarde(s) disponible(s)
    </div>
  </div>
  <form method="POST" action="index.php?page=sauvegardes&action=creer"
        onsubmit="return confirm('Créer une nouvelle sauvegarde maintenant ?')">
    <button type="submit" class="btn btn-primary">
      &#128190; Créer une sauvegarde maintenant
    </button>
  </form>
</div>

<!-- ===== LISTE DES SAUVEGARDES ===== -->
<div class="card" style="margin-bottom:20px">
  <div class="card-head"><div class="card-title">&#128194; Sauvegardes disponibles</div></div>
  <div class="twrap">
    <table>
      <thead>
        <tr>
          <th>Fichier</th>
          <th>Date de création</th>
          <th>Taille</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($sauvegardes as $s): ?>
        <tr>
          <td>
            <div style="display:flex;align-items:center;gap:8px">
              <span style="font-size:18px">&#128190;</span>
              <div>
                <div style="font-weight:600;font-size:13px">
                  <?= htmlspecialchars($s['nom']) ?>
                </div>
                <?php if (str_starts_with($s['nom'], 'restaure_')): ?>
                  <span class="badge b-or" style="margin-top:2px">restaurée</span>
                <?php endif; ?>
              </div>
            </div>
          </td>
          <td style="font-size:13px"><?= $s['date'] ?></td>
          <td>
            <span class="badge b-info"><?= $s['taille'] ?></span>
          </td>
          <td>
            <div style="display:flex;gap:6px;flex-wrap:wrap">
              <!-- Télécharger -->
              <a href="index.php?page=sauvegardes&action=telecharger&fichier=<?= urlencode($s['nom']) ?>"
                 class="btn btn-secondary btn-sm" title="Télécharger">
                &#11015; Télécharger
              </a>
              <!-- Supprimer -->
              <a href="index.php?page=sauvegardes&action=supprimer&fichier=<?= urlencode($s['nom']) ?>"
                 class="btn btn-danger btn-sm" title="Supprimer"
                 onclick="return confirm('Supprimer définitivement cette sauvegarde ?')">
                &#128465;
              </a>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($sauvegardes)): ?>
        <tr>
          <td colspan="4" style="text-align:center;padding:24px;color:#7A6055">
            Aucune sauvegarde disponible. Créez-en une maintenant.
          </td>
        </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- ===== RESTAURATION ===== -->
<div class="card" style="border-left:4px solid #C0392B">
  <div class="card-head">
    <div class="card-title" style="color:#C0392B">&#9888; Restaurer la base de données</div>
  </div>
  <div class="card-body">

    <!-- Avertissement -->
    <div style="background:#FDECEA;border:1px solid #F5A8A8;border-radius:8px;padding:12px 16px;margin-bottom:16px;font-size:13px;color:#922B21">
      <strong>&#9888; Attention !</strong> La restauration remplace toutes les données actuelles
      par celles du fichier SQL sélectionné. Cette action est <strong>irréversible</strong>.
      Créez une sauvegarde avant de restaurer.
    </div>

    <form method="POST" action="index.php?page=sauvegardes&action=restaurer"
          enctype="multipart/form-data"
          onsubmit="return confirm('ATTENTION : Toutes les données actuelles seront remplacées. Confirmer la restauration ?')">

      <div style="display:flex;align-items:flex-end;gap:12px;flex-wrap:wrap">
        <div class="fg" style="flex:1;min-width:250px">
          <label for="fichier_sql">
            Fichier SQL à restaurer *
            <span style="font-size:10px;color:#7A6055">(format .sql uniquement)</span>
          </label>
          <input type="file" id="fichier_sql" name="fichier_sql"
                 accept=".sql" required
                 style="padding:8px;cursor:pointer">
        </div>
        <button type="submit" class="btn btn-danger">
          &#9888; Restaurer
        </button>
      </div>
    </form>
  </div>
</div>

<!-- ===== CONSEILS ===== -->
<div class="card" style="margin-top:6px;border-left:4px solid #2E7D52">
  <div class="card-head"><div class="card-title" style="color:#2E7D52">&#128218; Bonnes pratiques</div></div>
  <div class="card-body">
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;font-size:13px" class="cl-layout">
      <div>
        <div style="font-weight:600;color:#2C1810;margin-bottom:6px">&#128197; Fréquence recommandée</div>
        <ul style="list-style:none;display:flex;flex-direction:column;gap:5px;color:#7A6055">
          <li>&#10003; Sauvegarde quotidienne (chaque soir)</li>
          <li>&#10003; Sauvegarde avant toute mise à jour</li>
          <li>&#10003; Sauvegarde avant une restauration</li>
          <li>&#10003; Conserver au moins 7 sauvegardes</li>
        </ul>
      </div>
      <div>
        <div style="font-weight:600;color:#2C1810;margin-bottom:6px">&#128230; Stockage externe</div>
        <ul style="list-style:none;display:flex;flex-direction:column;gap:5px;color:#7A6055">
          <li>&#10003; Téléchargez et stockez sur clé USB</li>
          <li>&#10003; Envoyez par email ou cloud</li>
          <li>&#10003; Ne gardez pas uniquement sur le serveur</li>
        </ul>
      </div>
    </div>
  </div>
</div>
