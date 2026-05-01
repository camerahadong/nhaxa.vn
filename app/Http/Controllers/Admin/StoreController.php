<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class StoreController extends Controller
{
    public function index()
    {
        $stores = Store::orderBy('sort_order')->paginate(20);
        return view('admin.stores.index', compact('stores'));
    }

    public function create()
    {
        return view('admin.stores.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'since_year' => 'nullable|integer',
            'generation' => 'nullable|string|max:100',
            'specialty' => 'nullable|string|max:255',
            'color' => 'nullable|string|max:20',
            'badges' => 'nullable|string',
            'products_count' => 'nullable|integer',
            'reviews_count' => 'nullable|integer',
            'rating' => 'nullable|numeric|min:0|max:5',
            'image' => 'nullable|image|max:5120',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $data['slug'] = Str::slug($data['name']);
        $data['status'] = 'active';
        $data['badges'] = $this->parseTags($request->input('badges'));
        $data['sort_order'] = $data['sort_order'] ?? 0;

        if ($request->filled('image_from_media')) {
            $data['image'] = $request->input('image_from_media');
        } elseif ($request->hasFile('image')) {
            $data['image'] = $this->uploadImage($request->file('image'), 'images/stores');
        }

        Store::create($data);
        return redirect()->route('admin.stores')->with('success', 'Đã thêm cơ sở mới.');
    }

    public function edit(Store $store)
    {
        return view('admin.stores.edit', compact('store'));
    }

    public function update(Request $request, Store $store)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'since_year' => 'nullable|integer',
            'generation' => 'nullable|string|max:100',
            'specialty' => 'nullable|string|max:255',
            'color' => 'nullable|string|max:20',
            'badges' => 'nullable|string',
            'products_count' => 'nullable|integer',
            'reviews_count' => 'nullable|integer',
            'rating' => 'nullable|numeric|min:0|max:5',
            'image' => 'nullable|image|max:5120',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $data['badges'] = $this->parseTags($request->input('badges'));
        $data['slug'] = Str::slug($data['name']);

        if ($request->filled('image_from_media')) {
            $this->deleteOldImage($store->image);
            $data['image'] = $request->input('image_from_media');
        } elseif ($request->hasFile('image')) {
            $this->deleteOldImage($store->image);
            $data['image'] = $this->uploadImage($request->file('image'), 'images/stores');
        }

        $store->update($data);
        return redirect()->route('admin.stores')->with('success', 'Đã cập nhật cơ sở.');
    }

    public function destroy(Store $store)
    {
        $this->deleteOldImage($store->image);
        $store->delete();
        return redirect()->route('admin.stores')->with('success', 'Đã xóa cơ sở.');
    }

    private function parseTags(?string $tags): ?array
    {
        if (empty($tags)) return null;
        return array_values(array_filter(array_map('trim', explode(',', $tags)), fn($v) => $v !== ''));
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
