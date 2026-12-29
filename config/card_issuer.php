<?php
declare(strict_types=1);

require_once BASE_PATH . '/app/Services/CardIssuerInterface.php';
require_once BASE_PATH . '/app/Services/MockCardIssuer.php';

use VCCHub\Services\CardIssuerInterface;
use VCCHub\Services\MockCardIssuer;

/**
 * Production issuer adapters must only be enabled after signed programme
 * approval, sandbox certification, and an explicit production configuration.
 */
function card_issuer(): CardIssuerInterface
{
    $issuer = strtolower(getenv('CARD_ISSUER') ?: 'mock');
    $mode = strtolower(getenv('CARD_ISSUER_MODE') ?: 'sandbox');

    if ($mode !== 'sandbox' || $issuer !== 'mock') {
        throw new RuntimeException(
            'Live card issuing is disabled. Complete issuer onboarding and implement an approved adapter first.'
        );
    }

    return new MockCardIssuer();
}
