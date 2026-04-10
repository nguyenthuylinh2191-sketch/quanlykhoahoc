@extends('layouts.master')

@section('title', 'Quản Lý Khóa Học')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <div>
        <h3 class="text-2xl font-bold text-gray-800">Tất cả khóa học</h3>
        <p class="text-gray-500 text-sm mt-1">Quản lý và cập nhật danh sách khóa học của bạn</p>
    </div>
    <a href="{{ route('courses.create') }}" class="bg-primary hover:bg-indigo-700 text-white px-5 py-2.5 rounded-xl font-medium transition shadow-md shadow-indigo-200 flex items-center gap-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        Thêm Khóa Học
    </a>
</div>

<div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 mb-8">
    <form action="{{ route('courses.index') }}" method="GET" class="flex flex-col md:flex-row gap-4 items-end">
        
        <div class="flex-1 w-full">
            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Tìm kiếm</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                    <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
                <input type="text" name="search" value="{{ request('search') }}" class="w-full rounded-xl border border-gray-300 pl-10 pr-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition" placeholder="Nhập tên khóa học hoặc giá tiền...">
            </div>
        </div>

        <div class="w-full md:w-48">
            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Trạng thái</label>
            <select name="status" class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary transition appearance-none bg-white">
                <option value="">Tất cả trạng thái</option>
                <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>Đã xuất bản</option>
                <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Bản nháp</option>
            </select>
        </div>

        <div class="w-full md:w-56">
            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Sắp xếp theo</label>
            <select name="sort" class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary transition appearance-none bg-white">
                <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Mới nhất</option>
                <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Cũ nhất</option>
                <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Giá: Thấp đến Cao</option>
                <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Giá: Cao đến Thấp</option>
                <option value="students_desc" {{ request('sort') == 'students_desc' ? 'selected' : '' }}>Nhiều học viên nhất</option>
            </select>
        </div>

        <div class="flex gap-2 w-full md:w-auto">
            <button type="submit" class="bg-indigo-50 text-primary hover:bg-primary hover:text-white px-6 py-2.5 rounded-xl text-sm font-bold transition flex-1 md:flex-none flex items-center justify-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                Lọc
            </button>
            
            @if(request()->anyFilled(['search', 'status', 'sort']))
                <a href="{{ route('courses.index') }}" title="Xóa bộ lọc" class="bg-red-50 text-red-500 hover:bg-red-500 hover:text-white px-4 py-2.5 rounded-xl text-sm font-bold transition flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </a>
            @endif
        </div>
    </form>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
    @foreach ($courses as $course)
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col group">
            
            <div class="relative h-48 overflow-hidden bg-gray-200">
                @if($course->image)
                    <img src="{{ Storage::url($course->image) }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" alt="{{ $course->name }}">
                @else
                    <div class="w-full h-full flex items-center justify-center text-gray-400">Không có ảnh</div>
                @endif
                
                <div class="absolute top-3 right-3">
                    @if($course->status === 'published')
                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider shadow-sm">Đã xuất bản</span>
                    @else
                        <span class="bg-gray-100 text-gray-600 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider shadow-sm">Bản nháp</span>
                    @endif
                </div>
            </div>

            <div class="p-5 flex-1 flex flex-col">
                <h4 class="text-lg font-bold text-gray-800 mb-2 line-clamp-2">{{ $course->name }}</h4>
                <div class="flex items-center text-sm text-gray-500 mb-4 gap-4">
                    <span class="flex items-center gap-1">
                        <svg class="w-4 h-4 text-orange-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                        {{ number_format($course->price, 0, ',', '.') }} VNĐ
                    </span>
                    <span class="flex items-center gap-1 border-l pl-4">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                        {{ $course->lessons_count }} Bài học
                    </span>
                </div>
                
                <div class="mt-auto pt-4 border-t border-gray-100 flex gap-1.5">
                    <a href="{{ route('courses.lessons.index', $course) }}" title="Bài học" class="flex-1 bg-indigo-50 hover:bg-indigo-100 text-primary py-2 rounded-lg text-xs font-bold transition text-center">
                        Bài học
                    </a>
                    
                    <a href="{{ route('courses.enrollments.index', $course) }}" title="Học viên" class="flex-1 bg-emerald-50 hover:bg-emerald-100 text-emerald-600 py-2 rounded-lg text-xs font-bold transition text-center">
                        Học viên
                    </a>

                    <a href="{{ route('courses.edit', $course) }}" title="Sửa" class="flex-1 bg-gray-50 hover:bg-gray-100 text-gray-700 py-2 rounded-lg text-xs font-bold transition text-center">
                        Sửa
                    </a>
                    
                    <form action="{{ route('courses.destroy', $course) }}" method="POST" class="flex-1" onsubmit="return confirm('Bạn có chắc chắn muốn đưa khóa học này vào thùng rác?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" title="Xóa" class="w-full bg-red-50 hover:bg-red-100 text-red-600 py-2 rounded-lg text-xs font-bold transition text-center">
                            Xóa
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="mt-8">
    {{ $courses->links() }}
</div>
@endsection