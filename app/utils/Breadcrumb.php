<?php

declare(strict_types=1);

namespace app\utils;

final class Breadcrumb
{
    /**
     * @return array<int, array{label: string, url: ?string}>
     */
    public static function forPath(string $path, ?string $returnUrl = null): array
    {
        $path = '/' . trim($path, '/');
        $path = $path === '/' ? '/' : rtrim($path, '/');

        if ($path === '/profil/modifier') {
            return self::trail('/profil', 'Mon profil', 'Modifier mes informations');
        }
        if ($path === '/profil/mot-de-passe') {
            return self::trail('/profil', 'Mon profil', 'Changer mon mot de passe');
        }

        if (preg_match('~\A/corbeille/livres/([1-9][0-9]*)/supprimer-definitivement\z~', $path, $matches)) {
            return self::trail('/corbeille', 'Corbeille', 'Supprimer définitivement le livre #' . $matches[1]);
        }

        $resources = [
            'livres' => ['Livres', 'du livre', 'le livre', 'Ajouter un livre'],
            'emprunts' => ['Emprunts', 'de l’emprunt', 'l’emprunt', 'Créer un emprunt'],
            'categories' => ['Catégories', 'de la catégorie', 'la catégorie', 'Créer une catégorie'],
            'etats-exemplaires' => ['États des exemplaires', 'de l’état', 'l’état', 'Créer un état'],
            'exemplaires' => ['Exemplaires', 'de l’exemplaire', 'l’exemplaire', 'Créer un exemplaire'],
            'langues' => ['Langues', 'de la langue', 'la langue', 'Créer une langue'],
            'utilisateurs' => ['Utilisateurs', 'de l’utilisateur', 'l’utilisateur', 'Créer un utilisateur'],
            'roles' => ['Rôles', 'du rôle', 'le rôle', 'Créer un rôle'],
            'journaux' => ['Journaux', 'de l’entrée de journal', 'l’entrée de journal', 'Créer une entrée de journal'],
        ];

        if (preg_match('~\A/([a-z-]+)/(creer|[1-9][0-9]*)(?:/(modifier|supprimer))?\z~', $path, $matches) !== 1) {
            return [];
        }

        $resource = $resources[$matches[1]] ?? null;
        if ($resource === null) {
            return [];
        }

        [$label, $detailLabel, $objetLabel, $libelleCreation] = $resource;
        $parentUrl = $matches[1] === 'livres'
            ? self::validatedBookListUrl($returnUrl) ?? '/livres'
            : '/' . $matches[1];

        if ($matches[2] === 'creer') {
            $currentLabel = $libelleCreation;
        } elseif (($matches[3] ?? '') === 'modifier') {
            $currentLabel = 'Modifier ' . $objetLabel . ' #' . $matches[2];
        } elseif (($matches[3] ?? '') === 'supprimer') {
            $currentLabel = 'Confirmer la suppression ' . $detailLabel . ' #' . $matches[2];
        } else {
            $currentLabel = 'Détail ' . $detailLabel . ' #' . $matches[2];
        }

        return self::trail($parentUrl, $label, $currentLabel);
    }

    public static function validatedBookListUrl(mixed $returnUrl): ?string
    {
        if (!is_string($returnUrl) || strlen($returnUrl) > 2000) {
            return null;
        }

        $parts = parse_url($returnUrl);
        if ($parts === false
            || ($parts['path'] ?? null) !== '/livres'
            || isset($parts['scheme'])
            || isset($parts['host'])
            || isset($parts['fragment'])) {
            return null;
        }

        $query = [];
        parse_str($parts['query'] ?? '', $query);
        $allowed = ['q', 'categorie', 'statut', 'annee_min', 'annee_max', 'prix_min', 'prix_max', 'tri', 'ordre', 'page'];
        $query = array_intersect_key($query, array_flip($allowed));

        foreach ($query as $key => $value) {
            if (!is_scalar($value)) {
                unset($query[$key]);
            }
        }

        return ListeUrl::build('/livres', $query);
    }

    /**
     * @return array<int, array{label: string, url: ?string}>
     */
    private static function trail(string $parentUrl, string $parentLabel, string $currentLabel): array
    {
        return [
            ['label' => 'Accueil', 'url' => '/'],
            ['label' => $parentLabel, 'url' => $parentUrl],
            ['label' => $currentLabel, 'url' => null],
        ];
    }
}
