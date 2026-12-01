<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Internship extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'title',
        'description',
        'department',
        'location',
        'slots',
        'start_date',
        'deadline',
        'status',
    ];

    protected $casts = [
        'start_date' => 'date',
        'deadline' => 'date',
        'slots' => 'integer',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function skills()
    {
        return $this->belongsToMany(Skill::class, 'internship_skills');
    }

    public function applications()
    {
        return $this->hasMany(Application::class);
    }

    public function placement()
    {
        return $this->hasOne(Placement::class);
    }

    public function placements()
    {
        return $this->hasMany(Placement::class);
    }

    /**
     * Number of active placements currently filling this internship.
     */
    public function activePlacementsCount(): int
    {
        return $this->placements()->where('status', 'active')->count();
    }

    /**
     * Remaining internship slots after accounting for active placements.
     */
    public function availableSlots(): int
    {
        return max($this->slots - $this->activePlacementsCount(), 0);
    }

    public function isOpen(): bool
    {
        return $this->status === 'open' && $this->deadline >= now()->toDateString();
    }
}