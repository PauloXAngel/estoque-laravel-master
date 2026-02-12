<?php

namespace App\Http\Controllers;

use App\Models\Category; // <--- A FALTA DISSO ESTAVA DEIXANDO VERMELHO
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        return view('categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:categories|max:255'
        ]);

        Category::create($request->all());

        return redirect()->back()->with('success', 'Categoria criada!');
    }
    public function destroy(Category $category)
    {
    // O Laravel já busca a categoria pelo ID automaticamente (Route Model Binding)
        $category->delete();

        return redirect()->back()->with('success', 'Categoria excluída com sucesso!');
    }
    // Você pode manter os outros métodos vazios se planeja usar depois, 
    // ou apagá-los para manter o código limpo.
}