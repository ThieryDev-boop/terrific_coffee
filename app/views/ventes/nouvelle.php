<!-- Sélection client -->
<div style="display:flex;align-items:center;gap:10px;margin-bottom:16px;flex-wrap:wrap">
  <label style="font-size:13px;font-weight:600;color:#7A6055">CLIENT :</label>
  <select id="selectClient" style="padding:8px 13px;border:1.5px solid #EDD9B0;border-radius:8px;font-size:13px">
    <option value="0">Client anonyme</option>
    <?php foreach ($clients as $c): ?>
    <option value="<?= $c['id_client'] ?>"><?= htmlspecialchars($c['nom'].' '.$c['prenom']) ?></option>
    <?php endforeach; ?>
  </select>
  <a href="index.php?page=clients&action=create" class="btn btn-secondary btn-sm">+ Nouveau client</a>
</div>

<!-- Filtres catégories -->
<div style="display:flex;gap:7px;margin-bottom:14px;flex-wrap:wrap" id="filtresCat">
  <button class="btn btn-primary btn-sm filtre-cat active" data-cat="0">Tous</button>
  <?php
  $cats = [];
  foreach ($produits as $p) {
      $cats[$p['id_categorie']] = $p['nom_categorie'];
  }
  foreach ($cats as $id => $nom): ?>
  <button class="btn btn-secondary btn-sm filtre-cat" data-cat="<?= $id ?>"><?= htmlspecialchars($nom) ?></button>
  <?php endforeach; ?>
</div>

<!-- Layout caisse -->
<div class="pos-layout">

  <!-- Grille produits -->
  <div class="produit-grid" id="grilleProduits">
    <?php foreach ($produits as $p): ?>
    <div class="pcard"
         data-id="<?= $p['id_produit'] ?>"
         data-nom="<?= htmlspecialchars($p['nom_produit']) ?>"
         data-prix="<?= $p['prix_unitaire'] ?>"
         data-cat="<?= $p['id_categorie'] ?>"
         onclick="ajouterAuPanier(this)">
      <div class="pemoji">&#9749;</div>
      <div class="pnom"><?= htmlspecialchars($p['nom_produit']) ?></div>
      <div class="pprix"><?= number_format($p['prix_unitaire'], 0, ',', ' ') ?> F</div>
      <div class="pstock <?= $p['quantite_stock'] <= $p['seuil_alerte'] ? 'stock-alerte':'' ?>">
        <?= $p['quantite_stock'] <= $p['seuil_alerte'] ? '&#9888; ' : '' ?>Stock : <?= $p['quantite_stock'] ?>
      </div>
    </div>
    <?php endforeach; ?>
    <?php if (empty($produits)): ?>
    <p style="color:#7A6055;padding:20px">Aucun produit disponible.</p>
    <?php endif; ?>
  </div>

  <!-- Panier -->
  <div class="card" style="position:sticky;top:65px;margin-bottom:0">
    <div class="card-head">
      <div class="card-title">&#128722; Panier</div>
      <span id="nb-articles" style="font-size:12px;color:#7A6055">0 article</span>
    </div>
    <div class="card-body">
      <div id="lignes-panier" style="min-height:80px">
        <p id="panier-vide" style="color:#7A6055;font-size:13px;text-align:center;padding:20px 0">
          Cliquez sur un produit pour l'ajouter
        </p>
      </div>

      <div style="margin-top:12px;border-top:1px solid #F0EBE3;padding-top:10px">
        <div style="display:flex;justify-content:space-between;font-size:13px;color:#7A6055;padding:5px 0">
          <span>Sous-total</span><span id="sous-total">0 F</span>
        </div>
        <div style="display:flex;justify-content:space-between;font-size:16px;font-weight:700;color:#2C1810;border-top:2px solid #2C1810;margin-top:8px;padding-top:11px">
          <span>TOTAL</span><span id="total">0 FCFA</span>
        </div>
      </div>

      <form id="formVente" method="POST" action="index.php?page=ventes&action=enregistrer"
            style="display:flex;flex-direction:column;gap:8px;margin-top:14px">
        <input type="hidden" name="id_client" id="input-client" value="0">
        <input type="hidden" name="panier"    id="input-panier" value="[]">
        <button type="button" id="btn-valider" class="btn btn-success" onclick="validerVente()">
          &#10003; Valider la vente
        </button>
        <button type="button" class="btn btn-secondary" onclick="viderPanier()">
          &#128465; Vider le panier
        </button>
      </form>
    </div>
  </div>
</div>

<script>
/* =========================================
   CAISSE — Logique JavaScript corrigée
   Délégation d'événements sur le conteneur
   ========================================= */
let panier = []; // [{id_produit, nom, prix, quantite}]

/* ---- Ajouter ou incrémenter depuis la grille ---- */
function ajouterAuPanier(el) {
    const id    = el.dataset.id;
    const nom   = el.dataset.nom;
    const prix  = parseFloat(el.dataset.prix);
    const exist = panier.find(l => l.id_produit === id);
    if (exist) {
        exist.quantite++;
    } else {
        panier.push({ id_produit: id, nom: nom, prix: prix, quantite: 1 });
    }
    afficherPanier();
}

/* ---- Modifier quantité (appelé par délégation) ---- */
function changerQte(id, delta) {
    const idx = panier.findIndex(l => l.id_produit === id);
    if (idx === -1) return;
    panier[idx].quantite += delta;
    if (panier[idx].quantite <= 0) panier.splice(idx, 1);
    afficherPanier();
}

/* ---- Saisie directe de la quantité ---- */
function saisirQte(id, valeur) {
    const qte = parseInt(valeur, 10);
    const idx = panier.findIndex(l => l.id_produit === id);
    if (idx === -1) return;
    if (isNaN(qte) || qte <= 0) {
        panier.splice(idx, 1);
    } else {
        panier[idx].quantite = qte;
    }
    afficherPanier();
}

/* ---- Supprimer une ligne ---- */
function supprimerLigne(id) {
    panier = panier.filter(l => l.id_produit !== id);
    afficherPanier();
}

/* ---- Vider tout le panier ---- */
function viderPanier() {
    panier = [];
    afficherPanier();
}

/* ---- Afficher / rafraîchir le panier ---- */
function afficherPanier() {
    const conteneur = document.getElementById('lignes-panier');
    const nbArt     = document.getElementById('nb-articles');

    if (panier.length === 0) {
        conteneur.innerHTML =
            '<p style="color:#7A6055;font-size:13px;text-align:center;padding:20px 0">' +
            'Cliquez sur un produit pour l\'ajouter</p>';
        document.getElementById('sous-total').textContent = '0 F';
        document.getElementById('total').textContent      = '0 FCFA';
        nbArt.textContent = '0 article';
        return;
    }

    let html  = '';
    let total = 0;

    panier.forEach(function(l) {
        const st = l.prix * l.quantite;
        total += st;
        html +=
        '<div class="panier-ligne" data-id="' + l.id_produit + '"' +
             ' style="display:flex;align-items:center;justify-content:space-between;' +
                     'padding:9px 0;border-bottom:1px solid #F0EBE3;gap:6px">' +

          /* Nom + prix unitaire */
          '<div style="min-width:0;flex:1">' +
            '<div style="font-weight:600;font-size:13px">' + l.nom + '</div>' +
            '<div style="font-size:11px;color:#7A6055">' + formatF(l.prix) + ' F/u</div>' +
          '</div>' +

          /* Contrôles quantité */
          '<div style="display:flex;align-items:center;gap:5px;flex-shrink:0">' +

            /* Bouton − */
            '<button type="button" class="qb btn-moins" data-id="' + l.id_produit + '"' +
                    ' style="width:26px;height:26px;border-radius:6px;border:1.5px solid #EDD9B0;' +
                            'background:#FDFAF5;font-size:16px;font-weight:700;cursor:pointer;' +
                            'display:flex;align-items:center;justify-content:center;color:#2C1810">&#8722;</button>' +

            /* Champ quantité éditable */
            '<input type="number" class="input-qte" data-id="' + l.id_produit + '"' +
                   ' value="' + l.quantite + '" min="1"' +
                   ' style="width:44px;text-align:center;padding:4px 2px;border:1.5px solid #EDD9B0;' +
                           'border-radius:6px;font-size:13px;font-weight:600;">' +

            /* Bouton + */
            '<button type="button" class="qb btn-plus" data-id="' + l.id_produit + '"' +
                    ' style="width:26px;height:26px;border-radius:6px;border:1.5px solid #EDD9B0;' +
                            'background:#FDFAF5;font-size:16px;font-weight:700;cursor:pointer;' +
                            'display:flex;align-items:center;justify-content:center;color:#2C1810">&#43;</button>' +

            /* Sous-total ligne */
            '<span style="font-weight:700;font-size:13px;min-width:58px;text-align:right">' +
              formatF(st) + ' F</span>' +

            /* Bouton supprimer ligne */
            '<button type="button" class="btn-suppr" data-id="' + l.id_produit + '"' +
                    ' style="background:none;border:none;cursor:pointer;color:#C0392B;' +
                            'font-size:16px;padding:2px 4px;" title="Retirer">&#10005;</button>' +

          '</div>' +
        '</div>';
    });

    conteneur.innerHTML = html;
    document.getElementById('sous-total').textContent = formatF(total) + ' F';
    document.getElementById('total').textContent      = formatF(total) + ' FCFA';
    nbArt.textContent = panier.length + ' article' + (panier.length > 1 ? 's' : '');
}

/* =========================================
   DÉLÉGATION D'ÉVÉNEMENTS sur le conteneur
   Un seul listener, gère tous les boutons
   ========================================= */
document.getElementById('lignes-panier').addEventListener('click', function(e) {
    const btn = e.target.closest('button');
    if (!btn) return;

    const id = btn.dataset.id;

    if (btn.classList.contains('btn-moins')) {
        changerQte(id, -1);
    } else if (btn.classList.contains('btn-plus')) {
        changerQte(id, +1);
    } else if (btn.classList.contains('btn-suppr')) {
        supprimerLigne(id);
    }
});

/* Écouter la saisie directe dans le champ quantité */
document.getElementById('lignes-panier').addEventListener('change', function(e) {
    const input = e.target.closest('.input-qte');
    if (!input) return;
    saisirQte(input.dataset.id, input.value);
});

/* =========================================
   VALIDER LA VENTE
   ========================================= */
function validerVente() {
    if (panier.length === 0) {
        alert('Le panier est vide !');
        return;
    }
    document.getElementById('input-client').value = document.getElementById('selectClient').value;
    document.getElementById('input-panier').value = JSON.stringify(
        panier.map(function(l) {
            return { id_produit: l.id_produit, quantite: l.quantite };
        })
    );
    document.getElementById('formVente').submit();
}

/* =========================================
   FILTRES CATÉGORIES
   ========================================= */
document.querySelectorAll('.filtre-cat').forEach(function(btn) {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.filtre-cat').forEach(function(b) {
            b.classList.remove('active', 'btn-primary');
            b.classList.add('btn-secondary');
        });
        btn.classList.add('active', 'btn-primary');
        btn.classList.remove('btn-secondary');

        const cat = btn.dataset.cat;
        document.querySelectorAll('.pcard').forEach(function(card) {
            card.style.display = (cat === '0' || card.dataset.cat === cat) ? '' : 'none';
        });
    });
});

/* =========================================
   UTILITAIRE : formater les nombres
   ========================================= */
function formatF(n) {
    return Math.round(n).toLocaleString('fr-FR');
}
</script>
