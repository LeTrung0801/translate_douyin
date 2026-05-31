<?php

namespace App\Http\Repositories;

class VocabularyRepository extends Repository
{
    protected string $modelName = 'Vocabulary';

    public function search(array $conditions = [], array $options = [])
    {
        $query = $this->model;

        if (!empty($conditions['keyword'])) {
            $keyword = $conditions['keyword'];
            $query = $query->where(function ($subQuery) use ($keyword): void {
                $subQuery->where('word', 'like', "%{$keyword}%")
                    ->orWhere('pinyin', 'like', "%{$keyword}%")
                    ->orWhere('meaning', 'like', "%{$keyword}%");
            });
        }

        if (!empty($conditions['hsk_level'])) {
            $query = $query->where('hsk_level', $conditions['hsk_level']);
        }

        return $this->searchOptions($query, $options);
    }
}
