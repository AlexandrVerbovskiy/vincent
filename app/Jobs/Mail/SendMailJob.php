<?php

namespace App\Jobs\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendMailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private object $mail;
    private string|null $email;

    /**
     * Create a new job instance.
     */
    public function __construct(Mailable $mail,string $email = null)
    {
        $this->mail = $mail;
        $this->email = $email;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        if (!$this->email){
            $this->email = config('mail.app');
        }

        Mail::to($this->email)->send($this->mail);
    }
}
