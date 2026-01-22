<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ThingGifted implements ShouldBroadcast
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public string $thingName,
        public string $fromUser,
        public string $toUser,
        public int $amount
    ) {}

    public function broadcastOn(): Channel
    {
        // публичный канал для всех на сайте
        return new Channel('global');
    }

    public function broadcastAs(): string
    {
        return 'thing.gifted';
    }
}
