<?php

namespace app\controllers;

use app\models\UtilisateurModel;
use app\models\JournalModel;
use app\utils\Csrf;
use app\utils\Flash;
use flight\Engine;
use Tracy\Debugger;

class AuthController
{
    private const DUREE_JETON_REINITIALISATION = 1800;

    protected Engine $app;
    private UtilisateurModel $utilisateurs;
    private JournalModel $journal;

    public function __construct($app)
    {
        $this->app = $app;
        $this->utilisateurs = new UtilisateurModel($app->db());
        $this->journal = new JournalModel($app->db());
    }

    /** GET /inscription */
    public function afficherInscription(): void
    {
        if (!empty($_SESSION['user'])) {
            $this->app->redirect('/');
            return;
        }
        $this->rendreInscription(['nom' => '', 'email' => ''], []);
    }

    /** POST /inscription */
    public function inscrire(): void
    {
        if (!empty($_SESSION['user'])) {
            $this->app->redirect('/');
            return;
        }

        $data = $this->app->request()->data;

        // 1. Jeton CSRF
        if (!Csrf::verify($data->csrf ?? null)) {
            Flash::set('erreur', "Votre session a expiré. Merci de réessayer.");
            $this->app->redirect('/inscription');
            return;
        }

        // 2. Lecture des champs. Le rôle n'est JAMAIS lu depuis le formulaire.
        $saisie = [
            'nom'   => trim((string) ($data->nom ?? '')),
            'email' => mb_strtolower(trim((string) ($data->email ?? ''))),
        ];
        $motDePasse   = (string) ($data->mot_de_passe ?? '');
        $confirmation = (string) ($data->confirmation ?? '');

        // 3. Validation serveur, message précis champ par champ
        $erreurs = [];

        if ($saisie['nom'] === '') {
            $erreurs['nom'] = "Le nom est obligatoire.";
        } elseif (mb_strlen($saisie['nom']) < 2) {
            $erreurs['nom'] = "Le nom doit contenir au moins 2 caractères.";
        } elseif (mb_strlen($saisie['nom']) > 100) {
            $erreurs['nom'] = "Le nom ne doit pas dépasser 100 caractères.";
        }

        if ($saisie['email'] === '') {
            $erreurs['email'] = "L'adresse e-mail est obligatoire.";
        } elseif (mb_strlen($saisie['email']) > 255 || !filter_var($saisie['email'], FILTER_VALIDATE_EMAIL)) {
            $erreurs['email'] = "L'adresse e-mail n'est pas valide.";
        }

        if ($motDePasse === '') {
            $erreurs['mot_de_passe'] = "Le mot de passe est obligatoire.";
        } elseif (strlen($motDePasse) < 8) {
            $erreurs['mot_de_passe'] = "Le mot de passe doit contenir au moins 8 caractères.";
        } elseif (strlen($motDePasse) > 72) {
            // password_hash (bcrypt) ignore au-delà de 72 octets
            $erreurs['mot_de_passe'] = "Le mot de passe ne doit pas dépasser 72 caractères.";
        }

        if ($motDePasse !== '' && $motDePasse !== $confirmation) {
            $erreurs['confirmation'] = "Les deux mots de passe ne sont pas identiques.";
        }

        // 4. E-mail déjà utilisé ?
        if (!isset($erreurs['email']) && $this->utilisateurs->emailExiste($saisie['email'])) {
            $erreurs['email'] = "Cette adresse e-mail est déjà utilisée.";
        }

        if ($erreurs) {
            // La saisie est conservée, sauf les mots de passe
            $this->rendreInscription($saisie, $erreurs);
            return;
        }

        // 5. Création du compte (le modèle fixe le rôle et la langue)
        try {
            $this->utilisateurs->creerLecteur($saisie['nom'], $saisie['email'], $motDePasse);
        } catch (\DomainException $e) {
            // Deux inscriptions simultanées avec le même e-mail : la contrainte UNIQUE tranche
            $erreurs['email'] = "Cette adresse e-mail est déjà utilisée.";
            $this->rendreInscription($saisie, $erreurs);
            return;
        } catch (\Throwable $e) {
            $this->erreurTechnique($e);
            return;
        }

        // 6. Succès : message flash puis redirection (évite le double envoi au rafraîchissement)
        Flash::set('succes', "Compte créé. Vous pouvez maintenant vous connecter.");
        $this->app->redirect('/connexion');
    }

    /** GET /connexion */
    public function afficherConnexion(): void
    {
        if (!empty($_SESSION['user'])) {
            $this->app->redirect('/');
            return;
        }
        $this->rendreConnexion('', []);
    }

    /** POST /connexion */
    public function connecter(): void
    {
        if (!empty($_SESSION['user'])) {
            $this->app->redirect('/');
            return;
        }

        $data = $this->app->request()->data;

        if (!Csrf::verify($data->csrf ?? null)) {
            Flash::set('erreur', "Votre session a expiré. Merci de réessayer.");
            $this->app->redirect('/connexion');
            return;
        }

        $email      = mb_strtolower(trim((string) ($data->email ?? '')));
        $motDePasse = (string) ($data->mot_de_passe ?? '');

        $erreurs = [];
        if ($email === '') {
            $erreurs['email'] = "L'adresse e-mail est obligatoire.";
        }
        if ($motDePasse === '') {
            $erreurs['mot_de_passe'] = "Le mot de passe est obligatoire.";
        }
        if ($erreurs) {
            $this->rendreConnexion($email, $erreurs);
            return;
        }

        try {
            $utilisateur = $this->utilisateurs->trouverParEmail($email);

            // Compte temporairement bloqué : on ne teste même pas le mot de passe
            if ($utilisateur && $this->utilisateurs->estBloque($utilisateur)) {
                $minutes = $this->utilisateurs->minutesRestantes($utilisateur);
                $this->journaliserEchecConnexion($utilisateur, $email, false, 'compte bloqué');
                Flash::set('erreur', "Trop de tentatives échouées. Réessayez dans $minutes minute(s).");
                $this->rendreConnexion($email, []);
                return;
            }

            if ($utilisateur) {
                $valide = password_verify($motDePasse, $utilisateur['mot_de_passe']);
            } else {
                // E-mail inconnu : on fait un calcul de hachage pour que le temps de réponse
                // ne révèle pas si le compte existe
                password_hash($motDePasse, PASSWORD_DEFAULT);
                $valide = false;
            }

            if (!$valide) {
                $this->journaliserEchecConnexion($utilisateur, $email, $utilisateur !== null);
                // Message unique : on ne dit jamais si c'est l'e-mail ou le mot de passe
                Flash::set('erreur', "E-mail ou mot de passe incorrect.");
                $this->rendreConnexion($email, []);
                return;
            }

            // Mot de passe correct, mais compte désactivé par l'administrateur
            if ((int) $utilisateur['actif'] !== 1) {
                $this->journaliserEchecConnexion($utilisateur, $email, false, 'compte désactivé');
                Flash::set('erreur', "Ce compte est désactivé. Contactez l'administrateur.");
                $this->rendreConnexion($email, []);
                return;
            }

            $id = (int) $utilisateur['id'];
            $this->utilisateurs->reinitialiserEchecs($id);
            $this->utilisateurs->rehacherSiNecessaire($id, $motDePasse, $utilisateur['mot_de_passe']);
        } catch (\Throwable $e) {
            $this->erreurTechnique($e, '/connexion');
            return;
        }

        // Connexion réussie : nouvel identifiant de session (contre la fixation de session)
        session_regenerate_id(true);
        unset($_SESSION['csrf']);
        $_SESSION['user'] = [
            'id'    => $id,
            'nom'   => $utilisateur['nom'],
            'email' => $utilisateur['email'],
            'role'  => $utilisateur['role'], // le rôle vient de la base, jamais du client
        ];
        $_SESSION['derniere_activite'] = time();

        Flash::set('succes', "Bienvenue, " . $utilisateur['nom'] . ".");
        $this->app->redirect('/');
    }

    /** GET /mot-de-passe-oublie */
    public function afficherDemandeReinitialisation(): void
    {
        if (!empty($_SESSION['user'])) {
            $this->app->redirect('/');
            return;
        }

        $this->rendreDemandeReinitialisation('', []);
    }

    /** POST /mot-de-passe-oublie */
    public function demanderReinitialisation(): void
    {
        if (!empty($_SESSION['user'])) {
            $this->app->redirect('/');
            return;
        }

        $data = $this->app->request()->data;
        if (!Csrf::verify($data->csrf ?? null)) {
            Flash::set('erreur', "Votre session a expiré. Merci de réessayer.");
            $this->app->redirect('/mot-de-passe-oublie');
            return;
        }

        $email = mb_strtolower(trim((string) ($data->email ?? '')));
        $erreurs = [];
        if ($email === '') {
            $erreurs['email'] = "L'adresse e-mail est obligatoire.";
        } elseif (mb_strlen($email) > 255 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erreurs['email'] = "L'adresse e-mail n'est pas valide.";
        }

        if ($erreurs !== []) {
            $this->rendreDemandeReinitialisation($email, $erreurs);
            return;
        }

        try {
            $autorisee = $this->utilisateurs->enregistrerDemandeReinitialisation(hash('sha256', $email));
            $utilisateur = $autorisee ? $this->utilisateurs->trouverParEmail($email) : null;

            if ($utilisateur !== null) {
                $jeton = bin2hex(random_bytes(32));
                $hachage = hash('sha256', $jeton);
                $expiration = gmdate('Y-m-d H:i:s', time() + self::DUREE_JETON_REINITIALISATION);

                $this->utilisateurs->enregistrerJetonReinitialisation(
                    (int) $utilisateur['id'],
                    $hachage,
                    $expiration
                );
                $this->ecrireLienReinitialisation($email, $jeton);
            }
        } catch (\Throwable $e) {
            $this->erreurTechnique($e, '/mot-de-passe-oublie');
            return;
        }

        Flash::set(
            'info',
            "Si un compte est associé à cette adresse, un lien de réinitialisation sera envoyé."
        );
        $this->app->redirect('/mot-de-passe-oublie');
    }

    /** GET /mot-de-passe/reinitialiser */
    public function afficherReinitialisation(): void
    {
        if (!empty($_SESSION['user'])) {
            $this->app->redirect('/');
            return;
        }

        $this->app->response()->header('Referrer-Policy', 'no-referrer');
        $this->app->response()->header('Cache-Control', 'no-store, private');
        $this->app->response()->header('X-Robots-Tag', 'noindex, nofollow');

        $requete = $this->app->request()->query->getData();
        $jeton = $requete['token'] ?? '';
        $valide = false;
        try {
            $valide = is_string($jeton)
                && preg_match('/\A[a-f0-9]{64}\z/', $jeton) === 1
                && $this->utilisateurs->trouverIdParJetonReinitialisation(hash('sha256', $jeton)) !== null;
        } catch (\Throwable $e) {
            $this->erreurTechnique($e, '/mot-de-passe-oublie');
            return;
        }

        $this->rendreReinitialisation(
            is_string($jeton) ? $jeton : '',
            $valide,
            [],
            $valide ? '' : "Ce lien est invalide ou a expiré. Vous pouvez demander un nouveau lien."
        );
    }

    /** POST /mot-de-passe/reinitialiser */
    public function reinitialiserMotDePasse(): void
    {
        if (!empty($_SESSION['user'])) {
            $this->app->redirect('/');
            return;
        }

        $data = $this->app->request()->data;
        if (!Csrf::verify($data->csrf ?? null)) {
            Flash::set('erreur', "Votre session a expiré. Merci de réessayer.");
            $this->app->redirect('/mot-de-passe-oublie');
            return;
        }

        $jeton = $data->token ?? '';
        $motDePasse = (string) ($data->mot_de_passe ?? '');
        $confirmation = (string) ($data->confirmation ?? '');
        $valide = false;
        try {
            $valide = is_string($jeton)
                && preg_match('/\A[a-f0-9]{64}\z/', $jeton) === 1
                && $this->utilisateurs->trouverIdParJetonReinitialisation(hash('sha256', $jeton)) !== null;
        } catch (\Throwable $e) {
            $this->erreurTechnique($e, '/mot-de-passe-oublie');
            return;
        }

        if (!$valide) {
            $this->rendreReinitialisation(
                is_string($jeton) ? $jeton : '',
                false,
                [],
                "Ce lien est invalide ou a expiré. Vous pouvez demander un nouveau lien."
            );
            return;
        }

        $erreurs = [];
        if ($motDePasse === '') {
            $erreurs['mot_de_passe'] = "Le mot de passe est obligatoire.";
        } elseif (strlen($motDePasse) < 8) {
            $erreurs['mot_de_passe'] = "Le mot de passe doit contenir au moins 8 caractères.";
        } elseif (strlen($motDePasse) > 72) {
            $erreurs['mot_de_passe'] = "Le mot de passe ne doit pas dépasser 72 caractères.";
        }

        if ($motDePasse !== '' && $motDePasse !== $confirmation) {
            $erreurs['confirmation'] = "Les deux mots de passe ne sont pas identiques.";
        }

        if ($erreurs !== []) {
            $this->rendreReinitialisation($jeton, true, $erreurs);
            return;
        }

        try {
            $reinitialise = $this->utilisateurs->reinitialiserMotDePasseAvecJeton(
                hash('sha256', $jeton),
                $motDePasse
            );
        } catch (\Throwable $e) {
            $this->erreurTechnique($e, '/mot-de-passe-oublie');
            return;
        }

        if (!$reinitialise) {
            $this->rendreReinitialisation(
                $jeton,
                false,
                [],
                "Ce lien est invalide ou a expiré. Vous pouvez demander un nouveau lien."
            );
            return;
        }

        Flash::set('succes', "Votre mot de passe a été modifié. Vous pouvez vous connecter.");
        $this->app->redirect('/connexion');
    }

    private function rendreConnexion(string $email, array $erreurs): void
    {
        $this->app->render('connexion', [
            'titre'   => 'Connexion',
            'email'   => $email,
            'erreurs' => $erreurs,
            'csrf'    => Csrf::token(),
            'flash'   => Flash::consume(),
            'nonce'   => $this->app->get('csp_nonce'),
        ]);
    }

    private function journaliserEchecConnexion(
        ?array $utilisateur,
        string $email,
        bool $incrementeTentatives,
        string $precision = ''
    ): void {
        $idUtilisateur = $utilisateur !== null ? (int) $utilisateur['id'] : null;
        $cible = $idUtilisateur !== null
            ? 'utilisateur #' . $idUtilisateur
            : 'adresse_sha256:' . hash('sha256', $email);
        if ($precision !== '') {
            $cible .= ' (' . $precision . ')';
        }

        $this->journal->executerEtEnregistrer(
            $idUtilisateur,
            'connexion_echouee',
            $cible,
            function () use ($idUtilisateur, $incrementeTentatives): bool {
                if ($incrementeTentatives && $idUtilisateur !== null) {
                    $this->utilisateurs->enregistrerEchec($idUtilisateur);
                }

                return true;
            }
        );
    }

    private function rendreDemandeReinitialisation(string $email, array $erreurs): void
    {
        $this->app->render('mot-de-passe-oublie', [
            'titre'   => 'Mot de passe oublié',
            'email'   => $email,
            'erreurs' => $erreurs,
            'csrf'    => Csrf::token(),
            'flash'   => Flash::consume(),
            'nonce'   => $this->app->get('csp_nonce'),
        ]);
    }

    private function rendreReinitialisation(string $jeton, bool $valide, array $erreurs, string $message = ''): void
    {
        $this->app->render('mot-de-passe-reinitialiser', [
            'titre'   => 'Réinitialiser le mot de passe',
            'token'   => $jeton,
            'valide'  => $valide,
            'erreurs' => $erreurs,
            'message' => $message,
            'csrf'    => Csrf::token(),
            'flash'   => Flash::consume(),
            'nonce'   => $this->app->get('csp_nonce'),
        ]);
    }

    private function ecrireLienReinitialisation(string $email, string $jeton): void
    {
        $repertoire = dirname(__DIR__) . '/log';
        if (!is_dir($repertoire) && !mkdir($repertoire, 0700, true) && !is_dir($repertoire)) {
            throw new \RuntimeException('Impossible de créer le répertoire des liens de réinitialisation.');
        }

        $fichier = $repertoire . '/password-reset.log';
        $ligne = json_encode([
            'date_utc' => gmdate(DATE_ATOM),
            'destinataire' => $email,
            'lien' => '/mot-de-passe/reinitialiser?token=' . $jeton,
        ], JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR) . PHP_EOL;

        if (file_put_contents($fichier, $ligne, FILE_APPEND | LOCK_EX) === false
            || !chmod($fichier, 0600)) {
            throw new \RuntimeException('Impossible d’écrire le lien de réinitialisation dans le journal privé.');
        }
    }

    /** POST /deconnexion (en POST + CSRF : un simple lien ne doit pas pouvoir déconnecter) */
    public function deconnecter(): void
    {
        if (empty($_SESSION['user'])) {
            $this->app->redirect('/connexion');
            return;
        }

        if (!Csrf::verify($this->app->request()->data->csrf ?? null)) {
            Flash::set('erreur', "Action refusée. Merci de réessayer.");
            $this->app->redirect('/');
            return;
        }

        // Destruction complète de la session et du cookie
        $_SESSION = [];
        $cookie = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires'  => time() - 3600,
            'path'     => $cookie['path'],
            'secure'   => $cookie['secure'],
            'httponly' => $cookie['httponly'],
            'samesite' => $cookie['samesite'],
        ]);
        session_destroy();

        // Nouvelle session vide, juste pour porter le message de confirmation
        session_start();
        session_regenerate_id(true);
        Flash::set('succes', "Vous êtes déconnecté.");
        $this->app->redirect('/connexion');
    }

    private function rendreInscription(array $saisie, array $erreurs): void
    {
        $this->app->render('inscription', [
            'titre'   => 'Inscription',
            'saisie'  => $saisie,
            'erreurs' => $erreurs,
            'csrf'    => Csrf::token(),
            'flash'   => Flash::consume(),
            'nonce'   => $this->app->get('csp_nonce'),
        ]);
    }

    /** Détail technique dans le log, message clair pour l'utilisateur. */
    private function erreurTechnique(\Throwable $e, string $retour = '/inscription'): void
    {
        Debugger::log($e, Debugger::ERROR);
        Flash::set('erreur', "Une erreur est survenue. Merci de réessayer dans un instant.");
        $this->app->redirect($retour);
    }
}