<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
        $table->id();
        $table->string('name'); // Nome do item
        $table->string('sku')->unique(); // Código único (essencial para estoque)
        $table->text('description')->nullable();
        $table->integer('quantity')->default(0);
        $table->decimal('price', 10, 2); // Preço com centavos
        $table->timestamps();
        $table->softDeletes();// Para o usuário poder "restaurar" se deletar sem querer
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
