<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;

    // Définir les champs autorisés à être remplis
    protected $fillable = [
        'name',
        'description',
        'price',
        'stock',
        'image_path'
    ];
}
