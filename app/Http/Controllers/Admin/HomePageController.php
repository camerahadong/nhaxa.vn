<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class HomePageController extends Controller
{
    public function edit()
    {
        $settings = SiteSetting::where('key', 'like', 'home_%')->pluck('value', 'key')->toArray();
        return view('admin.home-page.edit', compact('settings'));
    }

    public function update(Request $request)
    {
        // Save all home_* text fields (including home_heritage_img1/2/3 paths from media picker)
        foreach ($request->except(['_token', '_method']) as $key => $value) {
            if (str_starts_with($key, 'home_') && is_string($value)) {
                SiteSetting::set($key, $value);
            }
        }

        return back()->with('success', 'Cập nhật trang chủ thành công!');
    }
}
