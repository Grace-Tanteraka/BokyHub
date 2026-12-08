<?php

declare(strict_types=1);

namespace app\utils;

/**
 * Construit les adresses d'une liste (tri, filtres, pagination) en conservant
 * les paramètres déjà présents, pour que l'état de la liste reste dans l'adresse.
 */
final class ListeUrl
{
    /**
     * @param array<string, mixed> $params     paramètres actuels (recherche, filtres, tri, page)
     * @param array<string, mixed> $remplaces  paramètres à changer pour ce lien
     */
    public static function build(string $base, array $params, array $remplaces = []): string
    {
        $tous = array_merge($params, $remplaces);

        // On retire les valeurs vides et la page 1 pour garder des adresses courtes
        $tous = array_filter(
            $tous,
            static fn($valeur, $cle) => $valeur !== null && $valeur !== '' && !($cle === 'page' && (int) $valeur === 1),
            ARRAY_FILTER_USE_BOTH
        );

        $query = http_build_query($tous);

        return $base . ($query !== '' ? '?' . $query : '');
    }
}
