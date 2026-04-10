<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Student;
use App\Models\Enrollment;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Các con số tổng quát
        $totalCourses = Course::count();
        $totalStudents = Student::count();
        $totalRevenue = Enrollment::join('courses', 'enrollments.course_id', '=', 'courses.id')
                                  ->sum('courses.price');

        $topCourse = Course::withCount('students')->orderByDesc('students_count')->first();
        $latestCourses = Course::latest()->take(5)->get();

        // --- DỮ LIỆU MỚI CHO MODAL ---
        
        // Lấy tất cả khóa học kèm số học viên (dùng cho Modal Khóa học & Modal Doanh thu)
        $coursesList = Course::withCount('students')->orderByDesc('students_count')->get();

        // Lấy tất cả học viên kèm danh sách khóa học họ đã đăng ký (dùng cho Modal Học viên)
        $studentsList = Student::with('courses')->latest()->get();

        return view('dashboard', compact(
            'totalCourses', 
            'totalStudents', 
            'totalRevenue', 
            'topCourse', 
            'latestCourses',
            'coursesList', // Truyền ra view
            'studentsList' // Truyền ra view
        ));
    }
}