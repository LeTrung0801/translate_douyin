<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class TranslationGenerated implements ShouldBroadcast
{
    use Dispatchable;
    use SerializesModels;

    public function __construct(
        public int $sessionId,
        public string $zh,
        public string $vi,
    ) {
    }

    public function broadcastOn(): Channel
    {
        return new Channel('live-session.' . $this->sessionId);
    }

    public function broadcastAs(): string
    {
        return 'TranslationGenerated';
    }
}
