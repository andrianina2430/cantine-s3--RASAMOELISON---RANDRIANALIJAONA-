<?php

declare(strict_types=1);

namespace App;

use DateTimeImmutable;

final class Dates
{
    public static function lire(string $texte): ?DateTimeImmutable
    {
        $d = DateTimeImmutable::createFromFormat('!Y-m-d', $texte);

        return ($d !== false && $d->format('Y-m-d') === $texte) ? $d : null;
    }

    public static function ecart(DateTimeImmutable $a, DateTimeImmutable $b): int
    {
        return (int) $a->diff($b)->format('%r%a');
    }
}
