<?php

namespace App\Jobs;

use App\Mail\NewPurchaseMail;
use App\Models\Course;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http; // Ensure this Facade is imported
use Illuminate\Support\Facades\Log;  // Import Log
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Spatie\WebhookClient\Jobs\ProcessWebhookJob;

class HandlePaddlePurchase extends ProcessWebhookJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Log::info('PaddleJob: Starting HandlePaddlePurchase');

        // 1. Validate Payload Structure
        if (! isset($this->webhookCall->payload['data'])) {
            Log::error('PaddleJob: Payload is missing "data" key', $this->webhookCall->payload);

            return;
        }

        $payload = $this->webhookCall->payload['data'];
        $customerPaddleId = $payload['customer_id'] ?? null;

        // Safety check for items
        $items = $payload['items'] ?? [];
        $productPaddleId = $items[0]['price']['product_id'] ?? null;

        Log::info("PaddleJob: Extracted IDs - Customer: {$customerPaddleId}, Product: {$productPaddleId}");

        if (! $productPaddleId || ! $customerPaddleId) {
            Log::warning('PaddleJob: Missing Product ID or Customer ID. Stopping.');

            return;
        }

        $user = User::where('paddle_customer_id', $customerPaddleId)->first();

        if (! $user) {
            Log::info('PaddleJob: User not found by Paddle ID. Fetching details from API...');

            // 2. Dynamic URL (Sandbox vs Production)
            // If you are on local/testing, this uses sandbox. On prod, it uses api.paddle.com
            $baseUrl = app()->environment('production')
                ? 'https://api.paddle.com'
                : 'https://sandbox-api.paddle.com';

            $customerUrl = $baseUrl.'/customers/'.$customerPaddleId;

            Log::info("PaddleJob: API URL: {$customerUrl}");

            // 3. Make Request & Check for Errors
            $response = Http::withToken(config('services.paddle.api_token'))
                ->withOptions([
                    'on_stats' => function (\GuzzleHttp\TransferStats $stats) {
                        $request = $stats->getRequest();

                        Log::info('--- 🕵️ HTTP REQUEST INSPECTOR ---');
                        Log::info('Target URL: '.$stats->getEffectiveUri());
                        Log::info('Method: '.$request->getMethod());

                        // Loop through all headers being sent
                        foreach ($request->getHeaders() as $name => $values) {
                            // We use json_encode here to reveal hidden characters like \n or \r
                            // If you see "Bearer  key" (two spaces) or "Bearer key\n", that's the bug.
                            Log::info("Header [{$name}]: ".json_encode($values));
                        }
                        Log::info('-----------------------------------');
                    },
                ])
                ->get($customerUrl);

            if ($response->failed()) {
                Log::error('PaddleJob: API Request Failed. Status: '.$response->status(), $response->json());
                // Throwing exception ensures the job goes to 'failed_jobs' so you can retry later
                throw new \Exception("Failed to fetch customer from Paddle: {$customerUrl}");
            }

            $customerData = $response->json('data');

            // 4. Validate API Response
            if (! $customerData || ! isset($customerData['email'])) {
                Log::error('PaddleJob: API response missing "email"', ['response' => $customerData]);

                return;
            }

            Log::info('PaddleJob: API Success. Email found: '.$customerData['email']);

            $user = User::where('email', $customerData['email'])->first();

            if ($user) {
                Log::info('PaddleJob: Found existing user by email. Updating Paddle ID.');
                $user->update([
                    'paddle_customer_id' => $customerPaddleId,
                ]);
            } else {
                Log::info('PaddleJob: Creating NEW user.');
                $fallbackName = explode('@', $customerData['email'])[0];
                $user = User::create([
                    'email' => $customerData['email'],
                    'name' => $customerData['name'] ?? $fallbackName,
                    'password' => bcrypt(Str::password()),
                    'paddle_customer_id' => $customerPaddleId,
                ]);
            }
        } else {
            Log::info('PaddleJob: User found locally by Paddle ID: '.$user->email);
        }

        // Find Course
        $course = Course::where('paddle_product_id', $productPaddleId)->first();

        if (! $course) {
            Log::error("PaddleJob: Course not found for product ID: {$productPaddleId}");

            return;
        }

        if ($user) {
            Log::info("PaddleJob: Assigning course [{$course->id}] to user [{$user->id}]");

            $user->purchasedCourses()->syncWithoutDetaching($course);

            Mail::to($user->email)
                ->send(new NewPurchaseMail($course));

            Log::info('PaddleJob: Email sent. Job Complete.');
        }
    }
}
