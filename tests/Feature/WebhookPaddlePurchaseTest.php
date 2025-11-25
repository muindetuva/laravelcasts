<?php

use App\Jobs\HandlePaddlePurchase;
use Spatie\WebhookClient\Models\WebhookCall;

// Define the test secret key that matches what is configured in PADDLE_WEBHOOK_SECRET
$testSigningSecret = 'Testblababla';

// --- Reusable Test Payload ---
$payload = [
    'id' => 'txn_test_onetime_01a2b3c4d5e6f7g8h9i0j1k2l3',
    'status' => 'completed',
    'customer_id' => 'ctm_test_onetime_cust_a4b5c6d7e8',
    'currency_code' => 'USD',
    'origin' => 'web',
    'billed_at' => '2025-11-25T17:33:08.000000Z',
    'created_at' => '2025-11-25T17:30:00.000000Z',
    'updated_at' => '2025-11-25T17:33:08.000000Z',
    'subscription_id' => null,
    'billing_period' => null,
    'address_id' => 'add_test_1h2i3j4k5l6m7n8o9p0q',
    'invoice_id' => 'inv_test_onetime_01z9y8x7w6v5u4t3s2r1',
    'invoice_number' => 'TEST-00001',
    'business_id' => null,
    'custom_data' => null,
    'billing_details' => ['enable_checkout_v2' => true,],
    'collection_mode' => 'automatic',
    'revised_at' => null,
    'items' => [
        [
            'quantity' => 1,
            'proration' => null,
            'price' => [
                'id' => 'pri_onetime_masterclass_id',
                'name' => 'Full Ebook Masterclass',
                'type' => 'standard',
                'status' => 'active',
                'quantity' => ['maximum' => 1, 'minimum' => 1,],
                'tax_mode' => 'account_setting',
                'created_at' => '2025-01-01T00:00:00.000000Z',
                'product_id' => 'pro_onetime_item_id',
                'unit_price' => ['amount' => '19900', 'currency_code' => 'USD',],
                'updated_at' => '2025-01-01T00:00:00.000000Z',
                'custom_data' => null, 'description' => 'The complete guide to everything.',
                'import_meta' => null, 'trial_period' => null, 'billing_cycle' => null, 'unit_price_overrides' => [],
            ],
        ],
    ],
    'details' => [
        'totals' => ['fee' => '1000', 'tax' => '1592', 'total' => '22492', 'credit' => '0', 'balance' => '0', 'discount' => '0', 'earnings' => '19800', 'subtotal' => '19900', 'grand_total' => '22492', 'currency_code' => 'USD', 'credit_to_balance' => '0',],
        'line_items' => [
            [
                'id' => 'txnitm_test_01',
                'totals' => ['tax' => '1592', 'total' => '22492', 'discount' => '0', 'subtotal' => '19900',],
                'product' => ['id' => 'pro_onetime_item_id', 'name' => 'Ebook Masterclass', 'type' => 'standard', 'status' => 'active', 'image_url' => 'https://example.com/image.png', 'created_at' => '2025-01-01T00:00:00.000000Z', 'updated_at' => '2025-01-01T00:00:00.000000Z', 'custom_data' => null, 'description' => 'The complete guide.', 'import_meta' => null, 'tax_category' => 'standard',],
                'price_id' => 'pri_onetime_masterclass_id', 'quantity' => 1, 'tax_rate' => '0.08',
                'unit_totals' => ['tax' => '1592', 'total' => '22492', 'discount' => '0', 'subtotal' => '19900',],
            ],
        ],
        'payout_totals' => ['fee' => '1000', 'tax' => '1592', 'total' => '22492', 'credit' => '0', 'balance' => '0', 'discount' => '0', 'earnings' => '19800', 'subtotal' => '19900', 'grand_total' => '22492', 'currency_code' => 'USD', 'credit_to_balance' => '0',],
        'tax_rates_used' => [['totals' => ['tax' => '1592', 'total' => '22492', 'discount' => '0', 'subtotal' => '19900',], 'tax_rate' => '0.08',],],
        'adjusted_totals' => ['fee' => '1000', 'tax' => '1592', 'total' => '22492', 'earnings' => '19800', 'subtotal' => '19900', 'grand_total' => '22492', 'currency_code' => 'USD',],
    ],
    'checkout' => ['url' => 'https://checkout.paddle.com/transaction/txn_test_onetime_01a2b3c4d5e6f7g8h9i0j1k2l3',],
    'payments' => [
        [
            'amount' => '22492', 'status' => 'captured', 'created_at' => '2025-11-25T17:33:08.000000Z', 'error_code' => null, 'captured_at' => '2025-11-25T17:33:08.000000Z',
            'method_details' => ['card' => ['type' => 'visa', 'last4' => '3184', 'expiry_year' => 2028, 'expiry_month' => 12, 'cardholder_name' => 'Test User',], 'type' => 'card',],
            'payment_method_id' => 'paymtd_test_01a2b3c4d5e6f7g8h9i0j1k2l3',
            'payment_attempt_id' => '937640dd-e3dc-40df-a16c-bb75aafd8f71',
            'stored_payment_method_id' => '281ff2ca-8550-42b9-bf39-15948e7de62d',
        ],
    ],
];

// --- Signature Helper Function ---
function generatePaddleSignature($rawBody, $secret) {
    $timestamp = time();
    $signedPayload = $timestamp . ':' . $rawBody;
    $signature = hash_hmac('sha256', $signedPayload, $secret);
    return "t={$timestamp};h1={$signature}";
}

// --- Tests ---

it('stores a paddle purchase request with a valid signature', function () use ($payload, $testSigningSecret) {
    config()->set('webhook-client.configs.paddle.signing_secret', $testSigningSecret);

    // Create the raw JSON body
    $rawBody = json_encode($payload, JSON_UNESCAPED_SLASHES);

    // Generate signature from the raw body
    $validSignature = generatePaddleSignature($rawBody, $testSigningSecret);

    $headers = [
        'Paddle-Event-Type' => 'transaction.completed',
        'Paddle-Signature' => $validSignature,
        'Content-Type' => 'application/json',
    ];

    $this->assertDatabaseCount(WebhookCall::class, 0);

    // CRITICAL: Use call() to send raw content, not post() or postJson()
    $response = $this->call(
        'POST',
        'webhooks/paddle',
        [],           // parameters
        [],           // cookies
        [],           // files
        $this->transformHeadersToServerVars($headers), // server/headers
        $rawBody      // content - the RAW JSON string
    );

    $response->assertStatus(200);
    $this->assertDatabaseCount(WebhookCall::class, 1);
});


it('does not store invalid paddle purchase request', function () use ($payload, $testSigningSecret) {
    config()->set('webhook-client.configs.paddle.signing_secret', $testSigningSecret);

    $rawBody = json_encode($payload, JSON_UNESCAPED_SLASHES);

    $invalidHeaders = [
        'Paddle-Event-Type' => 'transaction.completed',
        'Paddle-Signature' => 't=' . time() . ';h1=FAKESIGNATURETHATWILLNEVERMATCH',
        'Content-Type' => 'application/json',
    ];

    $this->assertDatabaseCount(WebhookCall::class, 0);

    $response = $this->call(
        'POST',
        'webhooks/paddle',
        [],
        [],
        [],
        $this->transformHeadersToServerVars($invalidHeaders),
        $rawBody
    );

    $this->assertDatabaseCount(WebhookCall::class, 0);
});

it('dispatches a job for a valid paddle request', function () use ($payload, $testSigningSecret) {
    // Arrange
    Queue::fake();


    // Act
    config()->set('webhook-client.configs.paddle.signing_secret', $testSigningSecret);

    // Create the raw JSON body
    $rawBody = json_encode($payload, JSON_UNESCAPED_SLASHES);

    // Generate signature from the raw body
    $validSignature = generatePaddleSignature($rawBody, $testSigningSecret);

    $headers = [
        'Paddle-Event-Type' => 'transaction.completed',
        'Paddle-Signature' => $validSignature,
        'Content-Type' => 'application/json',
    ];


    // CRITICAL: Use call() to send raw content, not post() or postJson()
    $response = $this->call(
        'POST',
        'webhooks/paddle',
        [],           // parameters
        [],           // cookies
        [],           // files
        $this->transformHeadersToServerVars($headers), // server/headers
        $rawBody      // content - the RAW JSON string
    );


    // Assert

    Queue::assertPushed(HandlePaddlePurchase::class);

});

it('does not dispatch job for invalid request', function () use ($payload, $testSigningSecret) {

    // Arrange
    Queue::fake();

    config()->set('webhook-client.configs.paddle.signing_secret', $testSigningSecret);

    $rawBody = json_encode($payload, JSON_UNESCAPED_SLASHES);

    $invalidHeaders = [
        'Paddle-Event-Type' => 'transaction.completed',
        'Paddle-Signature' => 't=' . time() . ';h1=FAKESIGNATURETHATWILLNEVERMATCH',
        'Content-Type' => 'application/json',
    ];

    $this->call(
        'POST',
        'webhooks/paddle',
        [],
        [],
        [],
        $this->transformHeadersToServerVars($invalidHeaders),
        $rawBody
    );

    Queue::assertNothingPushed();
});
