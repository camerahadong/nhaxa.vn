<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class ContactPageController extends Controller
{
    private array $fields = [
        'contact_hero_title', 'contact_hero_desc',
        'contact_address', 'contact_phone', 'contact_email', 'contact_zalo',
        'contact_hours_weekday', 'contact_hours_saturday', 'contact_hours_sunday',
        'contact_facebook', 'contact_instagram', 'contact_youtube', 'contact_tiktok',
        'contact_map_embed',
    ];

    public function edit()
    {
        $settings = SiteSetting::getMany($this->fields);
        return view('admin.contact-page.edit', compact('settings'));
    }

    public function update(Request $request)
    {
        foreach ($this->fields as $key) {
            SiteSetting::set($key, $request->input($key));
        }

        return back()->with('success', 'Cập nhật trang liên hệ thành công!');
    }
}
