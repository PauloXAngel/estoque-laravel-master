<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // Adicione esta linha lá no topo!

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Dados para os Cards (Resumo)
        $totalProdutos = Product::count();
        $estoqueBaixo = Product::where('quantity', '<', 5)->count();
        $valorTotal = Product::sum(DB::raw('price * quantity'));

        // 2. Lógica do Gráfico (Últimos 7 dias)
        $labels = [];
        $dataEntradas = [];
        $dataSaidas = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i)->format('Y-m-d');
            $labels[] = Carbon::now()->subDays($i)->format('d/m');

            $dataEntradas[] = StockMovement::whereDate('created_at', $date)
                                ->where('type', 'entrada')->sum('quantity');
                                
            $dataSaidas[] = abs(StockMovement::whereDate('created_at', $date)
                                ->where('type', 'saida')->sum('quantity'));
        }

        return view('dashboard', compact(
            'totalProdutos', 
            'estoqueBaixo', 
            'valorTotal', 
            'labels', 
            'dataEntradas', 
            'dataSaidas'
        ));
    }
}