// Script réalisé avec l'assistance de Google Mode IA de base
// Revu et ajusté pour les besoins du cours par Ève Février

// Variables globales
const dialog = document.getElementById('confirmDialog');
const dialogDesc = document.getElementById('dialogDesc');
const cancelBtn = document.getElementById('cancelBtn');
const confirmBtn = document.getElementById('confirmBtn');
const openButtons = document.querySelectorAll('.btn-open-modal');

let triggerButton = null;
let targetElementId = null;


// Écouteurs d'événement
for (let i = 0; i < openButtons.length; i++) {
    openButtons[i].addEventListener('click', ouvrirModale);
}
cancelBtn.addEventListener('click', fermerModale);
dialog.addEventListener('click', clicExterieur);
dialog.addEventListener('close', restituerFocus);


// 1. Ouvrir la modale
function ouvrirModale() {
    triggerButton = this;
    const itemName = this.dataset.itemName;
    const id_liste = this.dataset.id;

    confirmBtn.dataset.id = id_liste;

    dialogDesc.innerHTML = 'Êtes-vous sûr de vouloir supprimer <strong>« ' + itemName + ' »</strong> ? Cette action est irréversible.';
    dialog.showModal();
    cancelBtn.focus();
}

// 2. Fermer via le bouton Annuler
function fermerModale() {
    dialog.close();
}

// 3. Fermer en cliquant sur l'arrière-plan (backdrop)
function clicExterieur(event) {
    if (event.target === dialog) {
        dialog.close();
    }
}

// 4. Replacer le focus sur le bouton d'origine à la fermeture
function restituerFocus() {
    if (triggerButton && document.body.contains(triggerButton)) {
        triggerButton.focus();
    }
}

// 5. Confirmer la suppression
function confirmerSuppression() {
    const id_liste = confirmBtn.dataset.id;
    console.log('Delete clicked with id:', id_liste);

    // Send delete request to server
    window.location.href = 'index.php?btn_confirm=1&id_liste=' + id_liste;
}

confirmBtn.addEventListener('click', confirmerSuppression);