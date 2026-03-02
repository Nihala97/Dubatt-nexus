<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    protected $table = 'modules';

    protected $fillable = [
        'module_name',
        'sequence_no',
        'status',
        'created_by',
        'updated_by',
    ];
}