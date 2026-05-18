<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;

/**
 * Exemplo de Controller mostrando como usar os modelos
 * Este é um arquivo de referência - adapte conforme necessário
 */
class ExampleController extends Controller
{
    /**
     * Exemplo: Obter todas as categorias com produtos
     */
    public function showCategories()
    {
        $categories = Category::active()
            ->ordered()
            ->with('activeProducts')
            ->get();

        return view('categories.index', compact('categories'));
    }

    /**
     * Exemplo: Obter produtos em destaque
     */
    public function showFeaturedProducts()
    {
        $products = Product::featured()
            ->with(['category', 'orderedImages'])
            ->limit(6)
            ->get();

        return view('products.featured', compact('products'));
    }

    /**
     * Exemplo: Obter mais vendidos
     */
    public function showBestSellers()
    {
        $products = Product::bestSellers()
            ->with(['category', 'primaryImage'])
            ->limit(4)
            ->get();

        return view('products.best-sellers', compact('products'));
    }

    /**
     * Exemplo: Página de produto individual
     */
    public function showProduct($slug)
    {
        $product = Product::where('slug', $slug)
            ->active()
            ->with(['category', 'orderedImages'])
            ->first();

        if (!$product) {
            abort(404);
        }

        // Incrementar visualizações
        $product->incrementViewCount();

        return view('products.show', compact('product'));
    }

    /**
     * Exemplo: Filtrar produtos por categoria
     */
    public function filterByCategory($categorySlug)
    {
        $category = Category::where('slug', $categorySlug)
            ->active()
            ->first();

        if (!$category) {
            abort(404);
        }

        $products = $category->activeProducts()
            ->with('primaryImage')
            ->paginate(12);

        return view('products.index', compact('category', 'products'));
    }

    /**
     * Exemplo: Busca de produtos
     */
    public function search($term)
    {
        $products = Product::search($term)
            ->active()
            ->with(['category', 'primaryImage'])
            ->paginate(12);

        return view('products.search', compact('term', 'products'));
    }

    /**
     * Exemplo: Filtrar por preço
     */
    public function filterByPrice($minPrice, $maxPrice)
    {
        $products = Product::priceBetween($minPrice, $maxPrice)
            ->active()
            ->with(['category', 'primaryImage'])
            ->paginate(12);

        return view('products.filtered', compact('products'));
    }

    /**
     * Exemplo: Obter configurações globais
     */
    public function getSettings()
    {
        $settings = Setting::first();

        return view('layout.header', [
            'whatsapp_link' => $settings->whatsapp_link,
            'instagram_link' => $settings->instagram_link,
            'hero_title' => $settings->hero_title,
            'hero_subtitle' => $settings->hero_subtitle,
        ]);
    }

    /**
     * Exemplo: Dashboard com estatísticas
     */
    public function dashboard()
    {
        $stats = [
            'total_categories' => Category::count(),
            'total_products' => Product::count(),
            'active_products' => Product::active()->count(),
            'featured_products' => Product::featured()->count(),
            'best_sellers' => Product::bestSellers()->count(),
        ];

        $categories_with_count = Category::withCount('products')->get();

        return view('dashboard', compact('stats', 'categories_with_count'));
    }

    /**
     * Exemplo: Relatório de produtos populares
     */
    public function popularProducts()
    {
        $products = Product::active()
            ->orderByDesc('view_count')
            ->limit(10)
            ->get();

        return view('reports.popular', compact('products'));
    }

    /**
     * Exemplo: Listar produtos por material
     */
    public function filterByMaterial($material)
    {
        $products = Product::byMaterial($material)
            ->active()
            ->with(['category', 'primaryImage'])
            ->paginate(12);

        $materials = Product::distinct()
            ->pluck('material');

        return view('products.by-material', compact('material', 'products', 'materials'));
    }

    /**
     * Exemplo: Obter produto com todas as relações
     */
    public function getProductComplete($id)
    {
        $product = Product::with([
            'category',
            'orderedImages',
        ])->findOrFail($id);

        return [
            'id' => $product->id,
            'name' => $product->name,
            'price' => $product->formatted_price,
            'category' => $product->category->name,
            'description' => $product->description,
            'material' => $product->material,
            'dimensions' => [
                'height' => $product->height,
                'width' => $product->width,
                'thickness' => $product->thickness,
            ],
            'production_time' => $product->production_time,
            'images' => $product->orderedImages->map(fn ($img) => [
                'url' => $img->image_url,
                'alt' => $img->alt_text,
            ]),
            'seo' => [
                'title' => $product->seo_title,
                'description' => $product->seo_description,
                'keywords' => $product->seo_keywords,
            ],
        ];
    }
}
