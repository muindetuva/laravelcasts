<?php

namespace App;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Spatie\WebhookClient\SignatureValidator\SignatureValidator;
use Spatie\WebhookClient\WebhookConfig;

class PaddleSignatureValidator implements SignatureValidator
{
    public function isValid(Request $request, WebhookConfig $config): bool
    {
        $signatureHeader = $request->header('Paddle-Signature');
        $signingSecret = $config->signingSecret;
        $rawRequestBody = $request->getContent();

        // 1. Log the incoming data (Inspect this in storage/logs/laravel.log)
        Log::info('--- PADDLE DEBUG START ---');
        Log::info('Secret Used: '.$signingSecret); // Check if this matches your .env
        Log::info('Header Received: '.$signatureHeader);
        Log::info('Raw Body Length: '.strlen($rawRequestBody));
        Log::info('Raw Body Snippet: '.$rawRequestBody); // check for newlines/spaces

        if (empty($signatureHeader) || empty($signingSecret)) {
            return false;
        }

        // Parse Header
        $components = [];
        foreach (explode(';', $signatureHeader) as $part) {
            if (str_contains($part, '=')) {
                [$key, $value] = explode('=', $part, 2);
                $components[trim($key)] = trim($value);
            }
        }
        $timestamp = $components['ts'] ?? '';
        $signature = $components['h1'] ?? '';
        Log::info('Timestamp: '.$timestamp);
        Log::info('Signature: '.$signature);

        // Build Payload
        $signedPayload = $timestamp.':'.$rawRequestBody;
        Log::info('Signed payload: '.$signedPayload);

        // Calculate
        $calculatedSignature = hash_hmac('sha256', $signedPayload, $signingSecret);

        Log::info('Expected: '.$signature);
        Log::info('Calculated: '.$calculatedSignature);
        Log::info('Match?: '.(hash_equals($signature, $calculatedSignature) ? 'YES' : 'NO'));
        Log::info('--- PADDLE DEBUG END ---');

        return hash_equals($signature, $calculatedSignature);
    }
}
