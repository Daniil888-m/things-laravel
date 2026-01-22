<?php

namespace App\Mail;

use App\Models\Using;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ThingTransferredMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Using $using, public string $role) {}

    public function build()
    {
        $subject = $this->role === 'owner'
            ? 'You gave a thing: ' . $this->using->thing->name
            : 'You received a thing: ' . $this->using->thing->name;

        return $this->subject($subject)
            ->view('emails.thing_transferred');
    }
}
