<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseController;

use App\Http\Controllers\DashboardController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');


// Khai báo Resource Route cho Khóa học (Tự động tạo các route index, create, store, edit, update, destroy)
Route::resource('courses', CourseController::class);
// Khai báo Resource Route cho Khóa học
Route::resource('courses', CourseController::class);

// Khai báo Nested Resource Route cho Bài học (Bài học thuộc về Khóa học)
Route::resource('courses.lessons', \App\Http\Controllers\LessonController::class);
// Route cho Form Đăng ký học (Đứng độc lập)
Route::get('enrollments/create', [\App\Http\Controllers\EnrollmentController::class, 'create'])->name('enrollments.create');
Route::post('enrollments', [\App\Http\Controllers\EnrollmentController::class, 'store'])->name('enrollments.store');

// Route hiển thị danh sách học viên của từng khóa học (Lồng vào Course)
Route::get('courses/{course}/enrollments', [\App\Http\Controllers\EnrollmentController::class, 'index'])->name('courses.enrollments.index');