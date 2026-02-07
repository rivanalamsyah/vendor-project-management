<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VendorEvaluation extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'vendor_id',
        'contract_id',
        'evaluator_id',
        'rating',
        'criteria',
        'comments',
        'recommendation',
        'evaluation_date',
        'status',
    ];

    protected $casts = [
        'evaluation_date' => 'date',
        'criteria' => 'array',
        'rating' => 'decimal:2', // matches 2,1
    ];

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function contract()
    {
        return $this->belongsTo(Contract::class);
    }

    public function evaluator()
    {
        return $this->belongsTo(User::class, 'evaluator_id');
    }
}
