<?php

namespace App\Http\Requests\API;

class LiveAudioRequest extends ApiRequest
{
    public function rules(): array
    {
        return [
            'session_id' => ['required', 'integer'],
            'audio_base64' => ['required_without:audio_path', 'string'],
            'audio_path' => ['required_without:audio_base64', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'session_id.required' => 'Thiếu session_id.',
            'audio_base64.required_without' => 'Thiếu audio_base64 hoặc audio_path.',
            'audio_path.required_without' => 'Thiếu audio_path hoặc audio_base64.',
        ];
    }
}
