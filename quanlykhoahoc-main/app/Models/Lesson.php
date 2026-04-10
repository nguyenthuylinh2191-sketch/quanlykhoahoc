<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    protected $fillable = ['course_id', 'title', 'content', 'video_url', 'order'];

    // Quan hệ: 1 Bài học thuộc về 1 Khóa học
    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}