<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use App\Models\Contact;
use Illuminate\Support\Facades\Log;

class SendContactNotification implements ShouldQueue
{
    use Queueable;
    public int $tries = 2;

    /**
     * Create a new job instance.
     */
    public function __construct(public Contact $contact)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        sleep(3);
        Log::info("Pesan baru dari {$this->contact->name}", [
            'contact_id' => $this->contact->id,
        ]);

        // throw new \Exception('Simulasi gagal');
    }

    public function failed(\Throwable $e): void
    {
        Log::error('Job gagal: ' . $e->getMessage());
    }
}
