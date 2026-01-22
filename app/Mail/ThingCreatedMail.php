<?php

namespace App\Mail;

use App\Models\Thing;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ThingCreatedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Thing $thing) {}

    public function build()
    {
        return $this->subject('New thing created: ' . $this->thing->name)
            ->view('emails.thing_created');
    }
}
