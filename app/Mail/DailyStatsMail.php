<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class DailyStatsMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $date,
        public int $thingsCreated,
        public int $placesCreated,
        public int $usingsCreated,
        public $topGivers,
        public $topReceivers
    ) {}

    public function build()
    {
        return $this->subject("Daily stats for {$this->date}")
            ->view('emails.daily_stats');
    }
}
