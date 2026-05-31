<?php

namespace App\Http\Repositories;

class LiveSessionRepository extends Repository
{
    protected string $modelName = 'LiveSession';

    public function search(array $conditions = [], array $options = [])
    {
        $query = $this->model;

        if (!empty($conditions['user_id'])) {
            $query = $query->where('user_id', $conditions['user_id']);
        }

        if (!empty($conditions['status'])) {
            $query = $query->where('status', $conditions['status']);
        }

        if (!empty($conditions['source_type'])) {
            $query = $query->where('source_type', $conditions['source_type']);
        }

        return $this->searchOptions($query, $options);
    }
}
