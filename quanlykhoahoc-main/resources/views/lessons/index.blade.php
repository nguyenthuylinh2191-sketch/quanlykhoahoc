@extends('layouts.master')

@section('title', 'Quản Lý Bài Học')

@section('content')
<div class="max-w-5xl mx-auto">
    <div class="mb-6 bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col md:flex-row justify-between items-center gap-4 relative overflow-hidden">
        <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-gradient-to-br from-primary/20 to-secondary/20 rounded-full blur-xl"></div>
        
        <div class="relative z-10">
            <div class="flex items-center gap-2 text-sm font-medium text-gray-500 mb-1">
                <a href="{{ route('courses.index') }}" class="hover:text-primary transition">Khóa học</a>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                <span class="text-primary">Giáo trình</span>
            </div>
            <h3 class="text-2xl font-bold text-gray-800">{{ $course->name }}</h3>
        </div>
        
        <div class="flex gap-3 relative z-10">
            <a href="{{ route('courses.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-5 py-2.5 rounded-xl font-medium transition flex items-center gap-2">
                Quay lại
            </a>
            <a href="{{ route('courses.lessons.create', $course) }}" class="bg-primary hover:bg-indigo-700 text-white px-5 py-2.5 rounded-xl font-medium transition shadow-md shadow-indigo-200 flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Thêm Bài Học
            </a>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h4 class="text-lg font-bold text-gray-800 mb-6 flex items-center gap-2">
            <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path></svg>
            Nội dung khóa học ({{ $lessons->count() }} bài)
        </h4>

        @if($lessons->isEmpty())
            <div class="text-center py-12 bg-gray-50 rounded-xl border-2 border-dashed border-gray-200">
                <svg class="mx-auto h-12 w-12 text-gray-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                <p class="text-gray-500 font-medium">Chưa có bài học nào.</p>
                <a href="{{ route('courses.lessons.create', $course) }}" class="text-primary hover:underline mt-2 inline-block">Thêm bài học đầu tiên ngay!</a>
            </div>
        @else
            <div class="space-y-3">
                @foreach($lessons as $lesson)
                    <div class="group flex items-center justify-between p-4 bg-gray-50 hover:bg-indigo-50/50 rounded-xl border border-gray-100 transition-all duration-300">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 shrink-0 bg-white border border-gray-200 text-gray-600 font-bold rounded-lg flex items-center justify-center shadow-sm group-hover:border-primary group-hover:text-primary transition">
                                {{ $lesson->order }}
                            </div>
                            
                            <div>
                                <h5 class="font-bold text-gray-800 group-hover:text-primary transition">{{ $lesson->title }}</h5>
                                <div class="flex items-center gap-3 text-xs text-gray-500 mt-1">
                                    <span class="flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        Cập nhật: {{ $lesson->updated_at->format('d/m/Y') }}
                                    </span>
                                    @if($lesson->video_url)
                                        <span class="flex items-center gap-1 text-indigo-500 bg-indigo-50 px-2 py-0.5 rounded-md">
                                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path d="M2 6a2 2 0 012-2h6a2 2 0 012 2v8a2 2 0 01-2 2H4a2 2 0 01-2-2V6zM14.553 7.106A1 1 0 0014 8v4a1 1 0 00.553.894l2 1A1 1 0 0018 13V7a1 1 0 00-1.447-.894l-2 1z"></path></svg>
                                            Có Video
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="flex gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                            <a href="{{ route('courses.lessons.edit', [$course, $lesson]) }}" class="p-2 bg-white text-gray-600 hover:text-primary hover:bg-indigo-50 rounded-lg shadow-sm transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                            </a>
                            <form action="{{ route('courses.lessons.destroy', [$course, $lesson]) }}" method="POST" onsubmit="return confirm('Bạn có chắc muốn xóa bài học này vĩnh viễn?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 bg-white text-gray-600 hover:text-red-600 hover:bg-red-50 rounded-lg shadow-sm transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection