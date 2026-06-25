<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        // Produtos em destaque para o carrossel do hero
        $heroProducts = Product::with(['primaryImage', 'category', 'images'])
            ->where('active', true)
            ->where('is_featured', true)
            ->latest()
            ->get();

        // Produtos destaque para a seção de produtos (excluindo os do hero para não duplicar)
        $featuredProducts = Product::with(['primaryImage', 'category', 'images'])
            ->where('active', true)
            ->where('is_featured', true)
            ->latest()
            ->take(8)
            ->get();

        $categories = Category::latest()->take(6)->get();

        return view('welcome', compact(
            'heroProducts',
            'featuredProducts',
            'categories'
        ));
    }
}
