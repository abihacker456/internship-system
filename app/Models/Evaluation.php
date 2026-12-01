<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Evaluation extends Model
{
    use HasFactory;

    protected $fillable = [
        'placement_id',
        'evaluator_id',
        'evaluator_role',
        'score',
        'comments',
    ];

    protected $casts = [
        'score' => 'integer',
    ];

    public function placement()
    {
        return $this->belongsTo(Placement::class);
    }

    public function evaluator()
    {
        return $this->belongsTo(User::class, 'evaluator_id');
    }
}