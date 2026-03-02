<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $fillable = [
        'supplier_code',
        'supplier_name',
        'facts_supplier_code',
        'country',
        'city',
        'address_1',
        'address_2',
        'contact_number',
        'supplier_email',
        'status',
        'is_active',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Returns a single formatted address string for display.
     */
    public function getFullAddressAttribute(): string
    {
        return collect([
            $this->address_1,
            $this->address_2,
            $this->city,
            $this->country,
        ])->filter()->implode(', ');
    }
}