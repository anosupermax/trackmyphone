<?php

namespace App\Services;

use App\Models\PhoneReport;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class PaystackService
{
    public function initialize(PhoneReport $report, string $reference, string $callbackUrl): string
    {
        try {
            $response = $this->client()->post('/transaction/initialize', [
                'email' => $report->customer_email,
                'amount' => $this->amountInKobo(),
                'reference' => $reference,
                'callback_url' => $callbackUrl,
                'currency' => 'NGN',
                'metadata' => [
                    'report_id' => $report->id,
                    'report_code' => $report->report_code,
                    'user_id' => $report->user_id,
                ],
            ]);
        } catch (ConnectionException $exception) {
            throw new RuntimeException('Could not reach Paystack: '.$exception->getMessage(), 0, $exception);
        }

        $authorizationUrl = $response->json('data.authorization_url');

        if (! $response->successful() || $response->json('status') !== true || ! is_string($authorizationUrl) || $authorizationUrl === '') {
            throw new RuntimeException('Paystack could not start the payment: '.($response->json('message') ?? 'unknown error'));
        }

        return $authorizationUrl;
    }

    public function verify(string $reference, PhoneReport $report): array
    {
        try {
            $response = $this->client()->get('/transaction/verify/'.rawurlencode($reference));
        } catch (ConnectionException $exception) {
            throw new RuntimeException('Could not reach Paystack: '.$exception->getMessage(), 0, $exception);
        }

        $data = $response->json('data');

        if (! $response->successful() || $response->json('status') !== true || ! is_array($data)) {
            throw new RuntimeException('Paystack could not verify the payment: '.($response->json('message') ?? 'unknown error'));
        }

        if (($data['status'] ?? null) !== 'success') {
            throw new RuntimeException('Payment was not successful.');
        }

        if ((int) ($data['amount'] ?? 0) !== $this->amountInKobo()) {
            throw new RuntimeException('Payment amount does not match the tracking fee.');
        }

        if (($data['currency'] ?? 'NGN') !== 'NGN') {
            throw new RuntimeException('Payment currency is not supported.');
        }

        if (($data['reference'] ?? null) !== $reference) {
            throw new RuntimeException('Payment reference does not match.');
        }

        $metadata = $data['metadata'] ?? null;

        if (is_string($metadata)) {
            $metadata = json_decode($metadata, true);
        }

        if (is_array($metadata) && isset($metadata['report_id']) && (int) $metadata['report_id'] !== (int) $report->id) {
            throw new RuntimeException('Payment metadata does not match this report.');
        }

        return $data;
    }

    public function amountInKobo(): int
    {
        return PhoneReport::TRACKING_FEE * 100;
    }

    private function client(): PendingRequest
    {
        $secret = trim((string) config('services.paystack.secret'));

        if ($secret === '') {
            throw new RuntimeException('Paystack secret key is not configured.');
        }

        return Http::baseUrl($this->baseUrl())
            ->withToken($secret)
            ->acceptJson()
            ->asJson()
            ->timeout(20);
    }

    private function baseUrl(): string
    {
        return rtrim((string) config('services.paystack.base_url', 'https://api.paystack.co'), '/');
    }
}
