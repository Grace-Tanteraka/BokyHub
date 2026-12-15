<?php

declare(strict_types=1);

namespace app\presenters;

class CommandePresenterV2
{
    public static function presenter(array $c): array
    {
        $montantBrut = $c['montant_total'] ?? $c['total_price'] ?? $c['montant'] ?? 0;

        return [
            'id'            => (int) ($c['id'] ?? 0),
            'client'        => (string) ($c['utilisateur_nom'] ?? $c['client'] ?? ''),
            'montant'       => [
                'valeur' => (int) round((float) $montantBrut),
                'devise' => 'MGA',
            ],
            'statut'        => (string) ($c['status'] ?? $c['statut'] ?? ''),
            'date_commande' => (string) ($c['date_emprunt'] ?? $c['date_cmd'] ?? ''),
        ];
    }
}
