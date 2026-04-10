@extends('layouts.master')

@section('title', 'Quản lý khóa học')

@section('content')
<div x-data="{ activeModal: null }" class="max-w-7xl mx-auto space-y-8 relative">

    <div>
        <h2 class="text-2xl font-bold text-gray-800">Chào mừng trở lại, Admin! 👋</h2>
        <p class="text-gray-500 mt-1">Dưới đây là tình hình hoạt động của trung tâm trong thời gian qua.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        
        <div @click="activeModal = 'courses'" class="cursor-pointer bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-center gap-5 hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
            <div class="w-14 h-14 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center shrink-0">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500 mb-1">Tổng khóa học</p>
                <h4 class="text-2xl font-black text-gray-800">{{ $totalCourses }}</h4>
                <p class="text-xs text-indigo-500 mt-1 font-medium">Click xem chi tiết &rarr;</p>
            </div>
        </div>

        <div @click="activeModal = 'students'" class="cursor-pointer bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-center gap-5 hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
            <div class="w-14 h-14 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center shrink-0">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500 mb-1">Tổng học viên</p>
                <h4 class="text-2xl font-black text-gray-800">{{ $totalStudents }}</h4>
                <p class="text-xs text-emerald-500 mt-1 font-medium">Click xem chi tiết &rarr;</p>
            </div>
        </div>

        <div @click="activeModal = 'revenue'" class="cursor-pointer bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-center gap-5 hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
            <div class="w-14 h-14 bg-orange-50 text-orange-600 rounded-2xl flex items-center justify-center shrink-0">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500 mb-1">Tổng doanh thu</p>
                <h4 class="text-2xl font-black text-gray-800">{{ number_format($totalRevenue, 0, ',', '.') }} đ</h4>
                <p class="text-xs text-orange-500 mt-1 font-medium">Click xem chi tiết &rarr;</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-gradient-to-br from-primary to-indigo-700 rounded-2xl p-8 shadow-md text-white flex flex-col relative overflow-hidden">
            <div class="absolute -right-10 -top-10 opacity-20 pointer-events-none">
                <svg class="w-64 h-64" fill="currentColor" viewBox="0 0 24 24"><path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zm4.24 16L12 15.45 7.77 18l1.12-4.81-3.73-3.23 4.92-.42L12 5l1.92 4.53 4.92.42-3.73 3.23L16.23 18z"/></svg>
            </div>
            <div class="relative z-10 flex-1 flex flex-col">
                <div class="flex items-center gap-2 text-indigo-200 font-medium mb-4 uppercase tracking-wider text-sm">
                    <svg class="w-5 h-5 text-yellow-300" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                    Khóa Học Bán Chạy Nhất
                </div>
                @if($topCourse)
                    <h3 class="text-2xl font-bold leading-tight mb-2">{{ $topCourse->name }}</h3>
                    <p class="text-indigo-200 mb-6 line-clamp-2">{{ $topCourse->description ?? 'Không có mô tả' }}</p>
                    <div class="mt-auto bg-white/20 backdrop-blur-md rounded-xl p-4 flex justify-between items-center">
                        <div>
                            <p class="text-xs text-indigo-100">Số học viên</p>
                            <p class="text-xl font-bold">{{ $topCourse->students_count }} người</p>
                        </div>
                        <div class="text-right">
                            <p class="text-xs text-indigo-100">Giá bán</p>
                            <p class="text-xl font-bold text-yellow-300">{{ number_format($topCourse->price, 0, ',', '.') }}đ</p>
                        </div>
                    </div>
                @else
                    <p class="mt-4 text-indigo-200">Chưa có dữ liệu khóa học nào.</p>
                @endif
            </div>
        </div>

        <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-lg font-bold text-gray-800">Khóa học mới xuất bản</h3>
                <a href="{{ route('courses.index') }}" class="text-sm font-medium text-primary hover:underline">Xem tất cả</a>
            </div>
            <div class="space-y-4">
                @forelse($latestCourses as $course)
                    <div class="flex items-center gap-4 p-3 hover:bg-gray-50 rounded-xl transition">
                        <div class="w-16 h-12 bg-gray-200 rounded-lg overflow-hidden shrink-0">
                            @if($course->image)
                                <img src="{{ Storage::url($course->image) }}" class="w-full h-full object-cover">
                            @endif
                        </div>
                        <div class="flex-1 min-w-0">
                            <h4 class="text-sm font-bold text-gray-800 truncate">{{ $course->name }}</h4>
                            <p class="text-xs text-gray-500 mt-0.5">{{ $course->created_at->diffForHumans() }}</p>
                        </div>
                        <div class="text-right shrink-0">
                            <span class="block text-sm font-bold text-gray-800">{{ number_format($course->price, 0, ',', '.') }} đ</span>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500 text-sm text-center py-4">Chưa có khóa học nào.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div x-show="activeModal !== null" style="display: none;" 
         class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm z-40" 
         @click="activeModal = null"></div>

    <div x-show="activeModal === 'courses'" style="display: none;"
         class="fixed inset-0 z-50 flex items-center justify-center p-4 pointer-events-none">
         <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl max-h-[80vh] flex flex-col pointer-events-auto transform transition-all">
             <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50 rounded-t-2xl">
                 <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                     <span class="w-3 h-3 rounded-full bg-indigo-500"></span> Chi tiết Khóa Học
                 </h3>
                 <button @click="activeModal = null" class="text-gray-400 hover:text-red-500 transition"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
             </div>
             <div class="p-6 overflow-y-auto">
                 <table class="w-full text-left">
                     <thead>
                         <tr class="text-sm text-gray-500 border-b border-gray-200">
                             <th class="pb-3 font-medium">Tên Khóa Học</th>
                             <th class="pb-3 font-medium text-center">Số học viên đăng ký</th>
                         </tr>
                     </thead>
                     <tbody class="divide-y divide-gray-100">
                         @foreach($coursesList as $c)
                         <tr class="hover:bg-gray-50">
                             <td class="py-3 font-medium text-gray-800">{{ $c->name }}</td>
                             <td class="py-3 text-center"><span class="bg-indigo-100 text-indigo-700 px-3 py-1 rounded-full text-xs font-bold">{{ $c->students_count }}</span></td>
                         </tr>
                         @endforeach
                     </tbody>
                 </table>
             </div>
         </div>
    </div>

    <div x-show="activeModal === 'students'" style="display: none;"
         class="fixed inset-0 z-50 flex items-center justify-center p-4 pointer-events-none">
         <div class="bg-white rounded-2xl shadow-2xl w-full max-w-3xl max-h-[80vh] flex flex-col pointer-events-auto transform transition-all">
             <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50 rounded-t-2xl">
                 <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                     <span class="w-3 h-3 rounded-full bg-emerald-500"></span> Chi tiết Học Viên
                 </h3>
                 <button @click="activeModal = null" class="text-gray-400 hover:text-red-500 transition"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
             </div>
             <div class="p-6 overflow-y-auto">
                 <table class="w-full text-left">
                     <thead>
                         <tr class="text-sm text-gray-500 border-b border-gray-200">
                             <th class="pb-3 font-medium">Thông tin Học viên</th>
                             <th class="pb-3 font-medium">Các khóa đang học</th>
                         </tr>
                     </thead>
                     <tbody class="divide-y divide-gray-100">
                         @foreach($studentsList as $s)
                         <tr class="hover:bg-gray-50">
                             <td class="py-3">
                                 <div class="font-bold text-gray-800">{{ $s->name }}</div>
                                 <div class="text-xs text-gray-500">{{ $s->email }}</div>
                             </td>
                             <td class="py-3">
                                 <div class="flex flex-wrap gap-1">
                                     @forelse($s->courses as $sc)
                                        <span class="bg-gray-100 text-gray-600 border border-gray-200 px-2 py-1 rounded text-xs">{{ $sc->name }}</span>
                                     @empty
                                        <span class="text-xs text-red-400">Chưa đăng ký khóa nào</span>
                                     @endforelse
                                 </div>
                             </td>
                         </tr>
                         @endforeach
                     </tbody>
                 </table>
             </div>
         </div>
    </div>

    <div x-show="activeModal === 'revenue'" style="display: none;"
         class="fixed inset-0 z-50 flex items-center justify-center p-4 pointer-events-none">
         <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl max-h-[80vh] flex flex-col pointer-events-auto transform transition-all">
             <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50 rounded-t-2xl">
                 <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                     <span class="w-3 h-3 rounded-full bg-orange-500"></span> Chi tiết Doanh Thu
                 </h3>
                 <button @click="activeModal = null" class="text-gray-400 hover:text-red-500 transition"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
             </div>
             <div class="p-6 overflow-y-auto">
                 <table class="w-full text-left">
                     <thead>
                         <tr class="text-sm text-gray-500 border-b border-gray-200">
                             <th class="pb-3 font-medium">Khóa Học</th>
                             <th class="pb-3 font-medium text-right">Giá bán</th>
                             <th class="pb-3 font-medium text-center">Đã bán</th>
                             <th class="pb-3 font-medium text-right">Tổng thu</th>
                         </tr>
                     </thead>
                     <tbody class="divide-y divide-gray-100">
                         @foreach($coursesList as $c)
                         @if($c->students_count > 0)
                             <tr class="hover:bg-gray-50">
                                 <td class="py-3 font-medium text-gray-800">{{ $c->name }}</td>
                                 <td class="py-3 text-right text-gray-500">{{ number_format($c->price, 0, ',', '.') }}đ</td>
                                 <td class="py-3 text-center"><span class="bg-orange-100 text-orange-700 px-2 py-0.5 rounded text-xs font-bold">x{{ $c->students_count }}</span></td>
                                 <td class="py-3 text-right font-bold text-orange-600">{{ number_format($c->price * $c->students_count, 0, ',', '.') }}đ</td>
                             </tr>
                         @endif
                         @endforeach
                     </tbody>
                 </table>
             </div>
         </div>
    </div>

</div>
@endsection