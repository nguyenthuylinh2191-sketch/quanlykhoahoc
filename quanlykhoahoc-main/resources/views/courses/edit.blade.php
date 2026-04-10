@extends('layouts.master')

@section('title', 'Chỉnh sửa Khóa Học')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        
        <div class="px-8 py-6 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
            <h3 class="text-xl font-bold text-gray-800">Chỉnh sửa: <span class="text-primary">{{ $course->name }}</span></h3>
            <a href="{{ route('courses.index') }}" class="text-sm font-medium text-gray-500 hover:text-gray-800">Quay lại</a>
        </div>

        <form action="{{ route('courses.update', $course) }}" method="POST" enctype="multipart/form-data" class="p-8">
            @csrf
            @method('PUT')

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Tên khóa học <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ old('name', $course->name) }}" class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition bg-gray-50 focus:bg-white">
                @error('name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Giá (VNĐ) <span class="text-red-500">*</span></label>
                    <input type="number" name="price" value="{{ old('price', floatval($course->price)) }}" class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition bg-gray-50 focus:bg-white">
                    @error('price') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Trạng thái <span class="text-red-500">*</span></label>
                    <select name="status" class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition bg-gray-50 focus:bg-white">
                        <option value="draft" {{ old('status', $course->status) == 'draft' ? 'selected' : '' }}>Bản nháp (Draft)</option>
                        <option value="published" {{ old('status', $course->status) == 'published' ? 'selected' : '' }}>Xuất bản (Published)</option>
                    </select>
                    @error('status') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Mô tả chi tiết</label>
                <textarea name="description" rows="4" class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition bg-gray-50 focus:bg-white">{{ old('description', $course->description) }}</textarea>
            </div>

            <div class="mb-8" x-data="{ imageUrl: '{{ $course->image ? Storage::url($course->image) : '' }}' }">
                <label class="block text-sm font-medium text-gray-700 mb-2">Ảnh bìa khóa học</label>
                
                <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-xl relative overflow-hidden transition hover:bg-gray-50 group">
                    <div class="space-y-1 text-center" x-show="!imageUrl">
                        <svg class="mx-auto h-12 w-12 text-gray-400 group-hover:text-primary transition" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                            <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <div class="flex text-sm text-gray-600 justify-center">
                            <label for="image" class="relative cursor-pointer rounded-md font-medium text-primary hover:text-indigo-500">
                                <span>Tải ảnh mới lên</span>
                                <input id="image" name="image" type="file" class="sr-only" @change="imageUrl = URL.createObjectURL($event.target.files[0])">
                            </label>
                        </div>
                    </div>

                    <template x-if="imageUrl">
                        <div class="relative w-full h-48 rounded-lg overflow-hidden">
                            <img :src="imageUrl" class="w-full h-full object-cover">
                            <button type="button" @click="imageUrl = ''; document.getElementById('image').value = ''" class="absolute top-2 right-2 bg-red-500 text-white rounded-full p-1.5 hover:bg-red-600 shadow-md">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            </button>
                        </div>
                    </template>
                </div>
                @error('image') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex justify-end gap-3 border-t border-gray-100 pt-6">
                <a href="{{ route('courses.index') }}" class="px-6 py-3 rounded-xl font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 transition">Hủy</a>
                <button type="submit" class="bg-primary hover:bg-indigo-700 text-white px-8 py-3 rounded-xl font-bold transition shadow-lg shadow-indigo-200">
                    Cập Nhật Khóa Học
                </button>
            </div>
        </form>
    </div>
</div>
@endsection