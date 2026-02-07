<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectMilestone extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'title',
        'description',
        'target_date',
        'actual_date',
        'status', 
        'priority',
        'progress',
        'budget',
        'spent',
        'owner_id',
        'notes',
    ];

    protected $casts = [
        'target_date' => 'date',
        'actual_date' => 'date',
        'budget' => 'decimal:2',
        'spent' => 'decimal:2',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }
}
