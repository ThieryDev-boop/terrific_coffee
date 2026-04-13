<div class="card-head-actions">
  <div class="search-bar">
    <span>&#128269;</span>
    <input type="text" id="searchClient" placeholder="Rechercher un client..."
           onkeyup="filtrerTableau('searchClient','tableClients')">
  </div>
  <a href="index.php?page=clients&action=create" class="btn btn-primary btn-sm">+ Nouveau client</a>
</div>

<div class="card">
  <div class="twrap">
    <table id="tableClients">
      <thead>
        <tr>
          <th>Client</th>
          <th class="hd-hide">Téléphone</th>
          <th class="hd-hide">Email</th>
          <th>Achats</th>
          <th class="hd-hide">Total dépensé</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($clients as $c): ?>
        <tr>
          <td>
            <div style="display:flex;align-items:center;gap:9px">
              <div class="cav"><?= strtoupper(substr($c['nom'],0,1).substr($c['prenom'],0,1)) ?></div>
              <div>
                <div style="font-weight:500"><?= htmlspecialchars($c['nom'].' '.$c['prenom']) ?></div>
                <div style="font-size:11px;color:#7A6055">Depuis le <?= date('d/m/Y', strtotime($c['date_inscription'])) ?></div>
              </div>
            </div>
          </td>
          <td class="hd-hide"><?= htmlspecialchars($c['telephone'] ?? '—') ?></td>
          <td class="hd-hide"><?= htmlspecialchars($c['email'] ?? '—') ?></td>
          <td><strong><?= $c['nb_achats'] ?></strong></td>
          <td class="hd-hide"><strong><?= number_format($c['total_depense'], 0, ',', ' ') ?> F</strong></td>
          <td style="display:flex;gap:5px;flex-wrap:wrap">
            <a href="index.php?page=clients&action=fiche&id=<?= $c['id_client'] ?>"
               class="btn btn-secondary btn-sm">&#128065; Fiche</a>
            <a href="index.php?page=clients&action=edit&id=<?= $c['id_client'] ?>"
               class="btn btn-secondary btn-sm">&#9998;</a>
            <a href="index.php?page=clients&action=delete&id=<?= $c['id_client'] ?>"
               class="btn btn-danger btn-sm"
               onclick="return confirm('Supprimer ce client ?')">&#128465;</a>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($clients)): ?>
        <tr><td colspan="6" style="text-align:center;padding:20px;color:#7A6055">Aucun client enregistré.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
