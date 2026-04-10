<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Student;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    // 1. Hiển thị form đăng ký học
    public function create()
    {
        // Sử dụng scopePublished() đã tạo ở Model để chỉ lấy khóa học đã xuất bản
        $courses = Course::published()->get();
        return view('enrollments.create', compact('courses'));
    }

    // 2. Xử lý lưu đăng ký
    public function store(Request $request)
    {
        // Validate dữ liệu
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
        ], [
            'course_id.required' => 'Vui lòng chọn khóa học.',
            'name.required' => 'Vui lòng nhập tên học viên.',
            'email.required' => 'Vui lòng nhập email.',
            'email.email' => 'Email không đúng định dạng.',
        ]);

        // MAGIC: Tìm học viên theo email, nếu KHÔNG thấy thì tự động tạo mới!
        $student = Student::firstOrCreate(
            ['email' => $request->email], // Điều kiện tìm
            ['name' => $request->name]    // Dữ liệu tạo mới nếu không thấy
        );

        $course = Course::findOrFail($request->course_id);

        // Kiểm tra xem học viên này đã đăng ký khóa này chưa (tránh trùng lặp)
        if ($course->students()->where('student_id', $student->id)->exists()) {
            return back()->withInput()->with('error', 'Học viên này đã đăng ký khóa học này từ trước!');
        }

        // MAGIC: Gắn học viên vào khóa học (Lưu tự động vào bảng trung gian enrollments)
        $course->students()->attach($student->id);

        return redirect()->route('courses.index')->with('success', 'Đăng ký khóa học thành công!');
    }

    // 3. Hiển thị danh sách học viên theo từng khóa học
    public function index(Course $course)
    {
        // Lấy danh sách học viên của khóa học này, phân trang
        $students = $course->students()->latest()->paginate(10);
        return view('enrollments.index', compact('course', 'students'));
    }
}