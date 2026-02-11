<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StockMovement extends Model
{
    use HasFactory;

    // Esta linha autoriza o salvamento desses campos no banco
    protected $fillable = [
        'product_id',
        'quantity',
        'type',
        'reason'
    ];

    /**
     * Relacionamento: Uma movimentação pertence a um produto.
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}