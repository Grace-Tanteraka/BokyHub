document.addEventListener('DOMContentLoaded', () => {
    const normaliserRecherche = (valeur) => valeur
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '')
        .toLocaleLowerCase();

    document.querySelectorAll('[data-exemplaires-picker]').forEach((picker) => {
        const recherche = picker.querySelector('[data-exemplaires-search]');
        const options = Array.from(picker.querySelectorAll('[data-exemplaire-option]'));
        const messageVide = picker.querySelector('[data-exemplaires-empty]');
        const compteurSelection = picker.querySelector('[data-exemplaires-count]');
        const anglais = picker.dataset.locale === 'en';

        if (!recherche || !compteurSelection) {
            return;
        }

        const filtrerOptions = () => {
            const terme = normaliserRecherche(recherche.value.trim());
            let nombreCorrespondances = 0;

            options.forEach((option) => {
                const correspond = normaliserRecherche(option.dataset.search || '').includes(terme);
                const selectionne = option.querySelector('input[name="id_exemplaires[]"]')?.checked === true;
                option.hidden = !correspond && !selectionne;
                if (correspond) {
                    nombreCorrespondances += 1;
                }
            });

            if (messageVide) {
                messageVide.hidden = terme === '' || nombreCorrespondances > 0;
            }
        };

        const actualiserSelection = () => {
            const nombreSelectionne = picker.querySelectorAll('input[name="id_exemplaires[]"]:checked').length;
            compteurSelection.textContent = anglais
                ? `${nombreSelectionne} cop${nombreSelectionne === 1 ? 'y' : 'ies'} selected`
                : `${nombreSelectionne} exemplaire${nombreSelectionne === 1 ? '' : 's'} sélectionné${nombreSelectionne === 1 ? '' : 's'}`;
            recherche.setCustomValidity(
                nombreSelectionne > 0
                    ? ''
                    : options.length > 0
                        ? (anglais ? 'Select at least one copy.' : 'Sélectionnez au moins un exemplaire.')
                        : (anglais ? 'No copies are available for this loan.' : 'Aucun exemplaire n’est disponible pour cet emprunt.')
            );
        };

        recherche.addEventListener('input', filtrerOptions);
        picker.addEventListener('change', (event) => {
            if (event.target.matches('input[name="id_exemplaires[]"]')) {
                actualiserSelection();
            }
        });

        filtrerOptions();
        actualiserSelection();
    });

    document.querySelectorAll('form').forEach((form) => {
        form.addEventListener('submit', () => {
            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn && !submitBtn.disabled) {
                submitBtn.disabled = true;
                submitBtn.dataset.originalHtml = submitBtn.innerHTML;
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Traitement...';
            }
        });
    });
});
