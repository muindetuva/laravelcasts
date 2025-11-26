<?php

use App\Jobs\HandlePaddlePurchase;
use App\Mail\NewPurchaseMail;
use App\Models\Course;
use App\Models\PurchasedCourse;
use App\Models\User;
use Spatie\WebhookClient\Models\WebhookCall;

// Test Setup
const COURSE_PRODUCT_ID = 'pro_01gsz4t5hdjse780zja8vvr7jg';
const CUSTOMER_ID = 'ctm_01hv6y1jedq4p1n0yqn5ba3ky4';
const TEST_USER_EMAIL = 'test@test.at';
const TEST_USER_NAME = 'Test User';
const PADDLE_CUSTOMER_URL = 'https://sandbox-api.paddle.com/customers/'.CUSTOMER_ID;

function mockCustomerFetch(string $email, string $name)
{
    Http::fake([
        PADDLE_CUSTOMER_URL => Http::response([
            'data' => [
                'id' => CUSTOMER_ID,
                'email' => $email,
                'name' => $name,
            ],
        ], 200),
    ]);
}

function createWebhookCall(): WebhookCall
{
    return WebhookCall::create([
        'name' => 'transaction.completed',
        'url' => 'some-url',
        'payload' => [
            'data' => [
                'status' => 'completed',
                'customer_id' => CUSTOMER_ID,
                'items' => [
                    [
                        'price' => [
                            'product_id' => COURSE_PRODUCT_ID,
                        ],
                        'quantity' => 1,
                    ],

                ],
            ],
        ],
    ]);

}

it('stores a paddle purchase and creates a new user', function () {
    // Arrange
    Mail::fake();

    // Mock external API call needed to get users' email
    mockCustomerFetch(TEST_USER_EMAIL, TEST_USER_NAME);

    $this->assertDatabaseCount(User::class, 0);
    $this->assertDatabaseCount(PurchasedCourse::class, 0);

    $course = Course::factory()->create(['paddle_product_id' => COURSE_PRODUCT_ID]);
    $webhookCall = createWebhookCall();

    // Act
    (new HandlePaddlePurchase($webhookCall))->handle();

    // Assert
    $this->assertDatabaseHas(User::class, [
        'email' => TEST_USER_EMAIL,
        'name' => TEST_USER_NAME,
    ]);

    $user = User::where('email', TEST_USER_EMAIL)->first();
    $this->assertDatabaseHas(PurchasedCourse::class, [
        'user_id' => $user->id,
        'course_id' => $course->id,
    ]);
});

it('stores paddle purchase for given user', function () {
    // Arrange
    Mail::fake();
    // Mock external API call needed to get users' email
    mockCustomerFetch(TEST_USER_EMAIL, TEST_USER_NAME);

    $user = User::factory()->create(['email' => TEST_USER_EMAIL, 'name' => TEST_USER_NAME]);

    $course = Course::factory()->create(['paddle_product_id' => COURSE_PRODUCT_ID]);
    $webhookCall = createWebhookCall();

    // Act
    (new HandlePaddlePurchase($webhookCall))->handle();

    // Assert
    $this->assertDatabaseCount(User::class, 1);
    $this->assertDatabaseHas(User::class, [
        'email' => $user->email,
        'name' => $user->name,
    ]);

    $user = User::where('email', TEST_USER_EMAIL)->first();
    $this->assertDatabaseHas(PurchasedCourse::class, [
        'user_id' => $user->id,
        'course_id' => $course->id,
    ]);
});

it('sends out purchase email', function () {
    // Arrange
    Mail::fake();
    // Arrange
    // Mock external API call needed to get users' email
    mockCustomerFetch(TEST_USER_EMAIL, TEST_USER_NAME);

    User::factory()->create(['email' => TEST_USER_EMAIL, 'name' => TEST_USER_NAME]);

    Course::factory()->create(['paddle_product_id' => COURSE_PRODUCT_ID]);
    $webhookCall = createWebhookCall();

    // Act
    (new HandlePaddlePurchase($webhookCall))->handle();

    // Assert
    Mail::assertSent(NewPurchaseMail::class);

});
