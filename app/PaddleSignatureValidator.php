<?php

namespace App;

use Illuminate\Http\Request;
use Spatie\WebhookClient\SignatureValidator\SignatureValidator;
use Spatie\WebhookClient\WebhookConfig;

class PaddleSignatureValidator implements SignatureValidator
{
    private const SIGNATURE_HEADER = 'Paddle-Signature';
    public function isValid(Request $request, WebhookConfig $config): bool
    {
        // Get Paddle-Signature header and signing secret
        $signatureHeader = $request->header(self::SIGNATURE_HEADER);
        $signingSecret = $config->signingSecret;
        $rawRequestBody = $request->getContent(); // Get the raw body string

        if (empty($signatureHeader) || empty($signingSecret) || empty($rawRequestBody)) {
            return false;
        }

        // Extract timestamp and signature from the header
        // Format: t=TIMESTAMP;h1=SIGNATURE
        if(! preg_match('/t=([^,]+);h1=([^,]+)/', $signatureHeader, $matches)) {
            return false;
        }

        $timestamp = $matches[1] ?? '';
        $expectedSignature = $matches[2] ?? '';

        // Build the signed payload: timestamp + colon (:) + raw body
        // The rawRequestBody here MUST be an exact, unformatted JSON string.
        $signedPayload = $timestamp. ':' . $rawRequestBody;

        // Hash signed payload using HMAC SHA256 and the secret key
        $calculatedSignature = hash_hmac('sha256', $signedPayload, $signingSecret);

        // Debugging hint: Log or dump $expectedSignature and $calculatedSignature here
        // to see the mismatch, but we'll try to fix it first.

        return hash_equals($expectedSignature, $calculatedSignature);
    }
}
