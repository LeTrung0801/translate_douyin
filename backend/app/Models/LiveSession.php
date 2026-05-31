<?php

namespace App\Models;

class LiveSession extends AppModel
{
    protected $table = 'live_sessions';

    protected $primaryKey = 'id';

    protected $fillable = [
        'user_id',
        'title',
        'source_type',
        'status',
        'started_at',
        'ended_at',
    ];
}
