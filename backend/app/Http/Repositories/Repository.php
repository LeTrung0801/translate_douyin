<?php

namespace App\Http\Repositories;

use App\Http\Helpers\AppData;

class Repository
{
    protected string $modelName;

    protected $model;

    public function __construct()
    {
        $class = "App\\Models\\{$this->modelName}";
        $this->model = new $class();
    }

    public function findAll()
    {
        return $this->model;
    }

    public function findByPk($pk, array $relations = [])
    {
        $query = $this->model;
        foreach ($relations as $relation) {
            $query = $query->with($relation);
        }

        return $query->find($pk);
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }

    public function updateByPk($pk, array $data): bool
    {
        $record = $this->findByPk($pk);

        return !empty($record) && $record->update($data);
    }

    public function searchOptions($query, array $options = [])
    {
        if (!empty($options['select'])) {
            $query = $query->select($options['select']);
        }

        if (!empty($options['sort'])) {
            foreach ($options['sort'] as $key => $value) {
                $query = $query->orderBy($key, str_replace('sort_', '', $value));
            }
        }

        if (!empty($options['with'])) {
            foreach ($options['with'] as $key => $function) {
                $query = $query->with([$key => $function]);
            }
        }

        if (!empty($options['limit'])) {
            $query = $query->limit($options['limit']);
        }

        if (!empty($options['get'])) {
            return $query->get();
        }

        if (!empty($options['first'])) {
            return $query->first();
        }

        if (!empty($options['count'])) {
            return $query->count();
        }

        if (!empty($options['query'])) {
            return $query;
        }

        if (!empty($options['paginate'])) {
            return $query->paginate($options['paginate']);
        }

        return $query->paginate(AppData::DEFAULT_PAGINATE);
    }
}
