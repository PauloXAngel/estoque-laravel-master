<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StockMovementController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Movimentação de Estoque (Deve vir antes ou separado do resource)
    Route::post('/products/{product}/move', [StockMovementController::class, 'store'])->name('products.move');
    Route::get('/export-pdf', [ProductController::class, 'exportPDF'])->name('products.pdf');
    Route::get('/movements', [StockMovementController::class, 'index'])->name('movements.index');


    // CRUD de Produtos
    Route::resource('products', ProductController::class);

    // Perfil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    

});

require __DIR__.'/auth.php';