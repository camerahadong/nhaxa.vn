<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    public function index()
    {
        $testimonials = Testimonial::orderBy('sort_order')->paginate(20);
        return view('admin.testimonials.index', compact('testimonials'));
    }

    public function create()
    {
        return view('admin.testimonials.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'nullable|string|max:255',
            'stars' => 'required|integer|min:1|max:5',
            'text' => 'required|string|max:2000',
            'product' => 'nullable|string|max:255',
            'avatar_initials' => 'nullable|string|max:5',
            'avatar_bg' => 'nullable|string|max:10',
            'avatar_color' => 'nullable|string|max:10',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $data['is_active'] = $request->has('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        Testimonial::create($data);
        return redirect()->route('admin.testimonials')->with('success', 'Đã thêm đánh giá mới.');
    }

    public function edit(Testimonial $testimonial)
    {
        return view('admin.testimonials.edit', compact('testimonial'));
    }

    public function update(Request $request, Testimonial $testimonial)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'nullable|string|max:255',
            'stars' => 'required|integer|min:1|max:5',
            'text' => 'required|string|max:2000',
            'product' => 'nullable|string|max:255',
            'avatar_initials' => 'nullable|string|max:5',
            'avatar_bg' => 'nullable|string|max:10',
            'avatar_color' => 'nullable|string|max:10',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $data['is_active'] = $request->has('is_active');

        $testimonial->update($data);
        return redirect()->route('admin.testimonials')->with('success', 'Đã cập nhật đánh giá.');
    }

    public function destroy(Testimonial $testimonial)
    {
        $testimonial->delete();
        return redirect()->route('admin.testimonials')->with('success', 'Đã xóa đánh giá.');
    }
}
