<?php

return [
    'speech_provider' => env('AI_SPEECH_PROVIDER', 'openai_whisper'),
    'translation_provider' => env('AI_TRANSLATION_PROVIDER', 'openai'),
    'models' => [
        'speech' => env('AI_SPEECH_MODEL', 'whisper-1'),
        'translation' => env('AI_TRANSLATION_MODEL', 'gpt-4o-mini'),
        'fallback_translation' => env('AI_FALLBACK_TRANSLATION_MODEL', 'gemini-flash'),
    ],
];
