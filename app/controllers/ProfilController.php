<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\UtilisateurModel;
use app\utils\Csrf;
use app\utils\Flash;
use flight\Engine;

class ProfilController
{
    private Engine $app;
    private UtilisateurModel $utilisateurModel;

    public function __construct(Engine $app)
    {
        $this->app = $app;
        $this->utilisateurModel = new UtilisateurModel($app->db());
    }

    public function afficher(): void
    {
        $utilisateur = $this->utilisateurConnecte();
        if ($utilisateur === null) {
            return;
        }

        $this->app->render('partials/profil', [
            'titre' => 'Mon profil',
            'utilisateur' => $utilisateur,
            'flash' => Flash::consume(),
            'nonce' => $this->app->get('csp_nonce'),
        ]);
    }

    public function preferences(): void
    {
        $utilisateur = $this->utilisateurConnecte();
        if ($utilisateur === null) {
            return;
        }

        $this->rendrePreferences(
            (string) $utilisateur['langue_code'],
            (int) $utilisateur['notifications'],
            []
        );
    }

    public function enregistrerPreferences(): void
    {
        $utilisateur = $this->utilisateurConnecte();
        if ($utilisateur === null) {
            return;
        }

        $requete = $this->app->request()->data;
        if (!Csrf::verify($requete->csrf ?? null)) {
            Flash::set('erreur', 'Votre session a expiré. Merci de réessayer.');
            $this->app->redirect('/profil/preferences');
            return;
        }

        $rawData = $requete->getData();
        $input = is_array($rawData) ? $rawData : [];
        $language = is_scalar($input['langue'] ?? null) ? (string) $input['langue'] : '';
        $notificationsRaw = is_scalar($input['notifications'] ?? null)
            ? (string) $input['notifications']
            : '';
        $notifications = $notificationsRaw === '1' ? 1 : 0;
        $languages = $this->utilisateurModel->getPreferenceLanguages();
        $languageCodes = array_column($languages, 'code');
        $errors = [];

        if (!in_array($language, $languageCodes, true)) {
            $errors['langue'] = 'Veuillez sélectionner une langue valide.';
        }
        if (!in_array($notificationsRaw, ['0', '1'], true)) {
            $errors['notifications'] = 'Veuillez sélectionner une valeur valide pour les notifications.';
        }

        if ($errors !== []) {
            $this->app->response()->status(422);
            $this->rendrePreferences($language, $notifications, $errors);
            return;
        }

        if (!$this->utilisateurModel->updatePreferences((int) $utilisateur['id'], $language, $notifications)) {
            throw new \RuntimeException('Les préférences utilisateur n’ont pas pu être enregistrées.');
        }

        $_SESSION['user']['langue'] = $language;
        Flash::set('succes', 'Vos préférences ont été mises à jour.');
        $this->app->redirect('/profil/preferences');
    }

    public function modifier(): void
    {
        $utilisateur = $this->utilisateurConnecte();
        if ($utilisateur === null) {
            return;
        }

        $this->rendreFormulaire(
            [
                'nom' => (string) $utilisateur['nom'],
                'email' => (string) (($utilisateur['pending_email'] ?? '') ?: $utilisateur['email']),
            ],
            []
        );
    }

    public function enregistrer(): void
    {
        $utilisateur = $this->utilisateurConnecte();
        if ($utilisateur === null) {
            return;
        }

        $requete = $this->app->request()->data;
        if (!Csrf::verify($requete->csrf ?? null)) {
            Flash::set('erreur', 'Votre session a expiré. Merci de réessayer.');
            $this->app->redirect('/profil/modifier');
            return;
        }

        $rawData = $requete->getData();
        $input = is_array($rawData) ? $rawData : [];
        $idUtilisateur = (int) $utilisateur['id'];
        [$data, $erreurs] = $this->utilisateurModel->validateProfileInput($input, $idUtilisateur);

        if ($erreurs !== []) {
            $this->app->response()->status(422);
            $this->rendreFormulaire($data, $erreurs);
            return;
        }

        try {
            $this->utilisateurModel->updateProfile($idUtilisateur, $data['nom']);
            if ($data['email'] !== (string) $utilisateur['email']) {
                $this->utilisateurModel->demanderChangementEmail($idUtilisateur, $data['email']);
                $emailHash = hash('sha256', $data['email']);
                if (!$this->utilisateurModel->enregistrerDemandeVerification($emailHash)) {
                    Flash::set('erreur', "La limite d'envoi est atteinte. Vous pouvez renvoyer le lien plus tard.");
                    $this->app->redirect('/email/verifier');
                    return;
                }

                $jeton = bin2hex(random_bytes(32));
                $expiration = gmdate('Y-m-d H:i:s', time() + 1800);
                if (!$this->utilisateurModel->enregistrerJetonVerification(
                    $idUtilisateur,
                    hash('sha256', $jeton),
                    $expiration
                )) {
                    throw new \RuntimeException('Le lien de confirmation de la nouvelle adresse n’a pas pu être créé.');
                }
                \app\utils\EmailVerificationSender::send($data['email'], $jeton);
            } elseif (!empty($utilisateur['pending_email'])) {
                $this->utilisateurModel->annulerChangementEmail($idUtilisateur);
            }
        } catch (\DomainException $e) {
            $erreurs['email'] = 'Cette adresse e-mail est déjà utilisée.';
            $this->app->response()->status(422);
            $this->rendreFormulaire($data, $erreurs);
            return;
        } catch (\Throwable $e) {
            \Tracy\Debugger::log($e, \Tracy\Debugger::ERROR);
            Flash::set('erreur', "Le profil a été enregistré, mais l'envoi du lien a échoué. Réessayez depuis la page de vérification.");
            $this->app->redirect('/email/verifier');
            return;
        }

        $_SESSION['user']['nom'] = $data['nom'];
        if ($data['email'] !== (string) $utilisateur['email']) {
            Flash::set('info', 'Votre adresse actuelle reste active jusqu’à la confirmation du lien envoyé à la nouvelle adresse.');
            $this->app->redirect('/email/verifier');
            return;
        }

        if (!empty($utilisateur['pending_email'])) {
            Flash::set('info', 'La demande de changement d’adresse a été annulée.');
            $this->app->redirect('/profil');
            return;
        }

        Flash::set('succes', 'Votre profil a été mis à jour.');
        $this->app->redirect('/profil');
    }

    public function modifierMotDePasse(): void
    {
        if ($this->utilisateurConnecte() === null) {
            return;
        }

        $this->rendreFormulaireMotDePasse([]);
    }

    public function enregistrerMotDePasse(): void
    {
        $utilisateur = $this->utilisateurConnecte();
        if ($utilisateur === null) {
            return;
        }

        $requete = $this->app->request()->data;
        if (!Csrf::verify($requete->csrf ?? null)) {
            Flash::set('erreur', 'Votre session a expiré. Merci de réessayer.');
            $this->app->redirect('/profil/mot-de-passe');
            return;
        }

        $rawData = $requete->getData();
        $input = is_array($rawData) ? $rawData : [];
        $ancienMotDePasse = is_string($input['ancien_mot_de_passe'] ?? null)
            ? $input['ancien_mot_de_passe']
            : '';
        $nouveauMotDePasse = is_string($input['nouveau_mot_de_passe'] ?? null)
            ? $input['nouveau_mot_de_passe']
            : '';
        $confirmation = is_string($input['confirmation'] ?? null)
            ? $input['confirmation']
            : '';
        $erreurs = [];

        if ($ancienMotDePasse === '') {
            $erreurs['ancien_mot_de_passe'] = 'Saisissez votre mot de passe actuel.';
        }
        if (strlen($nouveauMotDePasse) < 8) {
            $erreurs['nouveau_mot_de_passe'] = 'Le nouveau mot de passe doit contenir au moins 8 caractères.';
        } elseif (strlen($nouveauMotDePasse) > 72) {
            $erreurs['nouveau_mot_de_passe'] = 'Le nouveau mot de passe ne doit pas dépasser 72 octets.';
        }
        if ($confirmation === '' || $nouveauMotDePasse !== $confirmation) {
            $erreurs['confirmation'] = 'La confirmation ne correspond pas au nouveau mot de passe.';
        }

        if ($erreurs !== []) {
            $this->app->response()->status(422);
            $this->rendreFormulaireMotDePasse($erreurs);
            return;
        }

        if (!$this->utilisateurModel->changerMotDePasse(
            (int) $utilisateur['id'],
            $ancienMotDePasse,
            $nouveauMotDePasse
        )) {
            $erreurs['ancien_mot_de_passe'] = 'Le mot de passe actuel est incorrect ou a changé. Réessayez.';
            $this->app->response()->status(422);
            $this->rendreFormulaireMotDePasse($erreurs);
            return;
        }

        session_regenerate_id(true);
        unset($_SESSION['csrf'], $_SESSION['submission_tokens']);
        Flash::set('succes', 'Votre mot de passe a été modifié.');
        $this->app->redirect('/profil');
    }

    private function utilisateurConnecte(): ?array
    {
        $id = filter_var($_SESSION['user']['id'] ?? null, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1],
        ]);
        $utilisateur = $id !== false ? $this->utilisateurModel->getById((int) $id) : null;

        if ($utilisateur === null) {
            $this->app->response()->status(404);
            $this->app->render('errors/404', [
                'title' => 'Profil introuvable',
                'message' => 'Le compte associé à cette session est introuvable.',
            ]);
            return null;
        }

        return $utilisateur;
    }

    /**
     * @param array{nom: string, email: string} $formData
     * @param array<string, string> $erreurs
     */
    private function rendreFormulaire(array $formData, array $erreurs): void
    {
        $this->app->render('partials/profil-form', [
            'titre' => 'Modifier mon profil',
            'formData' => $formData,
            'erreurs' => $erreurs,
            'flash' => Flash::consume(),
            'nonce' => $this->app->get('csp_nonce'),
        ]);
    }

    /**
     * @param array<string, string> $erreurs
     */
    private function rendreFormulaireMotDePasse(array $erreurs): void
    {
        $this->app->render('partials/profil-mot-de-passe-form', [
            'titre' => 'Changer mon mot de passe',
            'erreurs' => $erreurs,
            'flash' => Flash::consume(),
            'nonce' => $this->app->get('csp_nonce'),
        ]);
    }

    /**
     * @param array<string, string> $erreurs
     */
    private function rendrePreferences(string $langue, int $notifications, array $erreurs): void
    {
        $this->app->render('partials/profil-preferences-form', [
            'titre' => 'Préférences',
            'langue' => $langue,
            'notifications' => $notifications,
            'languesDisponibles' => $this->utilisateurModel->getPreferenceLanguages(),
            'erreurs' => $erreurs,
            'flash' => Flash::consume(),
            'nonce' => $this->app->get('csp_nonce'),
        ]);
    }
}
