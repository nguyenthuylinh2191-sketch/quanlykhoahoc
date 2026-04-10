<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; // Import SoftDeletes

class Course extends Model
{
    use SoftDeletes; // Kích hoạt Soft Delete

    protected $fillable = [
        'name', 'slug', 'price', 'description', 'image', 'status'
    ];

    // Quan hệ 1-N: 1 Khóa học có nhiều Bài học
    public function lessons()
    {
        return $this->hasMany(Lesson::class);
    }

    // Quan hệ 1-N: 1 Khóa học có nhiều lượt Đăng ký
    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    // Quan hệ N-N: Thông qua bảng trung gian enrollments
    public function students()
    {
        return $this->belongsToMany(Student::class, 'enrollments')->withTimestamps();
    }

    // --- SCOPES NÂNG CAO ---
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function scopePriceBetween($query, $min, $max)
    {
        return $query->whereBetween('price', [$min, $max]);
    }
}
