<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends Model
{
    use HasFactory;
    // SoftDeletes removed as per migration check (not present)

    const STATUS_PLANNING = 'planning';
    const STATUS_ACTIVE = 'active';
    const STATUS_COMPLETED = 'completed';
    const STATUS_ON_HOLD = 'on_hold';
    const STATUS_CANCELLED = 'cancelled';

    const PRIORITY_LOW = 'low';
    const PRIORITY_MEDIUM = 'medium';
    const PRIORITY_HIGH = 'high';
    const PRIORITY_CRITICAL = 'critical';

    protected $fillable = [
        'name',
        'description',
        'project_manager_id',
        'budget',
        'start_date',
        'end_date',
        'status',
        'priority',
        'category',
        'progress',
        'notes',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'budget' => 'decimal:2',
    ];

    public function manager()
    {
        return $this->belongsTo(User::class, 'project_manager_id');
    }

    // Alias for consistency with some controllers
    public function projectManager()
    {
        return $this->belongsTo(User::class, 'project_manager_id');
    }

    public function vendors()
    {
        return $this->belongsToMany(Vendor::class, 'project_vendors')
                    ->withTimestamps();
    }

    public function contracts()
    {
        return $this->hasMany(Contract::class);
    }

    public function milestones()
    {
        return $this->hasMany(ProjectMilestone::class);
    }

    public function risks()
    {
        return $this->hasMany(ProjectRisk::class);
    }

    public function documents()
    {
        return $this->hasMany(ProjectDocument::class);
    }

    public function rfqs()
    {
        return $this->hasMany(Rfq::class);
    }

    public function invoices()
    {
        return $this->hasManyThrough(Invoice::class, Contract::class);
    }
}
