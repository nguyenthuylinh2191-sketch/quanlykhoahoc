@extends('layouts.master')

@section('title', 'Chỉnh sửa Bài Học')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        
        <div class="px-8 py-6 border-b border-gray-100 bg-gray-50/50 flex justify-between items-center">
            <div>
                <h3 class="text-xl font-bold text-gray-800">Chỉnh sửa bài học</h3>
                <p class="text-sm text-gray-500 mt-1">Khóa học: <span class="font-medium text-primary">{{ $course->name }}</span></p>
            </div>
            <a href="{{ route('courses.lessons.index', $course) }}" class="text-sm font-medium text-gray-500 hover:text-gray-800">Quay lại</a>
        </div>

        <form action="{{ route('courses.lessons.update', [$course, $lesson]) }}" method="POST" class="p-8">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-3 gap-6 mb-6">
                <div class="col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tiêu đề bài học <span class="text-red-500">*</span></label>
                    <input type="text" name="title" value="{{ old('title', $lesson->title) }}" class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition bg-gray-50 focus:bg-white">
                    @error('title') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Thứ tự <span class="text-red-500">*</span></label>
                    <input type="number" name="order" value="{{ old('order', $lesson->order) }}" class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition bg-gray-50 focus:bg-white">
                    @error('order') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Đường dẫn Video (YouTube, Vimeo...)</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path></svg>
                    </div>
                    <input type="url" name="video_url" value="{{ old('video_url', $lesson->video_url) }}" class="w-full rounded-xl border border-gray-300 pl-11 pr-4 py-3 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition bg-gray-50 focus:bg-white">
                </div>
                @error('video_url') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-8">
                <label class="block text-sm font-medium text-gray-700 mb-2">Nội dung / Mô tả <span class="text-red-500">*</span></label>
                <textarea name="content" rows="6" class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition bg-gray-50 focus:bg-white">{{ old('content', $lesson->content) }}</textarea>
                @error('content') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex justify-end gap-3 border-t border-gray-100 pt-6">
                <a href="{{ route('courses.lessons.index', $course) }}" class="px-6 py-3 rounded-xl font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 transition">Hủy</a>
                <button type="submit" class="bg-primary hover:bg-indigo-700 text-white px-8 py-3 rounded-xl font-bold transition shadow-lg shadow-indigo-200">
                    Cập Nhật
                </button>
            </div>
        </form>
    </div>
</div>
@endsection