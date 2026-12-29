<?php
declare(strict_types=1);

namespace VCCHub\Services;

/**
 * Local demonstration adapter. It never contacts a bank or card network
 * and must never be used for live funds or represented as a real card.
 */
final class MockCardIssuer implements CardIssuerInterface
{
    public function createCardholder(string $customerReference, array $verifiedProfile): array
    {
        return [
            'mode' => 'sandbox',
            'id' => 'mock_ch_' . substr(hash('sha256', $customerReference), 0, 12),
            'status' => 'demo_only',
        ];
    }

    public function createVirtualCard(string $providerCardholderId, array $options = []): array
    {
        return [
            'mode' => 'sandbox',
            'id' => 'mock_card_' . bin2hex(random_bytes(5)),
            'status' => 'demo_only',
            'brand' => 'DEMO',
            'last4' => '4242',
            'currency' => 'USD',
            'cardholder_id' => $providerCardholderId,
            'message' => 'Simulation only. No payment credential or spending capability exists.',
        ];
    }

    public function getCard(string $providerCardId): array
    {
        return ['id' => $providerCardId, 'status' => 'demo_only', 'last4' => '4242'];
    }

    public function freezeCard(string $providerCardId): array
    {
        return ['id' => $providerCardId, 'status' => 'demo_frozen'];
    }

    public function unfreezeCard(string $providerCardId): array
    {
        return ['id' => $providerCardId, 'status' => 'demo_only'];
    }

    public function terminateCard(string $providerCardId): array
    {
        return ['id' => $providerCardId, 'status' => 'demo_terminated'];
    }
}
