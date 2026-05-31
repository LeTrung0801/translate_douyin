<?php

namespace App\Http\Services;

class VocabularyService extends Service
{
    protected string $modelName = 'Vocabulary';

    public function list(array $inputs)
    {
        return $this->repository()->search([
            'keyword' => $inputs['keyword'] ?? null,
            'hsk_level' => $inputs['hsk_level'] ?? null,
        ], [
            'sort' => $inputs['sort'] ?? ['frequency' => 'desc'],
            'paginate' => $inputs['page_size'] ?? 50,
        ]);
    }

    public function store(array $inputs)
    {
        return $this->repository()->create([
            'word' => $inputs['word'],
            'pinyin' => $inputs['pinyin'] ?? null,
            'meaning' => $inputs['meaning'] ?? null,
            'hsk_level' => $inputs['hsk_level'] ?? null,
            'frequency' => $inputs['frequency'] ?? 1,
        ]);
    }
}
