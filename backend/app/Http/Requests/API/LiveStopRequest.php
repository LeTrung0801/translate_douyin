<?php

namespace App\Http\Requests\API;

class LiveStopRequest extends ApiRequest
{
    public function rules(): array
    {
        return [
            'session_id' => ['required', 'integer'],
        ];
    }
}
