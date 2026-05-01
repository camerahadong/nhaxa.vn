<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SilkPattern;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SilkPatternController extends Controller
{
    public function index()
    {
        $patterns = SilkPattern::orderBy('sort_order')->paginate(20);
        return view('admin.patterns.index', compact('patterns'));
    }

    public function create()
    {
        return view('admin.patterns.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:5120',
            'origin' => 'nullable|string|max:255',
            'technique' => 'nullable|string|max:255',
            'material' => 'nullable|string|max:255',
            'category' => 'nullable|string|max:255',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ]);

        $data['slug'] = Str::slug($data['name']);
        $data['is_active'] = $request->has('is_active');

        if ($request->filled('image_from_media')) {
            $data['image'] = $request->input('image_from_media');
        } elseif ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '-' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/patterns'), $filename);
            $data['image'] = 'images/patterns/' . $filename;
        }

        SilkPattern::create($data);

        return redirect()->route('admin.patterns')->with('success', 'Đã thêm hoa văn mới.');
    }

    public function edit(SilkPattern $pattern)
    {
        return view('admin.patterns.edit', compact('pattern'));
    }

    public function update(Request $request, SilkPattern $pattern)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:5120',
            'origin' => 'nullable|string|max:255',
            'technique' => 'nullable|string|max:255',
            'material' => 'nullable|string|max:255',
            'category' => 'nullable|string|max:255',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ]);

        $data['is_active'] = $request->has('is_active');

        if ($request->filled('image_from_media')) {
            $data['image'] = $request->input('image_from_media');
        } elseif ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '-' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/patterns'), $filename);
            $data['image'] = 'images/patterns/' . $filename;
        }

        $pattern->update($data);

        return redirect()->route('admin.patterns')->with('success', 'Đã cập nhật hoa văn.');
    }

    public function destroy(SilkPattern $pattern)
    {
        $pattern->delete();
        return redirect()->route('admin.patterns')->with('success', 'Đã xóa hoa văn.');
    }
}
