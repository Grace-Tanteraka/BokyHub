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

    public function modifier(): void
    {
        $utilisateur = $this->utilisateurConnecte();
        if ($utilisateur === null) {
            return;
        }

        $this->rendreFormulaire(
            ['nom' => (string) $utilisateur['nom'], 'email' => (string) $utilisateur['email']],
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
            $this->utilisateurModel->updateProfile($idUtilisateur, $data['nom'], $data['email']);
        } catch (\DomainException $e) {
            $erreurs['email'] = 'Cette adresse e-mail est déjà utilisée.';
            $this->app->response()->status(422);
            $this->rendreFormulaire($data, $erreurs);
            return;
        }

        $_SESSION['user']['nom'] = $data['nom'];
        $_SESSION['user']['email'] = $data['email'];
        Flash::set('succes', 'Votre profil a été mis à jour.');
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
}
