<?php

namespace App\Http\Requests\API;

class LiveStartRequest extends ApiRequest
{
    public function rules(): array
    {
        return [
            'title' => ['nullable', 'string', 'max:255'],
            'source_type' => ['nullable', 'in:douyin,xiaohongshu,youtube,tiktok'],
            'user_id' => ['nullable', 'integer'],
        ];
    }

    public function messages(): array
    {
        return [
            'source_type.in' => 'Nguồn livestream không hợp lệ.',
            'title.max' => 'Tiêu đề tối đa 255 ký tự.',
        ];
    }
}
