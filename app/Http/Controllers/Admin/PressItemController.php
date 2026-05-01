<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PressItem;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PressItemController extends Controller
{
    public function index()
    {
        $pressItems = PressItem::orderBy('group')->orderBy('sort_order')->paginate(30);
        return view('admin.press.index', compact('pressItems'));
    }

    public function create()
    {
        return view('admin.press.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'source' => 'required|string|max:255',
            'url' => 'required|url|max:500',
            'title' => 'required|string|max:500',
            'description' => 'nullable|string|max:1000',
            'logo' => 'nullable|image|max:2048',
            'group' => 'required|in:main,other',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $data['is_active'] = $request->has('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        if ($request->hasFile('logo')) {
            $data['logo'] = $this->uploadImage($request->file('logo'), 'images/press');
        }

        PressItem::create($data);
        return redirect()->route('admin.press')->with('success', 'Đã thêm báo chí mới.');
    }

    public function edit(PressItem $pressItem)
    {
        return view('admin.press.edit', compact('pressItem'));
    }

    public function update(Request $request, PressItem $pressItem)
    {
        $data = $request->validate([
            'source' => 'required|string|max:255',
            'url' => 'required|url|max:500',
            'title' => 'required|string|max:500',
            'description' => 'nullable|string|max:1000',
            'logo' => 'nullable|image|max:2048',
            'group' => 'required|in:main,other',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $data['is_active'] = $request->has('is_active');

        if ($request->hasFile('logo')) {
            $this->deleteOldImage($pressItem->logo);
            $data['logo'] = $this->uploadImage($request->file('logo'), 'images/press');
        }

        $pressItem->update($data);
        return redirect()->route('admin.press')->with('success', 'Đã cập nhật báo chí.');
    }

    public function destroy(PressItem $pressItem)
    {
        $this->deleteOldImage($pressItem->logo);
        $pressItem->delete();
        return redirect()->route('admin.press')->with('success', 'Đã xóa báo chí.');
    }

    private function uploadImage($file, string $dir): string
    {
        if (!is_dir(public_path($dir))) {
            mkdir(public_path($dir), 0755, true);
        }
        $filename = time() . '-' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
        $file->move(public_path($dir), $filename);
        return $dir . '/' . $filename;
    }

    private function deleteOldImage(?string $path): void
    {
        if ($path && str_starts_with($path, 'images/press/') && file_exists(public_path($path))) {
            unlink(public_path($path));
        }
    }
}
