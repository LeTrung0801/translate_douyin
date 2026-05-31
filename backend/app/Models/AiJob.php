<?php

namespace App\Models;

class AiJob extends AppModel
{
    protected $table = 'ai_jobs';

    protected $primaryKey = 'id';

    protected $fillable = [
        'type',
        'status',
        'payload',
        'result',
    ];

    protected $casts = [
        'payload' => 'array',
        'result' => 'array',
    ];
}
