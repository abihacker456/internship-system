<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'student_no',
        'department',
        'gpa',
        'preferred_location',
        'available_from',
        'cv_path',
    ];

    protected $casts = [
        'gpa' => 'decimal:2',
        'available_from' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function skills()
    {
        return $this->belongsToMany(Skill::class, 'student_skills');
    }

    public function applications()
    {
        return $this->hasMany(Application::class);
    }

    public function placement()
    {
        return $this->hasOne(Placement::class);
    }
}