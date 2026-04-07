<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    // Ini izin biar data bisa masuk ke database
    protected $fillable = [
        'name',
        'image',
        'description',
        'price',
    ];
}