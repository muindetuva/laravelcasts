<?php

namespace App\Jobs;

use App\Mail\NewPurchaseMail;
use App\Models\Course;
use App\Models\PurchasedCourse;
use App\Models\User;
use Http;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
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
        $payload = $this->webhookCall->payload['data'];

        // Get id from the payload
        $customerPaddleId = $payload['customer_id'];
        $productPaddleId = $payload['items'][0]['price']['product_id'] ?? null;

        if (!$productPaddleId) {
            return;
        }

        $user = User::where('paddle_customer_id', $customerPaddleId)->first();

        if (!$user) {
            // User not found by Paddle Id, so it's someone new
            $customerUrl = 'https://api.paddle.com/customers/' . $customerPaddleId;
            $response = Http::withToken(config('services.paddle.token'))
                ->get($customerUrl)
                ->json('data');

            $user = User::where('email', $response['email'])->first();

            if ($user) {
                $user->update([
                    'paddle_customer_id' => $customerPaddleId
                ]);
            } else {
                $user = User::create([
                    'email' => $response['email'],
                    'name' => $response['name'],
                    'password' => bcrypt(Str::password()),
                    'paddle_customer_id' => $customerPaddleId,
                ]);
            }
        }
        // Find Course
        $course = Course::where('paddle_product_id', $productPaddleId)->first();

        if ($course && $user) {
            $user->purchasedCourses()->syncWithoutDetaching($course);

            Mail::to($user->email)
                ->send(new NewPurchaseMail());
        }

    }
}
