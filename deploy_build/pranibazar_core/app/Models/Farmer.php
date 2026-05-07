<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Farmer extends Model
{
    use HasFactory;

    protected $fillable = [
        'unique_id',
        'name',
        'fathers_name',
        'mothers_name',
        'date_of_birth',
        'address',
        'mobile_number',
        'emergency_contact_number',
        'union_number',
        'ward_number',
        'serial_number',
        'added_by',
    ];

    public function addedBy()
    {
        return $this->belongsTo(User::class, 'added_by');
    }

    public function animals()
    {
        return $this->hasMany(Animal::class);
    }
}
