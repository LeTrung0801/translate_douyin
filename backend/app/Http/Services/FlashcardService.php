<?php

namespace App\Http\Services;

class FlashcardService extends Service
{
    protected string $modelName = 'Flashcard';

    public function list(array $inputs)
    {
        return $this->repository()->search([
            'user_id' => $inputs['user_id'] ?? null,
            'keyword' => $inputs['keyword'] ?? null,
        ], [
            'sort' => $inputs['sort'] ?? ['created_at' => 'desc'],
            'paginate' => $inputs['page_size'] ?? 50,
        ]);
    }

    public function store(array $inputs)
    {
        return $this->repository()->create([
            'user_id' => $inputs['user_id'] ?? null,
            'word' => $inputs['word'],
            'meaning' => $inputs['meaning'] ?? null,
            'example' => $inputs['example'] ?? null,
            'audio_url' => $inputs['audio_url'] ?? null,
        ]);
    }
}
