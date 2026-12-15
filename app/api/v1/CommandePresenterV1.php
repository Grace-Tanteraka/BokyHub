<?php

declare(strict_types=1);

namespace app\api\v1;

final class CommandePresenterV1
{
    /**
     * @param array<string, mixed> $row
     * @return array<string, mixed>
     */
    public static function presenter(array $c): array
    {
        return $c;
    }
}