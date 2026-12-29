<?php
declare(strict_types=1);

namespace VCCHub\Services;

interface CardIssuerInterface
{
    /** Create a provider-side cardholder using an issuer-approved KYC reference. */
    public function createCardholder(string $customerReference, array $verifiedProfile): array;

    /** Request a virtual card. Production implementations must enforce issuer eligibility. */
    public function createVirtualCard(string $providerCardholderId, array $options = []): array;

    /** Return non-sensitive card metadata only. */
    public function getCard(string $providerCardId): array;

    public function freezeCard(string $providerCardId): array;

    public function unfreezeCard(string $providerCardId): array;

    public function terminateCard(string $providerCardId): array;
}
