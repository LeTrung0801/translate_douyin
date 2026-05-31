<?php

namespace App\Http\Services;

class Service
{
    protected string $modelName;

    public function repository()
    {
        $class = "App\\Http\\Repositories\\{$this->modelName}Repository";

        return new $class();
    }
}
