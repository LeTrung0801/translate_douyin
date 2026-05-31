<?php

namespace App\Http\Repositories;

class FlashcardRepository extends Repository
{
    protected string $modelName = 'Flashcard';

    public function search(array $conditions = [], array $options = [])
    {
        $query = $this->model;

        if (!empty($conditions['user_id'])) {
            $query = $query->where('user_id', $conditions['user_id']);
        }

        if (!empty($conditions['keyword'])) {
            $query = $query->where('word', 'like', "%{$conditions['keyword']}%");
        }

        return $this->searchOptions($query, $options);
    }
}
