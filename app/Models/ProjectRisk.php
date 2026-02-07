<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectRisk extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'title',
        'description',
        'impact', // low, medium, high, critical
        'probability', // low, medium, high
        'status', // mitigated, open, etc.
        'mitigation_plan',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}
