<?php

namespace App\Mail;

use App\Models\Website;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class WebsiteDownAlert extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public Website $website;

    public function __construct(Website $website)
    {
        $this->website = $website;
    }

    public function build(): self
    {
        return $this
            ->from(config('mail.from.address'), config('mail.from.name'))
            ->subject("{$this->website->url} is down!")
            ->view('emails.website-down');
    }
}
