<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::orderBy('sort_order')->paginate(20);
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        return view('admin.products.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'nullable|numeric',
            'old_price' => 'nullable|numeric',
            'image' => 'nullable|image|max:5120',
            'category' => 'nullable|string|max:255',
            'store_name' => 'nullable|string|max:255',
            'tag' => 'nullable|string|max:100',
            'tag_color' => 'nullable|string|max:20',
            'badge' => 'nullable|string|max:100',
            'is_featured' => 'boolean',
            'is_flash_sale' => 'boolean',
            'discount_percent' => 'nullable|integer|min:0|max:100',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $data['slug'] = Str::slug($data['name']);
        $data['status'] = 'active';
        $data['is_featured'] = $request->has('is_featured');
        $data['is_flash_sale'] = $request->has('is_flash_sale');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        if ($request->filled('image_from_media')) {
            $data['image'] = $request->input('image_from_media');
        } elseif ($request->hasFile('image')) {
            $data['image'] = $this->uploadImage($request->file('image'), 'images/products');
        }

        Product::create($data);
        return redirect()->route('admin.products')->with('success', 'Đã thêm sản phẩm mới.');
    }

    public function edit(Product $product)
    {
        return view('admin.products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'nullable|numeric',
            'old_price' => 'nullable|numeric',
            'image' => 'nullable|image|max:5120',
            'category' => 'nullable|string|max:255',
            'store_name' => 'nullable|string|max:255',
            'tag' => 'nullable|string|max:100',
            'tag_color' => 'nullable|string|max:20',
            'badge' => 'nullable|string|max:100',
            'is_featured' => 'boolean',
            'is_flash_sale' => 'boolean',
            'discount_percent' => 'nullable|integer|min:0|max:100',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $data['is_featured'] = $request->has('is_featured');
        $data['is_flash_sale'] = $request->has('is_flash_sale');
        $data['slug'] = Str::slug($data['name']);

        if ($request->filled('image_from_media')) {
            $this->deleteOldImage($product->image);
            $data['image'] = $request->input('image_from_media');
        } elseif ($request->hasFile('image')) {
            $this->deleteOldImage($product->image);
            $data['image'] = $this->uploadImage($request->file('image'), 'images/products');
        }

        $product->update($data);
        return redirect()->route('admin.products')->with('success', 'Đã cập nhật sản phẩm.');
    }

    public function destroy(Product $product)
    {
        $this->deleteOldImage($product->image);
        $product->delete();
        return redirect()->route('admin.products')->with('success', 'Đã xóa sản phẩm.');
    }

    private function uploadImage($file, string $dir): string
    {
        $filename = time() . '-' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
        $file->move(public_path($dir), $filename);
        return $dir . '/' . $filename;
    }

    private function deleteOldImage(?string $path): void
    {
        if ($path && file_exists(public_path($path))) {
            unlink(public_path($path));
        }
    }
}
