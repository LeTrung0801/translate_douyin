<?php

namespace App\Http\Repositories;

class AiJobRepository extends Repository
{
    protected string $modelName = 'AiJob';

    public function search(array $conditions = [], array $options = [])
    {
        $query = $this->model;

        if (!empty($conditions['type'])) {
            $query = $query->where('type', $conditions['type']);
        }

        if (!empty($conditions['status'])) {
            $query = $query->where('status', $conditions['status']);
        }

        return $this->searchOptions($query, $options);
    }
}
