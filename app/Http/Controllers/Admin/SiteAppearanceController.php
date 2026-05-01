<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SiteAppearanceController extends Controller
{
    private array $imageKeys = [
        'site_logo',
        'site_og_image',
        'site_placeholder_image',
        'heritage_image_1',
        'heritage_image_2',
        'heritage_image_3',
        'village_hero_image',
        'village_about_image',
        'village_process_image',
        'village_product_image',
        'village_auth_image',
        'village_health_image',
        'village_tour_image',
        'village_shop_image',
    ];

    public function edit()
    {
        $settings = SiteSetting::whereIn('key', $this->imageKeys)->pluck('value', 'key')->toArray();
        return view('admin.appearance.edit', compact('settings'));
    }

    public function update(Request $request)
    {
        foreach ($this->imageKeys as $key) {
            if ($request->hasFile($key)) {
                $request->validate([$key => 'image|max:5120']);
                $old = SiteSetting::get($key);
                $path = $this->uploadImage($request->file($key), 'images/site');
                SiteSetting::set($key, $path);
                // Don't delete old files that are original hardcoded assets
                if ($old && str_starts_with($old, 'images/site/') && file_exists(public_path($old))) {
                    unlink(public_path($old));
                }
            }
        }

        return back()->with('success', 'Cập nhật giao diện thành công!');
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
}
