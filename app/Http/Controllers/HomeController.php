<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        // Produto principal em destaque para o hero
        $heroProduct = Product::with(['primaryImage', 'category', 'images'])
            ->where('active', true)
            ->where('is_featured', true)
            ->latest()
            ->first();

        // Produtos destaque para a seção de produtos
        $featuredProducts = Product::with(['primaryImage', 'category', 'images'])
            ->where('active', true)
            ->where('is_featured', true)
            ->latest()
            ->take(8)
            ->get();

        $categories = Category::latest()->take(6)->get();

        return view('welcome', compact(
            'heroProduct',
            'featuredProducts',
            'categories'
        ));
    }
}
