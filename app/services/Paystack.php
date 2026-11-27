<?php
declare(strict_types=1);
namespace App\Services;

final class Paystack
{
    public function __construct(private string $secret) {}

    public function banks(string $country = 'nigeria', bool $payWithBankTransfer = false): array
    {
        $url = 'https://api.paystack.co/bank?' . http_build_query([
            'country' => $country,
            'pay_with_bank_transfer' => $payWithBankTransfer ? 'true' : 'false',
        ]);

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 12,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $this->secret,
                'Accept: application/json',
            ],
        ]);

        $body = curl_exec($ch);
        $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($status !== 200 || !is_string($body)) {
            return ['ok' => false, 'error' => $curlError !== '' ? $curlError : 'Unable to fetch Nigerian banks.', 'banks' => []];
        }

        $json = json_decode($body, true);
        if (!is_array($json) || !($json['status'] ?? false) || !is_array($json['data'] ?? null)) {
            return ['ok' => false, 'error' => $json['message'] ?? 'Unable to fetch Nigerian banks.', 'banks' => []];
        }

        $banks = [];
        foreach ($json['data'] as $bank) {
            if (!isset($bank['name'], $bank['code'])) continue;
            if (!($bank['active'] ?? true)) continue;
            $banks[] = [
                'name' => (string) $bank['name'],
                'code' => (string) $bank['code'],
                'slug' => (string) ($bank['slug'] ?? ''),
            ];
        }

        return ['ok' => true, 'error' => null, 'banks' => $banks];
    }

    public function resolve(string $account, string $bankCode): ?string
    {
        $ch = curl_init('https://api.paystack.co/bank/resolve?' . http_build_query([
            'account_number' => $account,
            'bank_code' => $bankCode,
        ]));
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 12,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $this->secret,
                'Accept: application/json',
            ],
        ]);
        $body = curl_exec($ch);
        $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($status !== 200 || !is_string($body)) return null;
        $json = json_decode($body, true);
        return ($json['status'] ?? false) ? ($json['data']['account_name'] ?? null) : null;
    }
}