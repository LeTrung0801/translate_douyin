<?php

namespace App\Http\Requests\API;

class FlashcardStoreRequest extends ApiRequest
{
    public function rules(): array
    {
        return [
            'user_id' => ['nullable', 'integer'],
            'word' => ['required', 'string', 'max:100'],
            'meaning' => ['nullable', 'string', 'max:1000'],
            'example' => ['nullable', 'string', 'max:2000'],
            'audio_url' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'word.required' => 'Thiếu từ cần lưu flashcard.',
        ];
    }
}
