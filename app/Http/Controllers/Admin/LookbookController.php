<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lookbook;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LookbookController extends Controller
{
    public function index()
    {
        $lookbooks = Lookbook::orderBy('sort_order')->paginate(20);
        return view('admin.lookbooks.index', compact('lookbooks'));
    }

    public function create()
    {
        return view('admin.lookbooks.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'nullable|string|max:255',
            'credit' => 'nullable|string|max:255',
            'image' => 'nullable|image|max:5120',
            'size' => 'required|in:tall,short',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $data['is_active'] = $request->has('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        if ($request->filled('image_from_media')) {
            $data['image'] = $request->input('image_from_media');
        } elseif ($request->hasFile('image')) {
            $data['image'] = $this->uploadImage($request->file('image'), 'images/lookbook');
        }

        Lookbook::create($data);
        return redirect()->route('admin.lookbooks')->with('success', 'Đã thêm lookbook mới.');
    }

    public function edit(Lookbook $lookbook)
    {
        return view('admin.lookbooks.edit', compact('lookbook'));
    }

    public function update(Request $request, Lookbook $lookbook)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'nullable|string|max:255',
            'credit' => 'nullable|string|max:255',
            'image' => 'nullable|image|max:5120',
            'size' => 'required|in:tall,short',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $data['is_active'] = $request->has('is_active');

        if ($request->filled('image_from_media')) {
            $this->deleteOldImage($lookbook->image);
            $data['image'] = $request->input('image_from_media');
        } elseif ($request->hasFile('image')) {
            $this->deleteOldImage($lookbook->image);
            $data['image'] = $this->uploadImage($request->file('image'), 'images/lookbook');
        }

        $lookbook->update($data);
        return redirect()->route('admin.lookbooks')->with('success', 'Đã cập nhật lookbook.');
    }

    public function destroy(Lookbook $lookbook)
    {
        $this->deleteOldImage($lookbook->image);
        $lookbook->delete();
        return redirect()->route('admin.lookbooks')->with('success', 'Đã xóa lookbook.');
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
