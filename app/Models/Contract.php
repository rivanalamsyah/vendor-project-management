<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Contract extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'vendor_id',
        'contract_number',
        'title',
        'description',
        'value',
        'start_date',
        'end_date',
        'status', 
        'terms',
        'conditions',
        'payment_terms',
        'delivery_terms',
        'scope_of_work',
        'milestones',
        'documents',
        'approved_by',
        'signed_date',
        'notes',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'signed_date' => 'date',
        'scope_of_work' => 'array',
        'milestones' => 'array',
        'documents' => 'array',
        'value' => 'decimal:2',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    public function contractDocuments()
    {
        return $this->hasMany(ContractDocument::class);
    }
}
