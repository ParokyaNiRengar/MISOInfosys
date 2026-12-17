<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Equipment extends Model
{
    use HasFactory;

    protected $table = 'equipment';

    protected $fillable = [
        'barcode',
        'name',
        'category',
        'serial_number',
        'employee_id',
        'is_broken',
        'notes',
        'acquired_at',
    ];

    protected $casts = [
        'is_broken' => 'boolean',
        'acquired_at' => 'date',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}

