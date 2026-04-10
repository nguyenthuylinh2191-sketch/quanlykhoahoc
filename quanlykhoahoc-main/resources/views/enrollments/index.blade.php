@extends('layouts.master')

@section('title', 'Danh Sách Học Viên')

@section('content')
<div class="max-w-5xl mx-auto">
    <div class="mb-6 bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex justify-between items-center">
        <div>
            <div class="flex items-center gap-2 text-sm font-medium text-gray-500 mb-1">
                <a href="{{ route('courses.index') }}" class="hover:text-primary transition">Khóa học</a>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                <span class="text-primary">Học viên</span>
            </div>
            <h3 class="text-2xl font-bold text-gray-800">{{ $course->name }}</h3>
        </div>
        <div class="text-right">
            <span class="block text-sm text-gray-500 font-medium">Tổng số học viên</span>
            <span class="text-2xl font-black text-primary">{{ $students->total() }}</span>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-100">
                    <th class="px-6 py-4 font-semibold text-gray-600 text-sm">ID</th>
                    <th class="px-6 py-4 font-semibold text-gray-600 text-sm">Học viên</th>
                    <th class="px-6 py-4 font-semibold text-gray-600 text-sm">Ngày đăng ký</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($students as $student)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 text-sm text-gray-500">#{{ $student->id }}</td>
                        <td class="px-6 py-4">
                            <div class="font-bold text-gray-800">{{ $student->name }}</div>
                            <div class="text-sm text-gray-500">{{ $student->email }}</div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">
                            {{ $student->pivot->created_at ? $student->pivot->created_at->format('d/m/Y H:i') : 'Chưa rõ' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-6 py-12 text-center text-gray-500">
                            Khóa học này chưa có học viên nào đăng ký.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        
        <div class="px-6 py-4 border-t border-gray-100">
            {{ $students->links() }}
        </div>
    </div>
</div>
@endsection