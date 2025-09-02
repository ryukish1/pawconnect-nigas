<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pet extends Model
{
    protected $fillable = [
        'pet_name',
        'age',
        'gender',
        'breed',
        'color',
        'pet_image',
        'status',
        'type',
        'description',
    ];
}
