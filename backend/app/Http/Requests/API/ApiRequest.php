<?php

namespace App\Http\Requests\API;

use App\Http\Helpers\AppData;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class ApiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(response()->json([
            'status' => AppData::VALIDATE_FAIL,
            'message' => $this->getMessage($validator->errors()),
        ], 200));
    }

    protected function getMessage($errors): string
    {
        $messages = [];
        foreach ($errors->toArray() as $items) {
            $messages[] = $items[0];
        }

        return implode("\n", array_unique($messages));
    }
}
