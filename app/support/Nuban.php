<?php
declare(strict_types=1);
namespace App\Support;

final class Nuban
{
    private const WEIGHTS = [3, 7, 3, 1, 3, 7, 3, 1, 3, 7, 3, 7];

    public static function isValid(string $account, string $bankCode): bool
    {
        if (!preg_match('/^\d{10}$/', $account) || !preg_match('/^\d{3}$/', $bankCode)) {
            return false;
        }
        $digits = substr($account, 0, 9) . $bankCode;
        $sum = 0;
        foreach (self::WEIGHTS as $i => $w) {
            $sum += (int) $digits[$i] * $w;
        }
        $check = 10 - ($sum % 10);
        return (int) $account[9] === ($check === 10 ? 0 : $check);
    }
}