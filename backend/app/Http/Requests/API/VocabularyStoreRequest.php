<?php

namespace App\Http\Requests\API;

class VocabularyStoreRequest extends ApiRequest
{
    public function rules(): array
    {
        return [
            'word' => ['required', 'string', 'max:100'],
            'pinyin' => ['nullable', 'string', 'max:100'],
            'meaning' => ['nullable', 'string', 'max:1000'],
            'hsk_level' => ['nullable', 'integer', 'min:1', 'max:6'],
            'frequency' => ['nullable', 'integer', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'word.required' => 'Thiếu từ vựng tiếng Trung.',
            'hsk_level.*' => 'HSK phải nằm trong khoảng 1-6.',
        ];
    }
}
