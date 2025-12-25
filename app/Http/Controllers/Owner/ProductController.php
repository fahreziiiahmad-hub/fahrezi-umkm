<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $umkm = Auth::user()->umkm;
        if (!$umkm) {
            return redirect()->route('dashboard')->with('error', 'Anda belum memiliki profil UMKM.');
        }
        $products = $umkm->products()->with('images', 'categories')->latest()->paginate(10);
        return view('owner.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('owner.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'categories' => 'required|array',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $umkm = Auth::user()->umkm;
        $product = $umkm->products()->create($request->only(['name', 'description', 'price', 'stock']));
        $product->categories()->attach($request->categories);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            $product->images()->create(['image_path' => $path]);
        }

        return redirect()->route('owner.products.index')->with('success', 'Produk berhasil ditambahkan!');
    }

    public function edit(Product $product)
    {
        $this->authorizeOwner($product);
        $categories = Category::all();
        return view('owner.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $this->authorizeOwner($product);
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'categories' => 'required|array',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $product->update($request->only(['name', 'description', 'price', 'stock']));
        $product->categories()->sync($request->categories);

        if ($request->hasFile('image')) {
            // Delete old images
            foreach ($product->images as $image) {
                Storage::disk('public')->delete($image->image_path);
                $image->delete();
            }
            $path = $request->file('image')->store('products', 'public');
            $product->images()->create(['image_path' => $path]);
        }

        return redirect()->route('owner.products.index')->with('success', 'Produk berhasil diperbarui!');
    }

    public function destroy(Product $product)
    {
        $this->authorizeOwner($product);
        foreach ($product->images as $image) {
            Storage::disk('public')->delete($image->image_path);
        }
        $product->delete();
        return redirect()->route('owner.products.index')->with('success', 'Produk berhasil dihapus!');
    }

    private function authorizeOwner(Product $product)
    {
        if ($product->umkm_id !== Auth::user()->umkm->id) {
            abort(403);
        }
    }
}
