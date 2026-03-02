<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Receiving extends Model
{
    protected $table = 'receiving';

    protected $fillable = [
        'receipt_date', 'supplier_id', 'material_id',
        'invoice_qty', 'received_qty', 'unit',
        'vehicle_number', 'lot_no', 'remarks',
        'status', 'is_active', 'created_by', 'updated_by',
    ];

    protected $casts = [
        'receipt_date' => 'date',
        'is_active' => 'boolean',
    ];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function material()
    {
        return $this->belongsTo(Material::class);
    }
}