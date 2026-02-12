<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;

class StockMovementController extends Controller
{
    public function store(Request $request, Product $product)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
            'type' => 'required|in:entrada,saida',
            'reason' => 'nullable|string|max:255',
        ]);

        $quantity = $validated['quantity'];

        if ($validated['type'] === 'saida') {
            if ($product->quantity < $quantity) {
                return back()->withErrors(['quantity' => 'Estoque insuficiente para esta saída.']);
            }
            // Transforma em negativo para subtrair do estoque
            $quantity = -$quantity;
        }

        // Criar o registro de movimentação
        StockMovement::create([
            'product_id' => $product->id,
            'quantity' => $quantity,
            'type' => $validated['type'],
            'reason' => $validated['reason'],
        ]);

        // Atualizar o estoque do produto
        $product->increment('quantity', $quantity);

        return redirect()->route('products.index')->with('success', 'Estoque atualizado com sucesso!');


    }

    public function index()
    {
        // Pega as movimentações mais recentes com os dados do produto junto (Eager Loading)
        $movements = StockMovement::with('product')->latest()->paginate(15);   
        return view('movements.index', compact('movements'));
    }


}