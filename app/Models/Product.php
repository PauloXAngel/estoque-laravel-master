<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes; // Ativa o lixo eletrônico que configuramos na migration

    protected $fillable = [
        'name',
        'sku',
        'description',
        'quantity',
        'price',
    ];
}