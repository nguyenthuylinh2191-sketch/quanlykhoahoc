<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Lesson;
use App\Http\Requests\LessonRequest;
use Illuminate\Http\Request;

class LessonController extends Controller
{
    // 1. Danh sách bài học của một khóa học cụ thể
    public function index(Course $course)
    {
        // Lấy các bài học, sắp xếp theo thứ tự (order) tăng dần
        $lessons = $course->lessons()->orderBy('order', 'asc')->get();
        return view('lessons.index', compact('course', 'lessons'));
    }

    // 2. Form thêm bài học mới
    public function create(Course $course)
    {
        // Tìm thứ tự (order) tiếp theo tự động
        $nextOrder = $course->lessons()->max('order') + 1;
        return view('lessons.create', compact('course', 'nextOrder'));
    }

    // 3. Lưu bài học
    public function store(LessonRequest $request, Course $course)
    {
        // Tạo bài học thông qua relationship (tự động gán course_id)
        $course->lessons()->create($request->validated());

        return redirect()->route('courses.lessons.index', $course)
                         ->with('success', 'Đã thêm bài học mới thành công!');
    }

    // 4. Form sửa bài học
    public function edit(Course $course, Lesson $lesson)
    {
        return view('lessons.edit', compact('course', 'lesson'));
    }

    // 5. Cập nhật bài học
    public function update(LessonRequest $request, Course $course, Lesson $lesson)
    {
        $lesson->update($request->validated());

        return redirect()->route('courses.lessons.index', $course)
                         ->with('success', 'Cập nhật bài học thành công!');
    }

    // 6. Xóa bài học
    public function destroy(Course $course, Lesson $lesson)
    {
        $lesson->delete();

        return redirect()->route('courses.lessons.index', $course)
                         ->with('success', 'Đã xóa bài học!');
    }
}