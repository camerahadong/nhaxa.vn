<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ContactController extends Controller
{
    public function index()
    {
        $s = SiteSetting::getMany([
            'contact_hero_title', 'contact_hero_desc',
            'contact_address', 'contact_phone', 'contact_email', 'contact_zalo',
            'contact_hours_weekday', 'contact_hours_saturday', 'contact_hours_sunday',
            'contact_facebook', 'contact_instagram', 'contact_youtube', 'contact_tiktok',
            'contact_map_embed',
        ]);
        return view('pages.contact', compact('s'));
    }

    public function store(Request $request)
    {
        // 1. Honeypot
        if ($request->filled('website') || $request->filled('url') || $request->filled('email_confirm')) {
            Log::warning('Contact spam blocked (honeypot)', ['ip' => $request->ip()]);
            return $this->fakeSuccess($request);
        }

        // 2. Validation
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => ['nullable', 'string', 'max:20', 'regex:/^(\+?84|0)\d{8,10}$/'],
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string|max:5000',
        ], [
            'phone.regex' => 'Số điện thoại không hợp lệ. Vui lòng nhập số Việt Nam.',
        ]);

        // 3. Spam filter
        if ($this->isSpam($validated['name'], $validated['message'], $request)) {
            return $this->fakeSuccess($request);
        }

        $validated['source'] = $request->input('source', 'village');
        Contact::create($validated);

        return $this->fakeSuccess($request);
    }

    private function isSpam(string $name, string $message, Request $request): bool
    {
        $combined = mb_strtolower($name . ' ' . $message, 'UTF-8');

        $spamKeywords = [
            'google search index', 'seo service', 'rank in google', 'increase traffic',
            'web design', 'wordpress plugin', 'crypto', 'bitcoin', 'casino', 'viagra',
            'cialis', 'loan offer', 'investment opportunity', 'click here',
            'http://', 'https://', '.com/', '.net/', '.io/', 'bit.ly', 'tinyurl',
        ];
        foreach ($spamKeywords as $kw) {
            if (str_contains($combined, $kw)) {
                Log::warning('Contact spam blocked (keyword)', ['ip' => $request->ip(), 'kw' => $kw]);
                return true;
            }
        }

        // Vietnamese check (message dài mà không có ký tự VN → spam Tây)
        if (mb_strlen($message) > 30) {
            $hasVietnamese = preg_match('/[àáạảãâầấậẩẫăằắặẳẵèéẹẻẽêềếệểễìíịỉĩòóọỏõôồốộổỗơờớợởỡùúụủũưừứựửữỳýỵỷỹđÀÁẠẢÃÂẦẤẬẨẪĂẰẮẶẲẴÈÉẸẺẼÊỀẾỆỂỄÌÍỊỈĨÒÓỌỎÕÔỒỐỘỔỖƠỜỚỢỞỠÙÚỤỦŨƯỪỨỰỬỮỲÝỴỶỸĐ]/u', $message);
            if (!$hasVietnamese) {
                Log::warning('Contact spam blocked (no Vietnamese chars)', ['ip' => $request->ip()]);
                return true;
            }
        }

        return false;
    }

    private function fakeSuccess(Request $request)
    {
        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => __('contact.sent_success')]);
        }
        return back()->with('success', __('contact.sent_success'));
    }
}
