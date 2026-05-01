<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Artisan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ArtisanController extends Controller
{
    public function index()
    {
        $artisans = Artisan::orderBy('sort_order')->paginate(20);
        return view('admin.artisans.index', compact('artisans'));
    }

    public function create()
    {
        return view('admin.artisans.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'nullable|string|max:255',
            'experience' => 'nullable|string|max:255',
            'quote' => 'nullable|string',
            'bio' => 'nullable|string',
            'image' => 'nullable|image|max:5120',
            'video_url' => 'nullable|string|max:500',
            'tags' => 'nullable|string',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $data['slug'] = Str::slug($data['name']);
        $data['is_active'] = $request->has('is_active');
        $data['tags'] = $this->parseTags($request->input('tags'));
        $data['sort_order'] = $data['sort_order'] ?? 0;

        if ($request->filled('image_from_media')) {
            $data['image'] = $request->input('image_from_media');
        } elseif ($request->hasFile('image')) {
            $data['image'] = $this->uploadImage($request->file('image'), 'images/artisans');
        }

        Artisan::create($data);

        return redirect()->route('admin.artisans')->with('success', 'Đã thêm nghệ nhân mới.');
    }

    public function edit(Artisan $artisan)
    {
        return view('admin.artisans.edit', compact('artisan'));
    }

    public function update(Request $request, Artisan $artisan)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'nullable|string|max:255',
            'experience' => 'nullable|string|max:255',
            'quote' => 'nullable|string',
            'bio' => 'nullable|string',
            'image' => 'nullable|image|max:5120',
            'video_url' => 'nullable|string|max:500',
            'tags' => 'nullable|string',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $data['is_active'] = $request->has('is_active');
        $data['tags'] = $this->parseTags($request->input('tags'));

        if ($request->filled('image_from_media')) {
            $this->deleteOldImage($artisan->image);
            $data['image'] = $request->input('image_from_media');
        } elseif ($request->hasFile('image')) {
            $this->deleteOldImage($artisan->image);
            $data['image'] = $this->uploadImage($request->file('image'), 'images/artisans');
        }

        $artisan->update($data);

        return redirect()->route('admin.artisans')->with('success', 'Đã cập nhật nghệ nhân.');
    }

    public function destroy(Artisan $artisan)
    {
        $this->deleteOldImage($artisan->image);
        $artisan->delete();
        return redirect()->route('admin.artisans')->with('success', 'Đã xóa nghệ nhân.');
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
