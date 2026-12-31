<?php

namespace App\Services\Tygo;

use DateTimeImmutable;
use DateTimeZone;
use InvalidArgumentException;

final class ApiRules
{
    public static function months(string $from, string $to, string $today): array
    {
        $zone = new DateTimeZone('America/Lima');
        $parse = static function (string $s) use ($zone): DateTimeImmutable {
            $d = DateTimeImmutable::createFromFormat('!Y-m-d', $s, $zone);
            if (!$d || $d->format('Y-m-d') !== $s) {
                throw new InvalidArgumentException('Fecha inválida.');
            }
            return $d;
        };
        $a = $parse($from); $b = $parse($to); $now = $parse($today);
        if ($a > $b || $b > $now || $a->diff($b)->days > 365) {
            throw new InvalidArgumentException('El período debe ser válido, no futuro y de hasta 366 días.');
        }
        $first = $a->modify('first day of this month');
        $last = $b->modify('first day of this month');
        $months = [];
        for ($m = $first; $m <= $last; $m = $m->modify('first day of next month')) {
            $months[] = [
                'month' => $m->format('Y-m'),
                'from' => max($from, $m->format('Y-m-d')),
                'to' => min($to, $m->modify('last day of this month')->format('Y-m-d')),
            ];
        }
        return $months;
    }

    public static function normalize(string $value): string
    {
        $value = mb_strtolower($value, 'UTF-8');
        $value = strtr($value, ['á'=>'a','é'=>'e','í'=>'i','ó'=>'o','ú'=>'u','ü'=>'u']);
        return trim(preg_replace('/[^\p{L}\p{N}]+/u', ' ', $value) ?? '');
    }

    public static function matches(string $query, array $fields): bool
    {
        $q = self::normalize($query);
        if ($q === '') return trim($query) === '';
        $target = self::normalize(implode(' ', array_map('strval', $fields)));
        foreach (explode(' ', $q) as $word) {
            if (!str_contains($target, $word)) return false;
        }
        return true;
    }

    public static function acceptedStatus(string $status): bool
    {
        return self::normalize($status) === 'documento aceptado por sunat';
    }

    public static function validToken(string $token): bool
    {
        return preg_match('/\Atygoc_[a-f0-9]{64}\z/D', $token) === 1;
    }
}
