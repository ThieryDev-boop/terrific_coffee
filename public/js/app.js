/* ===================================================
   Terrific Coffee — app.js
   Scripts globaux (sidebar, recherche, utilitaires)
   =================================================== */

/* ===== SIDEBAR TOGGLE (hamburger) ===== */
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');
    if (!sidebar) return;

    const isOpen = sidebar.classList.contains('open');
    if (isOpen) {
        sidebar.classList.remove('open');
        sidebar.classList.add('closed');
        if (overlay) overlay.classList.remove('show');
        document.body.style.overflow = '';
    } else {
        sidebar.classList.remove('closed');
        sidebar.classList.add('open');
        if (overlay) overlay.classList.add('show');
        document.body.style.overflow = 'hidden';
    }
}

/* Fermer avec la touche Échap */
document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');
        if (sidebar && sidebar.classList.contains('open')) {
            sidebar.classList.remove('open');
            sidebar.classList.add('closed');
            if (overlay) overlay.classList.remove('show');
            document.body.style.overflow = '';
        }
    }
});

/* ===== RECHERCHE DANS UN TABLEAU ===== */
function filtrerTableau(inputId, tableId) {
    const filtre = document.getElementById(inputId).value.toLowerCase();
    const lignes = document.querySelectorAll('#' + tableId + ' tbody tr');
    lignes.forEach(function (tr) {
        const texte = tr.textContent.toLowerCase();
        tr.style.display = texte.includes(filtre) ? '' : 'none';
    });
}

/* ===== CONFIRMATION SUPPRESSION ===== */
document.addEventListener('DOMContentLoaded', function () {
    /* Déjà gérée avec onclick="return confirm(...)" dans les vues */

    /* Masquer les alertes flash après 4 secondes */
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function (el) {
        setTimeout(function () {
            el.style.transition = 'opacity .5s';
            el.style.opacity = '0';
            setTimeout(function () { el.style.display = 'none'; }, 500);
        }, 4000);
    });
});
