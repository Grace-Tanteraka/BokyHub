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
        if (form.matches('[data-network-resilient]')) {
            return;
        }

        form.addEventListener('submit', () => {
            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn && !submitBtn.disabled) {
                submitBtn.disabled = true;
                submitBtn.dataset.originalHtml = submitBtn.innerHTML;
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Traitement...';
            }
        });
    });

    document.querySelectorAll('form[data-network-resilient]').forEach((form) => {
        const status = form.querySelector('[data-network-message]');
        const retryButton = form.querySelector('[data-network-retry]');
        const submitButton = form.querySelector('button[type="submit"]');

        if (!status || !retryButton || !submitButton) {
            return;
        }

        const originalButtonHtml = submitButton.innerHTML;
        let isSending = false;
        let canRetry = false;
        let requiresReload = false;

        const showStatus = (message, tone = 'warning') => {
            status.className = `alert alert-${tone}`;
            status.textContent = message;
            status.hidden = false;
        };

        const updateConnectionStatus = () => {
            if (!navigator.onLine) {
                showStatus(form.dataset.networkOfflineMessage || '', 'warning');
                retryButton.disabled = true;
                return;
            }

            if (canRetry) {
                showStatus(form.dataset.networkOnlineMessage || '', 'warning');
                retryButton.hidden = false;
                retryButton.disabled = false;
                return;
            }

            if (!requiresReload) {
                status.hidden = true;
            }
        };

        const submitForm = async () => {
            if (isSending || requiresReload) {
                return;
            }

            if (!navigator.onLine) {
                canRetry = true;
                showStatus(form.dataset.networkOfflineMessage || '', 'warning');
                retryButton.hidden = false;
                retryButton.disabled = true;
                return;
            }

            isSending = true;
            canRetry = false;
            retryButton.hidden = true;
            retryButton.disabled = true;
            submitButton.disabled = true;
            submitButton.innerHTML = `<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>${form.dataset.networkLoadingMessage || ''}`;
            status.hidden = true;

            let response;
            try {
                response = await fetch(form.action, {
                    method: 'POST',
                    body: new FormData(form),
                    credentials: 'same-origin',
                    headers: { Accept: 'application/json' }
                });
            } catch {
                canRetry = true;
                showStatus(
                    navigator.onLine
                        ? (form.dataset.networkFailureMessage || '')
                        : (form.dataset.networkOfflineMessage || ''),
                    'danger'
                );
                retryButton.hidden = false;
                retryButton.disabled = !navigator.onLine;
                isSending = false;
                submitButton.disabled = false;
                submitButton.innerHTML = originalButtonHtml;
                return;
            }

            if (response.status === 409) {
                requiresReload = true;
                showStatus(form.dataset.networkDuplicateMessage || '', 'warning');
            } else {
                let result;
                try {
                    result = await response.json();
                } catch {
                    result = null;
                }

                if (response.status === 422 && Array.isArray(result?.errors)
                    && typeof result.submissionToken === 'string') {
                    const tokenField = form.querySelector('input[name="submission_token"]');
                    if (tokenField) {
                        tokenField.value = result.submissionToken;
                    }
                    showStatus(
                        `${form.dataset.networkValidationMessage || ''} ${result.errors.join(' ')}`,
                        'danger'
                    );
                } else if (response.ok && typeof result?.redirectUrl === 'string') {
                    const destination = new URL(result.redirectUrl, window.location.href);
                    if (destination.origin === window.location.origin) {
                        window.location.assign(destination.href);
                    } else {
                        requiresReload = true;
                        showStatus(form.dataset.networkServerErrorMessage || '', 'danger');
                    }
                } else {
                    requiresReload = true;
                    showStatus(form.dataset.networkServerErrorMessage || '', 'danger');
                }
            }

            isSending = false;
            submitButton.disabled = requiresReload;
            submitButton.innerHTML = originalButtonHtml;
        };

        form.addEventListener('submit', (event) => {
            event.preventDefault();
            submitForm();
        });
        retryButton.addEventListener('click', submitForm);
        window.addEventListener('offline', updateConnectionStatus);
        window.addEventListener('online', updateConnectionStatus);

        if (!navigator.onLine) {
            updateConnectionStatus();
        }
    });
});
