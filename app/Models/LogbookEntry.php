<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LogbookEntry extends Model
{
    use HasFactory;

    protected $fillable = [
        'placement_id',
        'week_no',
        'activities',
        'supervisor_comment',
    ];

    protected $casts = [
        'week_no' => 'integer',
    ];

    public function placement()
    {
        return $this->belongsTo(Placement::class);
    }
}