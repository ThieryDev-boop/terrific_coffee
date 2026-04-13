<?php
$role_badge = ['admin' => 'b-or', 'caissier' => 'b-info'];
$role_label = ['admin' => '&#128081; Admin', 'caissier' => '&#129534; Caissier'];
?>

<div class="card-head-actions">
  <div style="font-size:13px;color:#7A6055">
    <strong><?= count($utilisateurs) ?></strong> utilisateur(s) enregistré(s)
  </div>
  <a href="index.php?page=utilisateurs&action=create" class="btn btn-primary btn-sm">
    + Nouvel utilisateur
  </a>
</div>

<div class="card">
  <div class="twrap">
    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>Utilisateur</th>
          <th>Login</th>
          <th>Rôle</th>
          <th class="hd-hide">Créé le</th>
          <th>Statut</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($utilisateurs as $u): ?>
        <?php $estMoi = ($u['id_user'] == $_SESSION['user']['id']); ?>
        <tr <?= !$u['actif'] ? 'style="opacity:.6"' : '' ?>>
          <td><?= $u['id_user'] ?></td>
          <td>
            <div style="display:flex;align-items:center;gap:9px">
              <div class="avatar" style="<?= $u['role']==='admin' ? 'background:#C8973A' : '' ?>">
                <?= strtoupper(substr($u['prenom'],0,1).substr($u['nom'],0,1)) ?>
              </div>
              <div>
                <div style="font-weight:600;font-size:13px">
                  <?= htmlspecialchars($u['prenom'].' '.$u['nom']) ?>
                  <?php if ($estMoi): ?>
                    <span style="font-size:10px;color:#7A6055">(vous)</span>
                  <?php endif; ?>
                </div>
              </div>
            </div>
          </td>
          <td><code style="background:#F0EBE3;padding:2px 8px;border-radius:4px;font-size:12px"><?= htmlspecialchars($u['login']) ?></code></td>
          <td>
            <span class="badge <?= $role_badge[$u['role']] ?? 'b-info' ?>">
              <?= $role_label[$u['role']] ?? $u['role'] ?>
            </span>
          </td>
          <td class="hd-hide" style="font-size:12px;color:#7A6055">
            <?= date('d/m/Y', strtotime($u['created_at'])) ?>
          </td>
          <td>
            <?php if ($u['actif']): ?>
              <span class="badge b-ok">&#9679; Actif</span>
            <?php else: ?>
              <span class="badge b-err">&#9679; Inactif</span>
            <?php endif; ?>
          </td>
          <td>
            <div style="display:flex;gap:5px;flex-wrap:wrap">
              <!-- Modifier -->
              <a href="index.php?page=utilisateurs&action=edit&id=<?= $u['id_user'] ?>"
                 class="btn btn-secondary btn-sm" title="Modifier">&#9998;</a>

              <!-- Activer / Désactiver -->
              <?php if (!$estMoi): ?>
              <a href="index.php?page=utilisateurs&action=toggleActif&id=<?= $u['id_user'] ?>"
                 class="btn btn-secondary btn-sm"
                 style="<?= $u['actif'] ? 'color:#C0392B' : 'color:#2E7D52' ?>"
                 title="<?= $u['actif'] ? 'Désactiver' : 'Activer' ?>"
                 onclick="return confirm('<?= $u['actif'] ? 'Désactiver' : 'Activer' ?> ce compte ?')">
                <?= $u['actif'] ? '&#128683;' : '&#9989;' ?>
              </a>

              <!-- Supprimer -->
              <a href="index.php?page=utilisateurs&action=delete&id=<?= $u['id_user'] ?>"
                 class="btn btn-danger btn-sm" title="Supprimer"
                 onclick="return confirm('Supprimer définitivement cet utilisateur ?')">
                &#128465;
              </a>
              <?php endif; ?>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Lien vers mon profil -->
<div style="margin-top:14px;text-align:right">
  <a href="index.php?page=utilisateurs&action=profil" class="btn btn-secondary btn-sm">
    &#128100; Mon profil &amp; mot de passe
  </a>
</div>
