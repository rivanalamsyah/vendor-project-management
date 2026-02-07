<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Rfq extends Model
{
    use HasFactory, SoftDeletes;

    const STATUS_DRAFT = 'draft';
    const STATUS_OPEN = 'open';
    const STATUS_CLOSED = 'closed';
    const STATUS_AWARDED = 'awarded';
    const STATUS_CANCELLED = 'cancelled';

    protected $fillable = [
        'rfq_number', // Added
        'project_id',
        'title',
        'description',
        // 'type', // Removed as not in migration
        'status',
        // 'budget', // Removed as not in migration
        'deadline', // Changed from opening/closing
        'created_by',
    ];

    protected $casts = [
        'deadline' => 'datetime',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function items()
    {
        return $this->hasMany(RfqItem::class);
    }

    public function bids()
    {
        return $this->hasMany(Bid::class);
    }
}
