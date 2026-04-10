<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CourseRequest extends FormRequest
{
    // Cấp quyền cho mọi user đều được phép gửi form này (hiện tại chưa có hệ thống login phức tạp)
    public function authorize(): bool
    {
        return true; 
    }

    // Các luật kiểm tra dữ liệu
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|gt:0', // gt:0 nghĩa là Greater Than 0 (Giá > 0)
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048', // Chỉ nhận file ảnh, tối đa 2MB
            'status' => 'required|in:draft,published',
        ];
    }

    // Tùy chỉnh câu thông báo lỗi (tùy chọn, để thân thiện với người dùng Việt Nam)
    public function messages(): array
    {
        return [
            'name.required' => 'Vui lòng nhập tên khóa học.',
            'price.required' => 'Vui lòng nhập giá khóa học.',
            'price.gt' => 'Giá khóa học phải lớn hơn 0.',
            'image.image' => 'File tải lên phải là hình ảnh.',
            'status.in' => 'Trạng thái không hợp lệ.'
        ];
    }
}