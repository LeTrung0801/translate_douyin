<?php

namespace App\Models;

class Flashcard extends AppModel
{
    protected $table = 'flashcards';

    protected $primaryKey = 'id';

    protected $fillable = [
        'user_id',
        'word',
        'meaning',
        'example',
        'audio_url',
    ];
}
