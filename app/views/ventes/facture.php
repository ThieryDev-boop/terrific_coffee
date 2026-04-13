<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Facture #<?= $vente['id_vente'] ?> — Terrific Coffee</title>
  <style>
    /* ===== RESET ===== */
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      font-family: 'Segoe UI', Arial, sans-serif;
      background: #f0ebe3;
      color: #1A0F0A;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      padding: 30px 16px;
    }

    /* ===== BOUTONS ACTIONS (cachés à l'impression) ===== */
    .actions-bar {
      display: flex;
      gap: 10px;
      margin-bottom: 24px;
      flex-wrap: wrap;
      justify-content: center;
    }
    .btn {
      display: inline-flex; align-items: center; gap: 6px;
      padding: 10px 20px; border-radius: 8px;
      font-family: inherit; font-size: 13px; font-weight: 600;
      cursor: pointer; border: none; text-decoration: none;
      transition: opacity .15s;
    }
    .btn:hover { opacity: .85; }
    .btn-primary   { background: #2C1810; color: #E8B96A; }
    .btn-secondary { background: #EDD9B0; color: #2C1810; }
    .btn-success   { background: #2E7D52; color: #fff; }

    /* ===== TICKET / FACTURE ===== */
    .facture {
      background: #fff;
      width: 100%;
      max-width: 680px;
      border-radius: 12px;
      box-shadow: 0 4px 24px rgba(44,24,16,.15);
      overflow: hidden;
    }

    /* En-tête de la facture */
    .facture-header {
      background: #2C1810;
      color: #fff;
      padding: 28px 32px 22px;
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      flex-wrap: wrap;
      gap: 16px;
    }
    .facture-brand { font-size: 22px; font-weight: 700; color: #E8B96A; line-height: 1.2; }
    .facture-brand small { display: block; font-size: 11px; color: rgba(255,255,255,.5); font-weight: 400; text-transform: uppercase; letter-spacing: 1.5px; margin-top: 2px; }
    .facture-num { text-align: right; }
    .facture-num .num { font-size: 20px; font-weight: 700; color: #E8B96A; }
    .facture-num .date { font-size: 12px; color: rgba(255,255,255,.6); margin-top: 3px; }

    /* Corps de la facture */
    .facture-body { padding: 24px 32px; }

    /* Infos client / caissier */
    .facture-meta {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 16px;
      margin-bottom: 24px;
      padding-bottom: 20px;
      border-bottom: 1.5px dashed #EDD9B0;
    }
    .meta-block .meta-lbl {
      font-size: 10px; text-transform: uppercase; letter-spacing: 1.5px;
      color: #7A6055; margin-bottom: 4px;
    }
    .meta-block .meta-val { font-size: 14px; font-weight: 600; color: #2C1810; }
    .meta-block .meta-sub { font-size: 12px; color: #7A6055; margin-top: 1px; }

    /* Tableau des produits */
    .facture table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 20px;
    }
    .facture thead th {
      background: #F0EBE3;
      padding: 9px 12px;
      text-align: left;
      font-size: 10px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 1px;
      color: #7A6055;
      border-bottom: 2px solid #EDD9B0;
    }
    .facture thead th:last-child { text-align: right; }
    .facture tbody td {
      padding: 11px 12px;
      border-bottom: 1px solid #F0EBE3;
      font-size: 13px;
      vertical-align: middle;
    }
    .facture tbody td:last-child { text-align: right; font-weight: 600; }
    .facture tbody tr:last-child td { border-bottom: none; }
    .facture tbody tr:hover { background: #FDFAF5; }

    /* Totaux */
    .facture-totaux {
      border-top: 1.5px dashed #EDD9B0;
      padding-top: 16px;
      margin-bottom: 24px;
    }
    .total-row {
      display: flex;
      justify-content: space-between;
      padding: 5px 0;
      font-size: 13px;
      color: #7A6055;
    }
    .total-row.grand {
      border-top: 2px solid #2C1810;
      margin-top: 10px;
      padding-top: 12px;
      font-size: 18px;
      font-weight: 700;
      color: #2C1810;
    }

    /* Statut de la vente */
    .statut-badge {
      display: inline-flex; align-items: center; gap: 6px;
      padding: 5px 14px; border-radius: 20px;
      font-size: 12px; font-weight: 600;
    }
    .statut-validee  { background: #E8F5EE; color: #2E7D52; }
    .statut-annulee  { background: #FDECEA; color: #C0392B; }
    .statut-archivee { background: #FEF5E7; color: #B7770D; }

    /* Pied de la facture */
    .facture-footer {
      background: #F0EBE3;
      padding: 16px 32px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 10px;
    }
    .facture-footer .merci { font-size: 13px; font-weight: 600; color: #2C1810; }
    .facture-footer .info  { font-size: 11px; color: #7A6055; text-align: right; }

    /* Bandeau d'annulation */
    .annulee-banner {
      background: #FDECEA;
      border-left: 4px solid #C0392B;
      color: #C0392B;
      padding: 10px 32px;
      font-size: 13px;
      font-weight: 600;
    }

    /* ===== IMPRESSION ===== */
    @media print {
      /* Supprime l'en-tête et le pied de page automatiques du navigateur
         (titre de la page, URL, numéro de page, date...) */
      @page {
        margin: 2mm;
        size: A4;
      }
      body { background: #4b00; padding: 0; }
      .actions-bar { display: none !important; }
      .facture { box-shadow: none; border-radius: 0; max-width: 100%; }
      .facture-header { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
      .facture-footer  { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
      thead th { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 480px) {
      .facture-header { padding: 20px; }
      .facture-body   { padding: 18px 16px; }
      .facture-meta   { grid-template-columns: 1fr; }
      .facture-footer { padding: 14px 16px; }
      .facture-num    { text-align: left; }
    }
  </style>
</head>
<body>

<!-- Barre d'actions (masquée à l'impression) -->
<div class="actions-bar">
  <button onclick="window.print()" class="btn btn-primary">
    &#128424; Imprimer la facture
  </button>
  <a href="index.php?page=ventes&action=detail&id=<?= $vente['id_vente'] ?>"
     class="btn btn-secondary">
    &#128065; Voir le détail
  </a>
  <a href="index.php?page=ventes&action=nouvelle" class="btn btn-success">
    &#10133; Nouvelle vente
  </a>
  <a href="index.php?page=ventes" class="btn btn-secondary">
    &#8592; Retour à la liste
  </a>
</div>

<!-- FACTURE -->
<div class="facture">

  <!-- En-tête -->
  <div class="facture-header">
    <div>
      <div class="facture-brand">
        &#9749; Terrific Coffee
        <small>Gestion des ventes</small>
      </div>
    </div>
    <div class="facture-num">
      <div class="num">FACTURE #<?= str_pad($vente['id_vente'], 5, '0', STR_PAD_LEFT) ?></div>
      <div class="date"><?= date('d/m/Y à H\hi', strtotime($vente['date_vente'])) ?></div>
      <div style="margin-top:6px">
        <span class="statut-badge statut-<?= $vente['statut'] ?>">
          <?php
          $statut_icons = ['validee'=>'&#10003;', 'annulee'=>'&#10007;', 'archivee'=>'&#128193;'];
          $statut_texts = ['validee'=>'Validée', 'annulee'=>'Annulée', 'archivee'=>'Archivée'];
          echo ($statut_icons[$vente['statut']] ?? '') . ' ' . ($statut_texts[$vente['statut']] ?? $vente['statut']);
          ?>
        </span>
      </div>
    </div>
  </div>

  <!-- Bandeau annulation -->
  <?php if ($vente['statut'] === 'annulee'): ?>
  <div class="annulee-banner">
    &#9888; Cette vente a été annulée — le stock a été remis à jour.
  </div>
  <?php endif; ?>

  <!-- Infos client / caissier -->
  <div class="facture-body">
    <div class="facture-meta">
      <div class="meta-block">
        <div class="meta-lbl">&#128101; Client</div>
        <?php if ($vente['client_nom']): ?>
          <div class="meta-val"><?= htmlspecialchars($vente['client_nom']) ?></div>
        <?php else: ?>
          <div class="meta-val" style="color:#7A6055">Client anonyme</div>
        <?php endif; ?>
      </div>
      <div class="meta-block">
        <div class="meta-lbl">&#129534; Caissier</div>
        <div class="meta-val"><?= htmlspecialchars($vente['caissier_nom']) ?></div>
      </div>
      <div class="meta-block">
        <div class="meta-lbl">&#128197; Date de vente</div>
        <div class="meta-val"><?= date('d/m/Y', strtotime($vente['date_vente'])) ?></div>
        <div class="meta-sub"><?= date('H:i', strtotime($vente['date_vente'])) ?></div>
      </div>
      <div class="meta-block">
        <div class="meta-lbl">&#128230; Nombre d'articles</div>
        <div class="meta-val"><?= count($lignes) ?> produit(s)</div>
        <div class="meta-sub"><?= array_sum(array_column($lignes, 'quantite')) ?> unité(s) au total</div>
      </div>
    </div>

    <!-- Tableau des produits -->
    <table>
      <thead>
        <tr>
          <th>Désignation</th>
          <th style="text-align:center">Qté</th>
          <th style="text-align:right">Prix unit.</th>
          <th style="text-align:right">Sous-total</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($lignes as $l): ?>
        <tr>
          <td><?= htmlspecialchars($l['nom_produit']) ?></td>
          <td style="text-align:center"><?= $l['quantite'] ?></td>
          <td style="text-align:right"><?= number_format($l['prix_unitaire'], 0, ',', ' ') ?> F</td>
          <td><?= number_format($l['sous_total'], 0, ',', ' ') ?> FCFA</td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <!-- Totaux -->
    <div class="facture-totaux">
      <?php
      $nb_unites = array_sum(array_column($lignes, 'quantite'));
      $sous_total = array_sum(array_column($lignes, 'sous_total'));
      ?>
      <div class="total-row">
        <span>Nombre d'articles</span>
        <span><?= $nb_unites ?> unité(s)</span>
      </div>
      <div class="total-row">
        <span>Sous-total</span>
        <span><?= number_format($sous_total, 0, ',', ' ') ?> FCFA</span>
      </div>
      <div class="total-row">
        <span>Remise</span>
        <span>0 FCFA</span>
      </div>
      <div class="total-row grand">
        <span>TOTAL À PAYER</span>
        <span><?= number_format($vente['montant_total'], 0, ',', ' ') ?> FCFA</span>
      </div>
    </div>

    <!-- Mention légale / remerciement -->
    <div style="text-align:center;padding:10px 0;font-size:12px;color:#7A6055;border-top:1px dashed #EDD9B0">
      Document généré automatiquement — Terrific Coffee<br>
      Conservez cette facture comme justificatif de paiement.
    </div>
  </div>

  <!-- Pied de page -->
  <div class="facture-footer">
    <div class="merci">Merci de votre visite &#9749;</div>
    <div class="info">
      Terrific Coffee — Système de gestion des ventes<br>
      Imprimé le <?= date('d/m/Y à H:i') ?>
    </div>
  </div>

</div>

<!-- Auto-print si on arrive depuis une nouvelle vente -->
<?php if (!empty($_SESSION['succes'])): ?>
<script>
  // Proposer l'impression automatiquement après validation
  window.addEventListener('load', function() {
      setTimeout(function() {
          if (confirm('Voulez-vous imprimer la facture ?')) {
              window.print();
          }
      }, 400);
  });
</script>
<?php unset($_SESSION['succes']); endif; ?>

</body>
</html>
