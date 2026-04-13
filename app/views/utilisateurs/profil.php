<div style="display:grid;grid-template-columns:1fr 1fr;gap:18px" class="cl-layout">

  <!-- Infos du profil -->
  <div class="card" style="margin-bottom:0">
    <div class="card-head"><div class="card-title">&#128100; Mon profil</div></div>
    <div class="card-body">

      <!-- Avatar + nom -->
      <div style="display:flex;align-items:center;gap:14px;margin-bottom:20px;padding-bottom:16px;border-bottom:1px solid #F0EBE3">
        <div class="avatar" style="width:52px;height:52px;font-size:18px;
          <?= $_SESSION['user']['role']==='admin' ? 'background:#C8973A' : '' ?>">
          <?= strtoupper(substr($_SESSION['user']['prenom'],0,1).substr($_SESSION['user']['nom'],0,1)) ?>
        </div>
        <div>
          <div style="font-size:17px;font-weight:700">
            <?= htmlspecialchars($utilisateur['prenom'].' '.$utilisateur['nom']) ?>
          </div>
          <span class="badge <?= $utilisateur['role']==='admin' ? 'b-or':'b-info' ?>" style="margin-top:4px">
            <?= $utilisateur['role']==='admin' ? '&#128081; Administrateur' : '&#129534; Caissier' ?>
          </span>
        </div>
      </div>

      <!-- Détails -->
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;font-size:13px">
        <div>
          <div style="font-size:11px;color:#7A6055;text-transform:uppercase;letter-spacing:.8px">Nom</div>
          <strong><?= htmlspecialchars($utilisateur['nom']) ?></strong>
        </div>
        <div>
          <div style="font-size:11px;color:#7A6055;text-transform:uppercase;letter-spacing:.8px">Prénom</div>
          <strong><?= htmlspecialchars($utilisateur['prenom']) ?></strong>
        </div>
        <div>
          <div style="font-size:11px;color:#7A6055;text-transform:uppercase;letter-spacing:.8px">Login</div>
          <code style="background:#F0EBE3;padding:2px 8px;border-radius:4px;font-size:12px">
            <?= htmlspecialchars($utilisateur['login']) ?>
          </code>
        </div>
        <div>
          <div style="font-size:11px;color:#7A6055;text-transform:uppercase;letter-spacing:.8px">Statut</div>
          <span class="badge b-ok">&#9679; Actif</span>
        </div>
      </div>

      <?php if ($_SESSION['user']['role'] === 'admin'): ?>
      <div style="margin-top:16px;padding-top:14px;border-top:1px solid #F0EBE3">
        <a href="index.php?page=utilisateurs" class="btn btn-secondary btn-sm">
          &#128101; Gérer tous les utilisateurs
        </a>
      </div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Changer mot de passe -->
  <div class="card" style="margin-bottom:0">
    <div class="card-head"><div class="card-title">&#128274; Changer mon mot de passe</div></div>
    <div class="card-body">
      <form method="POST" action="index.php?page=utilisateurs&action=changerMdp"
            onsubmit="return validerMdp()">

        <div class="frow" style="margin-bottom:13px">
          <div class="fg">
            <label for="ancien_mdp">Mot de passe actuel *</label>
            <input type="password" id="ancien_mdp" name="ancien_mdp"
                   placeholder="Votre mot de passe actuel" required>
          </div>
        </div>

        <div class="frow" style="margin-bottom:13px">
          <div class="fg">
            <label for="nouveau_mdp">Nouveau mot de passe *</label>
            <input type="password" id="nouveau_mdp" name="nouveau_mdp"
                   placeholder="Min. 6 caractères" required>
          </div>
        </div>

        <div class="frow" style="margin-bottom:16px">
          <div class="fg">
            <label for="confirmation">Confirmer le nouveau mot de passe *</label>
            <input type="password" id="confirmation" name="confirmation"
                   placeholder="Répéter le nouveau mot de passe" required>
          </div>
        </div>

        <!-- Indicateur de force du mot de passe -->
        <div id="force-mdp" style="margin-bottom:14px;display:none">
          <div style="font-size:11px;color:#7A6055;margin-bottom:4px">Force du mot de passe :</div>
          <div style="height:5px;background:#F0EBE3;border-radius:3px;overflow:hidden">
            <div id="barre-force" style="height:100%;width:0;border-radius:3px;transition:width .3s,background .3s"></div>
          </div>
          <div id="label-force" style="font-size:11px;margin-top:3px"></div>
        </div>

        <button type="submit" class="btn btn-primary">
          &#128274; Modifier le mot de passe
        </button>
      </form>
    </div>
  </div>

</div>

<script>
// Validation côté client
function validerMdp() {
    const nouveau = document.getElementById('nouveau_mdp').value;
    const conf    = document.getElementById('confirmation').value;

    if (nouveau.length < 6) {
        alert('Le nouveau mot de passe doit contenir au moins 6 caractères.');
        return false;
    }
    if (nouveau !== conf) {
        alert('Les deux mots de passe ne correspondent pas.');
        return false;
    }
    return true;
}

// Indicateur de force du mot de passe
document.getElementById('nouveau_mdp').addEventListener('input', function() {
    const mdp    = this.value;
    const barre  = document.getElementById('barre-force');
    const label  = document.getElementById('label-force');
    const bloc   = document.getElementById('force-mdp');

    if (mdp.length === 0) { bloc.style.display = 'none'; return; }
    bloc.style.display = 'block';

    let force = 0;
    if (mdp.length >= 6)  force++;
    if (mdp.length >= 10) force++;
    if (/[A-Z]/.test(mdp)) force++;
    if (/[0-9]/.test(mdp)) force++;
    if (/[^A-Za-z0-9]/.test(mdp)) force++;

    const niveaux = [
        { pct: '20%', color: '#C0392B', texte: 'Très faible' },
        { pct: '40%', color: '#E67E22', texte: 'Faible' },
        { pct: '60%', color: '#F1C40F', texte: 'Moyen' },
        { pct: '80%', color: '#2ECC71', texte: 'Fort' },
        { pct: '100%',color: '#27AE60', texte: 'Très fort' },
    ];
    const n = niveaux[Math.min(force, 4)];
    barre.style.width      = n.pct;
    barre.style.background = n.color;
    label.textContent      = n.texte;
    label.style.color      = n.color;
});
</script>
