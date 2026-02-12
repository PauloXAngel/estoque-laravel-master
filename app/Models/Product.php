<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    // Adicione 'category_id' nesta lista
    protected $fillable = [
        'name', 
        'sku', 
        'price', 
        'quantity', 
        'category_id' 
    ];

    // O relacionamento que já fizemos
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}