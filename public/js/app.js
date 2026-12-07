// Double envoi : on désactive le bouton après le premier clic (besoin 6 / 10)
document.querySelectorAll('form[data-anti-double-envoi]').forEach(function (form) {
    form.addEventListener('submit', function () {
        var bouton = form.querySelector('button[type="submit"]');
        if (bouton) {
            bouton.disabled = true;
            bouton.textContent = 'Envoi en cours…';
        }
    });
});

// Bouton de fermeture des messages flash
document.querySelectorAll('.flash-fermer').forEach(function (b) {
    b.addEventListener('click', function () {
        b.closest('.flash').remove();
    });
});