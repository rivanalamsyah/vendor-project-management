<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RfqItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'rfq_id',
        'item_name',
        'specification',
        'quantity',
        'unit',
    ];

    public function rfq()
    {
        return $this->belongsTo(Rfq::class);
    }
}
