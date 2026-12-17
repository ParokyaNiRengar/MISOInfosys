<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_code',
        'name',
        'department',
        'position',
        'email',
    ];

    public function equipment()
    {
        return $this->hasMany(Equipment::class);
    }
}

