<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    // الحقول القابلة للكتابة (fillable)
    protected $fillable = [
        'name',
        'email',
        'age',
    ];

    // علاقة الطالب مع الكورسات (Many to Many)
    public function courses()
    {
        return $this->belongsToMany(Course::class, 'course_student');
    }
}
