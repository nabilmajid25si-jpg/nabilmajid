<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
  
    private const IMAGE_RULES = [
        'images'   => 'nullable|array|max:10',
        'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
    ];

    private const IMAGE_MESSAGES = [
        'images.max'     => 'Maksimal 10 gambar sekali upload.',
        'images.*.image' => 'Setiap file harus berupa gambar.',
        'images.*.mimes' => 'Format gambar harus jpg, jpeg, png, atau webp.',
        'images.*.max'   => 'Ukuran tiap gambar maksimal 2 MB.',
    ];

    public function index()
    {
        $data['dataProduct'] = Product::with('images')->get();
        return view('admin.product.index', $data);
    }

    public function create()
    {
        return view('admin.product.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:150',
            'sku' => 'required|string|max:50|unique:products,sku',
            'category' => 'required|string|max:100',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'status' => 'required|in:Active,Inactive',
        ] + self::IMAGE_RULES, self::IMAGE_MESSAGES);

        $product = Product::create(collect($data)->except('images')->all());

        $this->saveImages($request, $product);

        return redirect()->route('product.index')->with('success', 'Penambahan Data Berhasil!');
    }

    public function show(string $id)
    {
        return redirect()->route('product.edit', $id);
    }

    public function edit(string $id)
    {
        $data['dataProduct'] = Product::with('images')->findOrFail($id);
        return view('admin.product.edit', $data);
    }

    public function update(Request $request, string $id)
    {
        $data = $request->validate([
            'name' => 'required|string|max:150',
            'sku' => "required|string|max:50|unique:products,sku,{$id},product_id",
            'category' => 'required|string|max:100',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'status' => 'required|in:Active,Inactive',
            'remove_images'   => 'nullable|array',
            'remove_images.*' => 'integer',
        ] + self::IMAGE_RULES, self::IMAGE_MESSAGES);

        $product = Product::findOrFail($id);
        $product->update(collect($data)->except(['images', 'remove_images'])->all());

        // Hapus gambar lama yang dicentang admin (hanya milik produk ini)
        if ($request->filled('remove_images')) {
            $product->images()->whereIn('id', $request->remove_images)->get()
                ->each(function (ProductImage $image) {
                    Storage::disk('public')->delete($image->path);
                    $image->delete();
                });
        }

        $this->saveImages($request, $product);

        return redirect()->route('product.index')->with('success', 'Perubahan Data Berhasil!');
    }

    public function destroy(string $id)
    {
        $product = Product::with('images')->findOrFail($id);

        // Baris product_images ikut terhapus (cascade), tapi FILE-nya harus dihapus manual dari storage
        $product->images->each(fn (ProductImage $image) => Storage::disk('public')->delete($image->path));
        $product->delete();

        return redirect()->route('product.index')->with('success', 'Data Berhasil Dihapus!');
    }

    /**
     * MULTIPLE UPLOAD: loop setiap file -> simpan ke storage -> simpan path ke tabel product_images.
     */
    private function saveImages(Request $request, Product $product): void
    {
        if (! $request->hasFile('images')) {
            return;
        }

        foreach ($request->file('images') as $file) {
            $path = $file->store('product-images', 'public');
            $product->images()->create(['path' => $path]);
        }
    }
}
