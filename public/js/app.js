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

// Préremplissage des comptes de démonstration affichés uniquement en accès local.
document.querySelectorAll('.compte-test').forEach(function (bouton) {
    bouton.addEventListener('click', function () {
        var email = document.querySelector('#email');
        var motDePasse = document.querySelector('#mot_de_passe');
        if (!email || !motDePasse) return;

        email.value = bouton.dataset.email || '';
        motDePasse.value = bouton.dataset.password || '';
        document.querySelector('#compte-test-status').textContent =
            'Identifiants préremplis. Vous pouvez vous connecter.';
        email.focus();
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

// Recherche automatique : la liste se met à jour 400 ms après la dernière frappe
// (le délai évite d'envoyer une requête à chaque lettre). Sans JavaScript,
// le bouton « Rechercher » fonctionne toujours.
document.querySelectorAll('form[data-recherche-auto]').forEach(function (form) {
    var champRecherche = form.querySelector('input[name="q"]');
    var minuteur = null;

    if (champRecherche) {
        champRecherche.addEventListener('input', function () {
            clearTimeout(minuteur);
            minuteur = setTimeout(function () { form.submit(); }, 400);
        });

        // Après le rechargement, on remet le curseur à la fin du texte tapé
        if (new URLSearchParams(window.location.search).has('q') && champRecherche.value !== '') {
            champRecherche.focus();
            champRecherche.setSelectionRange(champRecherche.value.length, champRecherche.value.length);
        }
    }

    // Les listes déroulantes et les années s'appliquent tout de suite
    form.querySelectorAll('select').forEach(function (liste) {
        liste.addEventListener('change', function () { form.submit(); });
    });
    form.querySelectorAll('input[type="number"]').forEach(function (champ) {
        champ.addEventListener('change', function () { form.submit(); });
    });
});
