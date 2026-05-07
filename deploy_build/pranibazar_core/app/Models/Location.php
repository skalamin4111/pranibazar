<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    use HasFactory;

    protected $fillable = ['union_name', 'ward'];

    public function animals()
    {
        return $this->hasMany(Animal::class);
    }
}
