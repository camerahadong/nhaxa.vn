<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProcessPageController extends Controller
{
    public function edit()
    {
        $settings = SiteSetting::where('key', 'like', 'proc_%')->pluck('value', 'key')->toArray();
        return view('admin.process-page.edit', compact('settings'));
    }

    public function update(Request $request)
    {
        // Handle text fields
        foreach ($request->except(['_token', '_method']) as $key => $value) {
            if (str_starts_with($key, 'proc_') && !$request->hasFile($key)) {
                SiteSetting::set($key, $value);
            }
        }

        // Handle image uploads for each step
        for ($i = 1; $i <= 6; $i++) {
            $field = "proc_step{$i}_image";
            if ($request->hasFile($field)) {
                $request->validate([$field => 'image|max:5120']);
                $old = SiteSetting::get($field);
                $path = $this->uploadImage($request->file($field), 'images/process');
                SiteSetting::set($field, $path);
                if ($old && str_starts_with($old, 'images/process/') && file_exists(public_path($old))) {
                    unlink(public_path($old));
                }
            }
        }

        return back()->with('success', 'Cập nhật quy trình sản xuất thành công!');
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
