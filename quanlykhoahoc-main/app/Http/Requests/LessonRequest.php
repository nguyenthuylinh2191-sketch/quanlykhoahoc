<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LessonRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'video_url' => 'nullable|url',
            'order' => 'nullable|integer|min:0', // Thứ tự bài học
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Vui lòng nhập tiêu đề bài học.',
            'content.required' => 'Vui lòng nhập nội dung bài học.',
            'video_url.url' => 'Đường dẫn video không hợp lệ.',
            'order.integer' => 'Thứ tự phải là một số nguyên.',
        ];
    }
}