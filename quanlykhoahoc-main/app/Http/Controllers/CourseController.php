<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Http\Requests\CourseRequest;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CourseController extends Controller
{
    // 1. Hiển thị danh sách khóa học (Có kèm Tìm kiếm, Lọc, Sắp xếp)
    public function index(Request $request)
    {
        $query = Course::with(['lessons', 'enrollments'])
                       ->withCount(['lessons', 'students']);

        // Tìm kiếm
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('price', 'like', '%' . $search . '%');
            });
        }

        // Lọc trạng thái
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Sắp xếp
        if ($request->filled('sort')) {
            switch ($request->sort) {
                case 'price_asc':
                    $query->orderBy('price', 'asc');
                    break;
                case 'price_desc':
                    $query->orderBy('price', 'desc');
                    break;
                case 'students_desc':
                    $query->orderBy('students_count', 'desc');
                    break;
                case 'oldest':
                    $query->orderBy('created_at', 'asc');
                    break;
                case 'newest':
                default:
                    $query->orderBy('created_at', 'desc');
                    break;
            }
        } else {
            $query->latest();
        }

        $courses = $query->paginate(8)->appends($request->query());

        return view('courses.index', compact('courses'));
    }

    // 2. Hiển thị form thêm khóa học
    public function create()
    {
        return view('courses.create');
    }

    // 3. Xử lý lưu khóa học mới
    public function store(CourseRequest $request)
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['name']);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('courses', 'public');
        }

        Course::create($data);

        return redirect()->route('courses.index')->with('success', 'Thêm khóa học thành công!');
    }

    // 4. Hiển thị form chỉnh sửa khóa học
    public function edit(Course $course)
    {
        return view('courses.edit', compact('course'));
    }

    // 5. Xử lý cập nhật dữ liệu
    public function update(CourseRequest $request, Course $course)
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['name']);

        if ($request->hasFile('image')) {
            // Xóa ảnh cũ
            if ($course->image) {
                Storage::disk('public')->delete($course->image);
            }
            // Lưu ảnh mới
            $data['image'] = $request->file('image')->store('courses', 'public');
        }

        $course->update($data);

        return redirect()->route('courses.index')->with('success', 'Cập nhật khóa học thành công!');
    }

    // 6. Xử lý xóa mềm
    public function destroy(Course $course)
    {
        $course->delete();
        return redirect()->route('courses.index')->with('success', 'Đã chuyển khóa học vào thùng rác!');
    }
}