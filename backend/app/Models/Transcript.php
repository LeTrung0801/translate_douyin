<?php

namespace App\Models;

class Transcript extends AppModel
{
    protected $table = 'transcripts';

    protected $primaryKey = 'id';

    protected $fillable = [
        'session_id',
        'start_time',
        'end_time',
        'zh_text',
        'vi_text',
        'confidence',
    ];
}
