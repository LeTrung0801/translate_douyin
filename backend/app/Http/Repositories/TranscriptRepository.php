<?php

namespace App\Http\Repositories;

class TranscriptRepository extends Repository
{
    protected string $modelName = 'Transcript';

    public function search(array $conditions = [], array $options = [])
    {
        $query = $this->model;

        if (!empty($conditions['session_id'])) {
            $query = $query->where('session_id', $conditions['session_id']);
        }

        return $this->searchOptions($query, $options);
    }
}
