<?php $edition = !empty($utilisateur['id_user']); ?>

<div class="card" style="max-width:600px">
  <div class="card-head">
    <div class="card-title">
      <?= $edition ? '&#9998; Modifier l\'utilisateur' : '&#10133; Nouvel utilisateur' ?>
    </div>
    <a href="index.php?page=utilisateurs" class="btn btn-secondary btn-sm">&#8592; Retour</a>
  </div>
  <div class="card-body">
    <form method="POST"
          action="index.php?page=utilisateurs&action=<?= $edition ? 'update' : 'store' ?>">

      <?php if ($edition): ?>
        <input type="hidden" name="id" value="<?= $utilisateur['id_user'] ?>">
      <?php endif; ?>

      <!-- Nom / Prénom -->
      <div class="frow f2" style="margin-bottom:14px">
        <div class="fg">
          <label for="nom">Nom *</label>
          <input type="text" id="nom" name="nom" required placeholder="Kamga"
                 value="<?= htmlspecialchars($utilisateur['nom'] ?? '') ?>">
        </div>
        <div class="fg">
          <label for="prenom">Prénom *</label>
          <input type="text" id="prenom" name="prenom" required placeholder="Rodrigue"
                 value="<?= htmlspecialchars($utilisateur['prenom'] ?? '') ?>">
        </div>
      </div>

      <!-- Login / Rôle -->
      <div class="frow f2" style="margin-bottom:14px">
        <div class="fg">
          <label for="login">Login * <span style="font-size:10px;color:#7A6055">(identifiant de connexion)</span></label>
          <input type="text" id="login" name="login" required placeholder="rodrigue"
                 value="<?= htmlspecialchars($utilisateur['login'] ?? '') ?>"
                 autocomplete="off">
        </div>
        <div class="fg">
          <label for="role">Rôle *</label>
          <select id="role" name="role">
            <option value="caissier" <?= ($utilisateur['role'] ?? 'caissier')==='caissier' ? 'selected':'' ?>>
              Caissier
            </option>
            <option value="admin" <?= ($utilisateur['role'] ?? '')==='admin' ? 'selected':'' ?>>
              Administrateur
            </option>
          </select>
        </div>
      </div>

      <!-- Mot de passe -->
      <div class="frow f2" style="margin-bottom:6px">
        <div class="fg">
          <label for="mot_de_passe">
            Mot de passe <?= $edition ? '<span style="font-size:10px;color:#7A6055">(laisser vide = inchangé)</span>' : '*' ?>
          </label>
          <input type="password" id="mot_de_passe" name="mot_de_passe"
                 placeholder="<?= $edition ? 'Laisser vide pour ne pas changer' : 'Min. 6 caractères' ?>"
                 autocomplete="new-password"
                 <?= !$edition ? 'required' : '' ?>>
        </div>
        <div class="fg">
          <label for="confirmation">Confirmer le mot de passe</label>
          <input type="password" id="confirmation" name="confirmation"
                 placeholder="Répéter le mot de passe">
        </div>
      </div>

      <!-- Message aide -->
      <p style="font-size:12px;color:#7A6055;margin-bottom:16px">
        &#128274; Le mot de passe doit contenir au moins 6 caractères.
      </p>

      <div style="display:flex;gap:10px;flex-wrap:wrap">
        <button type="submit" class="btn btn-primary"
                onclick="return validerFormulaire()">
          &#128190; <?= $edition ? 'Enregistrer les modifications' : 'Créer l\'utilisateur' ?>
        </button>
        <a href="index.php?page=utilisateurs" class="btn btn-secondary">Annuler</a>
      </div>
    </form>
  </div>
</div>

<script>
function validerFormulaire() {
    const mdp  = document.getElementById('mot_de_passe').value;
    const conf = document.getElementById('confirmation').value;

    if (mdp && mdp.length < 6) {
        alert('Le mot de passe doit contenir au moins 6 caractères.');
        return false;
    }
    if (mdp && mdp !== conf) {
        alert('Les deux mots de passe ne correspondent pas.');
        return false;
    }
    return true;
}
</script>
