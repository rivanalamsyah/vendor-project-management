<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Invoice extends Model
{
    use HasFactory;
    // SoftDeletes removed (not in migration)

    protected $fillable = [
        'project_id', // added
        'contract_id',
        'vendor_id', // added
        'invoice_number',
        'title', // added
        'description', // added
        'amount',
        'currency', // added
        'status',
        'due_date',
        'payment_terms', // added
        'notes',
        'approved_by', // added
        'approved_at', // added
        'paid_at', // changed from paid_date
        'payment_method', // added
        'transaction_id', // added
        'receipt_number', // added
    ];

    protected $casts = [
        'due_date' => 'date',
        'approved_at' => 'datetime',
        'paid_at' => 'datetime',
        'amount' => 'decimal:2',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function contract()
    {
        return $this->belongsTo(Contract::class);
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
