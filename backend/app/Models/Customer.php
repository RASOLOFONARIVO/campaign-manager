<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
     use HasFactory;

    protected $fillable = [
        'phone',
        'first_name',
        'last_name',
        'email',
        'tags',
    ];  

    public function tags(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value ? json_decode($value) : [],
            set: fn ($value) => is_array($value) ? json_encode($value) : $value,
        );
    }
}
