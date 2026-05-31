<?php

namespace App\Models;

class Vocabulary extends AppModel
{
    protected $table = 'vocabulary';

    protected $primaryKey = 'id';

    protected $fillable = [
        'word',
        'pinyin',
        'meaning',
        'hsk_level',
        'frequency',
    ];
}
