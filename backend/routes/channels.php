<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('live-session.{sessionId}', function ($user, int $sessionId): bool {
    return true;
});
