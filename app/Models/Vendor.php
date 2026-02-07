<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Vendor extends Model
{
    use HasFactory; 
    // SoftDeletes not in migration, removed.

    const STATUS_ACTIVE = 'active';
    const STATUS_INACTIVE = 'inactive';
    const STATUS_BLACKLISTED = 'blacklisted';
    const STATUS_SUSPENDED = 'suspended';
    const STATUS_PENDING = 'pending';

    protected $fillable = [
        'name',
        'company_name',
        'email',
        'phone',
        'address',
        'website',
        'tax_id',
        'business_license',
        'category',
        'specialization',
        'rating',
        'status',
        'notes',
        'contact_person',
        'contact_position',
        'contact_email',
        'contact_phone',
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function projects()
    {
        return $this->belongsToMany(Project::class, 'project_vendors')
                    ->withTimestamps();
    }

    public function contracts()
    {
        return $this->hasMany(Contract::class);
    }

    public function evaluations()
    {
        return $this->hasMany(VendorEvaluation::class);
    }

    public function documents()
    {
        return $this->hasMany(VendorDocument::class);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }
}
