<?php

namespace App\Jobs;

use App\Mail\ProductNotification;
use App\Models\Product;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class SendProductEmail implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public Product $product,
        public string $action
    ) {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // Reload product with category relationship in case it wasn't loaded during serialization
        $this->product->load('category');
        
        // Get admin email address from config
        $adminEmail = config('mail.admin_email');
        
        if (!$adminEmail) {
            \Log::error('Admin email not configured. Set ADMIN_EMAIL in .env file.');
            return;
        }
        
        try {
            // Send email notification
            Mail::to($adminEmail)->send(new ProductNotification($this->product, $this->action));
        } catch (\Exception $e) {
            \Log::error('Failed to send product email: ' . $e->getMessage());
            throw $e;
        }
    }
}
