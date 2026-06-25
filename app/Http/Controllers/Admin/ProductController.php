<?php



namespace App\Http\Controllers\Admin;



use App\Http\Controllers\Controller;

use App\Http\Requests\Admin\StoreProductRequest;

use App\Http\Requests\Admin\UpdateProductRequest;

use App\Models\Product;

use App\Models\Category;

use App\Models\ProductImage;

use Illuminate\Http\Request;

use Illuminate\Http\JsonResponse;

use Illuminate\Http\RedirectResponse;

use Illuminate\Support\Facades\Storage;

use Illuminate\View\View;



class ProductController extends Controller

{

    public function index(Request $request): View

    {

        $query = Product::with('category', 'primaryImage');



        // Search

        if ($request->filled('search')) {

            $search = $request->search;

            $query->where('name', 'like', "%{$search}%")

                ->orWhere('short_description', 'like', "%{$search}%");

        }



        // Filter by category

        if ($request->filled('category')) {

            $query->where('category_id', $request->category);

        }



        // Filter by status

        if ($request->filled('status')) {

            if ($request->status === 'active') {

                $query->where('active', true);

            } elseif ($request->status === 'inactive') {

                $query->where('active', false);

            }

        }



        // Filter by featured

        if ($request->filled('featured') && $request->featured === '1') {

            $query->where('is_featured', true);

        }



        // Filter by best seller

        if ($request->filled('best_seller') && $request->best_seller === '1') {

            $query->where('is_best_seller', true);

        }



        $products = $query->latest()->paginate(10);

        $categories = Category::active()->ordered()->get();



        return view('admin.products.index', compact('products', 'categories'));

    }



    public function create(): View

    {

        $categories = Category::active()->ordered()->get();



        return view('admin.products.create', compact('categories'));

    }



    public function store(StoreProductRequest $request): RedirectResponse

    {

        $data = $request->validated();



        // Generate slug if not provided

        if (empty($data['slug'])) {

            $data['slug'] = Product::generateSlug($data['name']);

        }



        // Handle boolean fields

        $data['is_featured'] = $request->has('is_featured');

        $data['is_best_seller'] = $request->has('is_best_seller');

        $data['active'] = $request->has('active');



        $product = Product::create($data);



        // Handle image uploads

        if ($request->hasFile('images')) {

            $this->handleImageUploads($product, $request->file('images'), $request->primary_image);

        }



        return redirect()

            ->route('admin.products.index')

            ->with('success', 'Produto criado com sucesso.');

    }



    public function edit(Product $product): View

    {

        $categories = Category::active()->ordered()->get();

        $product->load('images');



        return view('admin.products.edit', compact('product', 'categories'));

    }



    public function update(UpdateProductRequest $request, Product $product): RedirectResponse

    {

        $data = $request->validated();



        // Generate slug if changed and not provided

        if (empty($data['slug']) && $data['name'] !== $product->name) {

            $data['slug'] = Product::generateSlug($data['name']);

        }



        // Handle boolean fields

        $data['is_featured'] = $request->has('is_featured');

        $data['is_best_seller'] = $request->has('is_best_seller');

        $data['active'] = $request->has('active');



        $product->update($data);



        // Handle image deletions

        if ($request->has('delete_images')) {

            foreach ($request->delete_images as $imageId) {

                $image = ProductImage::find($imageId);

                if ($image && $image->product_id === $product->id) {

                    Storage::disk('public')->delete($image->image_path);

                    $image->delete();

                }

            }

        }



        // Handle new image uploads

        if ($request->hasFile('images')) {

            $this->handleImageUploads($product, $request->file('images'), $request->primary_image);

        }



        // Update primary image if specified

        if ($request->filled('primary_image')) {

            ProductImage::where('product_id', $product->id)->update(['is_primary' => false]);

            ProductImage::where('id', $request->primary_image)->update(['is_primary' => true]);

        }



        return redirect()

            ->route('admin.products.index')

            ->with('success', 'Produto atualizado com sucesso.');

    }



    public function destroy(Product $product): RedirectResponse

    {

        // Delete all associated images

        foreach ($product->images as $image) {

            Storage::disk('public')->delete($image->image_path);

        }



        $product->delete();



        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produto removido com sucesso.');
    }

    public function setPrimaryImage(Product $product, ProductImage $image): JsonResponse
    {
        if ($image->product_id !== $product->id) {
            return response()->json(['error' => 'Imagem não pertence a este produto.'], 403);
        }

        ProductImage::where('product_id', $product->id)->update(['is_primary' => false]);
        $image->update(['is_primary' => true]);

        return response()->json(['success' => true]);
    }

    public function deleteImage(Product $product, ProductImage $image): JsonResponse
    {
        if ($image->product_id !== $product->id) {
            return response()->json(['error' => 'Imagem não pertence a este produto.'], 403);
        }

        $wasPrimary = $image->is_primary;

        Storage::disk('public')->delete($image->image_path);
        $image->delete();

        if ($wasPrimary) {
            $nextPrimary = ProductImage::where('product_id', $product->id)
                ->orderBy('order')
                ->first();

            if ($nextPrimary) {
                $nextPrimary->update(['is_primary' => true]);
            }
        }

        return response()->json(['success' => true]);
    }

    private function handleImageUploads(Product $product, $images, $primaryImageId = null): void

    {

        foreach ($images as $index => $image) {

            $path = $image->store('products', 'public');



            $isPrimary = false;

            if ($primaryImageId !== null && $index === (int) $primaryImageId) {

                $isPrimary = true;

            } elseif ($product->images()->count() === 0) {

                $isPrimary = true;

            }



            ProductImage::create([

                'product_id' => $product->id,

                'image_path' => $path,

                'alt_text' => $product->name,

                'order' => $product->images()->count() + 1,

                'is_primary' => $isPrimary,

            ]);

        }

    }

}

