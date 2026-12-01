<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'internship_id',
        'match_score',
        'status',
    ];

    protected $casts = [
        'match_score' => 'decimal:2',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function internship()
    {
        return $this->belongsTo(Internship::class);
    }

    public function getBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'accepted' => 'success',
            'rejected' => 'danger',
            'shortlisted' => 'info',
            'withdrawn' => 'secondary',
            default => 'warning',
        };
    }
}