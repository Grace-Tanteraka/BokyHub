// Protection contre les doubles envois : le bouton se désactive au premier clic.
document.querySelectorAll('form[data-anti-double-envoi]').forEach(function (form) {
    form.addEventListener('submit', function () {
        var bouton = form.querySelector('button[type="submit"]');
        if (bouton) {
            bouton.disabled = true;
            bouton.textContent = 'Envoi en cours…';
        }
    });
});

// Fermeture des messages flash.
document.querySelectorAll('.flash-fermer').forEach(function (bouton) {
    bouton.addEventListener('click', function () {
        var message = bouton.closest('.flash');
        if (message) message.remove();
    });
});

// Bouton « Afficher / Masquer » sur les mots de passe (ajouté seulement si JavaScript tourne).
document.querySelectorAll('.champ-mdp').forEach(function (bloc) {
    var champ = bloc.querySelector('input');
    var bouton = document.createElement('button');
    bouton.type = 'button';
    bouton.className = 'afficher-mdp';
    bouton.textContent = 'Afficher';
    bouton.setAttribute('aria-pressed', 'false');
    bouton.addEventListener('click', function () {
        var visible = champ.type === 'text';
        champ.type = visible ? 'password' : 'text';
        bouton.textContent = visible ? 'Afficher' : 'Masquer';
        bouton.setAttribute('aria-pressed', visible ? 'false' : 'true');
    });
    bloc.appendChild(bouton);
});