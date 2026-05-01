<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $query = Post::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $posts = $query->latest()->paginate(20);
        $categories = Post::select('category')->distinct()->pluck('category');

        return view('admin.blog.index', compact('posts', 'categories'));
    }

    public function create()
    {
        return view('admin.blog.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'excerpt' => 'nullable|string',
            'category' => 'required|string',
            'author' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:5120',
        ]);

        $slug = Str::slug($validated['title']);
        $originalSlug = $slug;
        $counter = 1;
        while (Post::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter++;
        }

        $imagePath = null;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/blog'), $filename);
            $imagePath = 'images/blog/' . $filename;
        }

        Post::create([
            'title' => $validated['title'],
            'slug' => $slug,
            'content' => $this->sanitizeHtml($validated['content']),
            'excerpt' => $validated['excerpt'] ?? null,
            'image' => $imagePath,
            'author' => $validated['author'],
            'category' => $validated['category'],
            'status' => $request->input('status', 'published'),
            'published_at' => now(),
        ]);

        return redirect()->route('admin.blog')->with('success', 'Đăng bài viết thành công!');
    }

    public function edit(Post $post)
    {
        return view('admin.blog.edit', compact('post'));
    }

    public function update(Request $request, Post $post)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'excerpt' => 'nullable|string',
            'category' => 'required|string',
            'author' => 'required|string',
            'status' => 'required|in:published,draft',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:5120',
        ]);

        if ($validated['title'] !== $post->title) {
            $slug = Str::slug($validated['title']);
            $originalSlug = $slug;
            $counter = 1;
            while (Post::where('slug', $slug)->where('id', '!=', $post->id)->exists()) {
                $slug = $originalSlug . '-' . $counter++;
            }
            $post->slug = $slug;
        }

        if ($request->hasFile('image')) {
            if ($post->image && file_exists(public_path($post->image))) {
                unlink(public_path($post->image));
            }
            $file = $request->file('image');
            $filename = time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/blog'), $filename);
            $post->image = 'images/blog/' . $filename;
        }

        $post->title = $validated['title'];
        $post->content = $this->sanitizeHtml($validated['content']);
        $post->excerpt = $validated['excerpt'] ?? null;
        $post->author = $validated['author'];
        $post->category = $validated['category'];
        $post->status = $validated['status'];
        $post->save();

        return redirect()->route('admin.blog.edit', $post)->with('success', 'Cập nhật bài viết thành công!');
    }

    public function destroy(Post $post)
    {
        if ($post->image && file_exists(public_path($post->image))) {
            @unlink(public_path($post->image));
        }

        // Delete inline imported images
        preg_match_all('/images\/blog\/import\/[^"\'<>\s]+/', $post->content, $matches);
        if (!empty($matches[0])) {
            foreach ($matches[0] as $imgPath) {
                $fullPath = public_path($imgPath);
                if (file_exists($fullPath)) {
                    @unlink($fullPath);
                }
            }
        }

        // Clean up empty slug folder
        if ($post->slug) {
            $slugDir = public_path('images/blog/import/' . $post->slug);
            if (is_dir($slugDir) && count(scandir($slugDir)) <= 2) {
                @rmdir($slugDir);
            }
        }

        $post->delete();

        return redirect()->route('admin.blog')->with('success', 'Đã xóa bài viết!');
    }

    public function uploadImage(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png,gif,webp|max:5120',
        ]);

        $file = $request->file('image');
        $filename = time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('images/blog/content'), $filename);
        $url = asset('images/blog/content/' . $filename);

        return response()->json(['url' => $url]);
    }

    public function listImages()
    {
        $images = [];
        $dirs = ['images/blog/content', 'images/blog/import', 'images/blog'];
        foreach ($dirs as $dir) {
            $path = public_path($dir);
            if (!is_dir($path)) continue;
            $iterator = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($path));
            foreach ($iterator as $file) {
                if ($file->isFile() && in_array(strtolower($file->getExtension()), ['jpg','jpeg','png','gif','webp'])) {
                    $rel = str_replace(public_path('/'), '', $file->getPathname());
                    $images[] = [
                        'url' => asset($rel),
                        'name' => $file->getFilename(),
                        'size' => $file->getSize(),
                        'time' => $file->getMTime(),
                    ];
                }
            }
        }
        usort($images, fn($a, $b) => $b['time'] - $a['time']);
        return response()->json(array_slice($images, 0, 100));
    }

    public function import()
    {
        return view('admin.blog.import');
    }

    public function importStore(Request $request)
    {
        $request->validate([
            'xml_files' => 'required|array',
            'xml_files.*' => 'file|max:51200',
            'category' => 'nullable|string|max:100',
            'author' => 'nullable|string|max:100',
            'skip_duplicates' => 'nullable|boolean',
            'clean_content' => 'nullable|boolean',
            'download_images' => 'nullable|boolean',
        ]);

        $overrideCategory = $request->input('category') ?: null;
        $overrideAuthor = $request->input('author') ?: null;
        $skipDuplicates = $request->boolean('skip_duplicates', true);
        $cleanContent = $request->boolean('clean_content', true);
        $downloadImages = $request->boolean('download_images', true);

        $imported = 0;
        $skipped = 0;
        $errors = [];

        foreach ($request->file('xml_files') as $file) {
            $extension = strtolower($file->getClientOriginalExtension());
            if (!in_array($extension, ['xml', 'wxr'])) {
                $errors[] = $file->getClientOriginalName() . ': không phải file XML.';
                continue;
            }

            $xmlContent = file_get_contents($file->getRealPath());
            libxml_use_internal_errors(true);
            $xml = simplexml_load_string($xmlContent);
            if ($xml === false) {
                $errors[] = $file->getClientOriginalName() . ': file XML không hợp lệ.';
                continue;
            }

            $result = $this->processWxrXml($xml, $overrideCategory, $overrideAuthor, $skipDuplicates, $cleanContent, $downloadImages);
            $imported += $result['imported'];
            $skipped += $result['skipped'];
            if (!empty($result['errors'])) {
                $errors = array_merge($errors, $result['errors']);
            }
        }

        $msg = "Đã import {$imported} bài viết thành công!";
        if ($skipped > 0) {
            $msg .= " Bỏ qua {$skipped} bài trùng lặp.";
        }
        if (!empty($errors)) {
            $msg .= ' Lỗi: ' . implode('; ', array_slice($errors, 0, 5));
        }

        return redirect()->route('admin.blog')->with('success', $msg);
    }

    /**
     * Sanitize HTML: remove dangerous tags and attributes to prevent XSS
     */
    private function sanitizeHtml(string $content): string
    {
        // Remove <script> tags and content
        $content = preg_replace('/<script\b[^>]*>.*?<\/script>/is', '', $content);

        // Remove <iframe> tags and content
        $content = preg_replace('/<iframe\b[^>]*>.*?<\/iframe>/is', '', $content);

        // Remove <object>, <embed>, <applet> tags
        $content = preg_replace('/<(object|embed|applet)\b[^>]*>.*?<\/\1>/is', '', $content);
        $content = preg_replace('/<(object|embed|applet)\b[^>]*\/?>/is', '', $content);

        // Remove <form> tags and content
        $content = preg_replace('/<form\b[^>]*>.*?<\/form>/is', '', $content);

        // Remove <link>, <meta>, <base> tags
        $content = preg_replace('/<(link|meta|base)\b[^>]*\/?>/is', '', $content);

        // Remove on* event attributes (onclick, onerror, onload, onmouseover, etc.)
        $content = preg_replace('/\s+on\w+\s*=\s*"[^"]*"/i', '', $content);
        $content = preg_replace('/\s+on\w+\s*=\s*\'[^\']*\'/i', '', $content);
        $content = preg_replace('/\s+on\w+\s*=\s*[^\s>]*/i', '', $content);

        // Remove javascript: and vbscript: in href/src/action attributes
        $content = preg_replace('/(href|src|action)\s*=\s*["\']?\s*javascript\s*:[^"\'>\s]*/i', '$1=""', $content);
        $content = preg_replace('/(href|src|action)\s*=\s*["\']?\s*vbscript\s*:[^"\'>\s]*/i', '$1=""', $content);

        // Remove expression() in style attributes (IE CSS exploit)
        $content = preg_replace('/style\s*=\s*"[^"]*expression\s*\([^)]*\)[^"]*"/i', '', $content);

        // Remove data: URIs in src except images (already handled separately)
        $content = preg_replace('/(src)\s*=\s*["\']data:(?!image\/)[^"\']*["\']/i', '$1=""', $content);

        // Clean excessive empty paragraphs from Quill editor
        $content = preg_replace('/(<p>\s*<br\s*\/?>\s*<\/p>\s*){3,}/i', '<p><br></p>', $content);
        $content = preg_replace('/(<br\s*\/?>[\s\n]*){3,}/i', '<br><br>', $content);

        return trim($content);
    }

    /**
     * Extract first image URL from HTML content for use as featured image
     */
    private function extractFirstImage(string $content): ?string
    {
        if (preg_match('/<img[^>]+src=["\']([^"\']+)["\'][^>]*>/i', $content, $match)) {
            $src = $match[1];
            // Skip tiny tracking pixels / spacers (1x1, transparent, etc.)
            if (preg_match('/spacer|pixel|tracking|blank|transparent|1x1/i', $src)) {
                // Try next image
                if (preg_match_all('/<img[^>]+src=["\']([^"\']+)["\'][^>]*>/i', $content, $matches)) {
                    foreach ($matches[1] as $imgSrc) {
                        if (!preg_match('/spacer|pixel|tracking|blank|transparent|1x1/i', $imgSrc)) {
                            return $imgSrc;
                        }
                    }
                }
                return null;
            }
            return $src;
        }
        return null;
    }

    /**
     * Clean WordPress content: remove shortcodes, block comments, unnecessary markup
     */
    private function cleanWordPressContent(string $content): string
    {
        // Remove WordPress block comments <!-- wp:xxx --> and <!-- /wp:xxx -->
        $content = preg_replace('/<!--\s*\/?wp:[^>]*-->/s', '', $content);

        // Remove common WordPress shortcodes but keep inner content
        // [caption]...[/caption] → keep inner content
        $content = preg_replace('/\[caption[^\]]*\](.*?)\[\/caption\]/s', '$1', $content);

        // [gallery ...] → remove entirely
        $content = preg_replace('/\[gallery[^\]]*\]/s', '', $content);

        // [vc_row], [vc_column], [vc_column_text] and similar Visual Composer shortcodes
        $content = preg_replace('/\[\/?vc_[^\]]*\]/s', '', $content);

        // [et_pb_*] Divi builder shortcodes
        $content = preg_replace('/\[\/?et_pb_[^\]]*\]/s', '', $content);

        // [fusion_*] Avada builder shortcodes
        $content = preg_replace('/\[\/?fusion_[^\]]*\]/s', '', $content);

        // [su_*] Starter Units shortcodes
        $content = preg_replace('/\[\/?su_[^\]]*\]/s', '', $content);

        // Generic: remove remaining shortcodes like [something attr="val"]...[/something]
        // but keep inner content for paired tags
        $content = preg_replace('/\[(\w+)[^\]]*\](.*?)\[\/\1\]/s', '$2', $content);

        // Remove remaining self-closing shortcodes [something ...]
        $content = preg_replace('/\[\w+[^\]]*\/?\]/s', '', $content);

        // Remove Gutenberg block wrapper divs with wp-block-* classes
        $content = preg_replace('/<div[^>]*class="[^"]*wp-block-[^"]*"[^>]*>/i', '', $content);

        // Remove inline styles from common tags (keep the tags, remove style attr)
        $content = preg_replace('/(<(?:p|div|span|h[1-6]|ul|ol|li|table|tr|td|th|blockquote|figure|figcaption)[^>]*?)\s+style="[^"]*"/i', '$1', $content);

        // Remove empty paragraphs and divs
        $content = preg_replace('/<p[^>]*>\s*(&nbsp;|\xc2\xa0)?\s*<\/p>/i', '', $content);
        $content = preg_replace('/<div[^>]*>\s*<\/div>/i', '', $content);

        // Remove unnecessary &nbsp;
        $content = str_replace('&nbsp;', ' ', $content);

        // Remove WordPress-specific CSS classes
        $content = preg_replace('/\s*class="[^"]*wp-[^"]*"/i', '', $content);
        $content = preg_replace('/\s*class="[^"]*alignnone[^"]*"/i', '', $content);
        $content = preg_replace('/\s*class="[^"]*aligncenter[^"]*"/i', '', $content);
        $content = preg_replace('/\s*class="[^"]*alignleft[^"]*"/i', '', $content);
        $content = preg_replace('/\s*class="[^"]*alignright[^"]*"/i', '', $content);
        $content = preg_replace('/\s*class="[^"]*size-[^"]*"/i', '', $content);

        // Remove data-* attributes
        $content = preg_replace('/\s*data-\w+(?:-\w+)*="[^"]*"/i', '', $content);

        // Fix WordPress tables: single-row tables with many <td> should be split into proper rows
        $content = preg_replace_callback('/<table><tbody><tr>((?:<td>.*?<\/td>)+)<\/tr><\/tbody><\/table>/s', function($match) {
            preg_match_all('/<td>(.*?)<\/td>/s', $match[1], $cells);
            if (empty($cells[1]) || count($cells[1]) <= 3) {
                return $match[0]; // Already fine
            }
            // Smart column detection: try 4, 5, 3, 2 — pick first that divides evenly
            $cellCount = count($cells[1]);
            $cols = 3; // default
            foreach ([4, 5, 3, 2] as $try) {
                if ($cellCount % $try === 0 && $cellCount / $try >= 2) {
                    $cols = $try;
                    break;
                }
            }
            $rows = array_chunk($cells[1], $cols);
            $html = '<table><thead><tr>';
            foreach ($rows[0] as $cell) {
                $html .= '<th>' . $cell . '</th>';
            }
            $html .= '</tr></thead><tbody>';
            for ($i = 1; $i < count($rows); $i++) {
                $html .= '<tr>';
                foreach ($rows[$i] as $cell) {
                    $html .= '<td>' . $cell . '</td>';
                }
                $html .= '</tr>';
            }
            $html .= '</tbody></table>';
            return $html;
        }, $content);

        // Clean up excessive whitespace/newlines
        $content = preg_replace('/\n{3,}/', "\n\n", $content);
        $content = preg_replace('/(<br\s*\/?>){3,}/i', '<br><br>', $content);

        // Remove empty class/id attributes left behind
        $content = preg_replace('/\s+class=""/i', '', $content);
        $content = preg_replace('/\s+id=""/i', '', $content);

        return trim($content);
    }

    /**
     * Download an external image and save locally
     */
    private function downloadImage(string $url, string $slug, int &$counter): ?string
    {
        // Skip if already a local URL
        if (strpos($url, asset('')) === 0 || !filter_var($url, FILTER_VALIDATE_URL)) {
            return null;
        }

        // Only download from http/https
        if (!preg_match('/^https?:\/\//i', $url)) {
            return null;
        }

        try {
            $context = stream_context_create([
                'http' => [
                    'timeout' => 15,
                    'user_agent' => 'Mozilla/5.0 (compatible; NhaXa-Importer/1.0)',
                    'follow_location' => true,
                    'max_redirects' => 3,
                ],
                'ssl' => [
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                ],
            ]);

            $imageData = @file_get_contents($url, false, $context);
            if ($imageData === false || strlen($imageData) < 100) {
                return null;
            }

            // Limit: 10MB
            if (strlen($imageData) > 10 * 1024 * 1024) {
                return null;
            }

            // Detect image type from content
            $finfo = new \finfo(FILEINFO_MIME_TYPE);
            $mimeType = $finfo->buffer($imageData);
            $extMap = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/gif' => 'gif',
                'image/webp' => 'webp',
                'image/svg+xml' => 'svg',
            ];

            if (!isset($extMap[$mimeType])) {
                // Try from URL extension
                $pathInfo = pathinfo(parse_url($url, PHP_URL_PATH));
                $ext = strtolower($pathInfo['extension'] ?? '');
                if (!in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                    return null;
                }
                if ($ext === 'jpeg') $ext = 'jpg';
            } else {
                $ext = $extMap[$mimeType];
            }

            $counter++;
            $folder = 'images/blog/import/' . $slug;
            $dir = public_path($folder);
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $filename = $slug . '-' . $counter . '.' . $ext;
            file_put_contents($dir . '/' . $filename, $imageData);

            return asset($folder . '/' . $filename);
        } catch (\Exception $e) {
            Log::warning('Import image download failed: ' . $url . ' — ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Auto-generate excerpt from content
     */
    private function generateExcerpt(string $content, int $maxLength = 200): string
    {
        $text = strip_tags($content);
        $text = html_entity_decode($text, ENT_QUOTES, 'UTF-8');
        $text = preg_replace('/\s+/', ' ', $text);
        $text = trim($text);

        if (mb_strlen($text) <= $maxLength) {
            return $text;
        }

        $truncated = mb_substr($text, 0, $maxLength);
        $lastSpace = mb_strrpos($truncated, ' ');
        if ($lastSpace !== false && $lastSpace > $maxLength * 0.7) {
            $truncated = mb_substr($truncated, 0, $lastSpace);
        }

        return $truncated . '...';
    }

    private function processWxrXml($xml, ?string $overrideCategory, ?string $overrideAuthor, bool $skipDuplicates, bool $cleanContent, bool $downloadImages): array
    {
        $namespaces = $xml->getNamespaces(true);
        $wpNs = $namespaces['wp'] ?? 'http://wordpress.org/export/1.2/';
        $contentNs = $namespaces['content'] ?? 'http://purl.org/rss/1.0/modules/content/';
        $excerptNs = $namespaces['excerpt'] ?? 'http://wordpress.org/export/1.2/excerpt/';
        $dcNs = $namespaces['dc'] ?? 'http://purl.org/dc/elements/1.1/';

        $channel = $xml->channel;
        $items = $channel->item ?? [];

        // Extract WordPress site URL for internal link rewriting
        $wpSiteUrl = (string) ($channel->link ?? '');
        $wpBaseUrl = rtrim($wpSiteUrl, '/');

        // First pass: collect attachments
        $attachments = [];
        foreach ($items as $item) {
            $wp = $item->children($wpNs);
            $postType = (string) $wp->post_type;
            if ($postType === 'attachment') {
                $postId = (string) $wp->post_id;
                $attachmentUrl = (string) $wp->attachment_url;
                if ($postId) {
                    $attachments[$postId] = [
                        'url' => $attachmentUrl,
                    ];
                }
            }
        }

        // Second pass: import posts
        $imported = 0;
        $skipped = 0;
        $errors = [];

        foreach ($items as $item) {
            $wp = $item->children($wpNs);
            $postType = (string) $wp->post_type;
            if ($postType !== 'post') {
                continue;
            }

            $title = (string) $item->title;
            $slug = (string) $wp->post_name;
            $content = (string) $item->children($contentNs)->encoded;
            $excerpt = (string) $item->children($excerptNs)->encoded;
            $author = (string) $item->children($dcNs)->creator;
            $wpStatus = (string) $wp->status;
            $pubDate = (string) $item->pubDate;

            // Skip empty titles
            if (empty(trim($title))) {
                continue;
            }

            // Duplicate detection: check by title similarity
            if ($skipDuplicates) {
                $exists = Post::where('title', $title)->exists();
                if (!$exists) {
                    // Also check slug
                    $baseSlugCheck = $slug ?: Str::slug($title);
                    $exists = Post::where('slug', $baseSlugCheck)->exists();
                }
                if ($exists) {
                    $skipped++;
                    continue;
                }
            }

            // Category from XML
            $category = null;
            $tags = [];
            foreach ($item->category as $cat) {
                $domain = (string) $cat->attributes()->domain;
                if ($domain === 'category' && !$category) {
                    $category = (string) $cat;
                } elseif ($domain === 'post_tag') {
                    $tags[] = (string) $cat;
                }
            }

            // Extract postmeta: thumbnail, Yoast/RankMath SEO
            $thumbnailId = null;
            $metaTitle = null;
            $metaDescription = null;
            $focusKeyword = null;
            foreach ($wp->postmeta as $meta) {
                $metaKey = (string) $meta->meta_key;
                $metaValue = (string) $meta->meta_value;
                switch ($metaKey) {
                    case '_thumbnail_id':
                        $thumbnailId = $metaValue;
                        break;
                    // Yoast SEO
                    case '_yoast_wpseo_title':
                        $metaTitle = $metaTitle ?: $metaValue;
                        break;
                    case '_yoast_wpseo_metadesc':
                        $metaDescription = $metaDescription ?: $metaValue;
                        break;
                    case '_yoast_wpseo_focuskw':
                        $focusKeyword = $focusKeyword ?: $metaValue;
                        break;
                    // RankMath SEO
                    case 'rank_math_title':
                        $metaTitle = $metaTitle ?: $metaValue;
                        break;
                    case 'rank_math_description':
                        $metaDescription = $metaDescription ?: $metaValue;
                        break;
                    case 'rank_math_focus_keyword':
                        $focusKeyword = $focusKeyword ?: $metaValue;
                        break;
                }
            }

            $baseSlug = $slug ?: Str::slug($title);
            if (empty($baseSlug)) {
                $baseSlug = 'post-' . time() . '-' . rand(100, 999);
            }

            // Clean WordPress content
            if ($cleanContent) {
                $content = $this->cleanWordPressContent($content);
            }

            // Sanitize HTML to prevent XSS
            $content = $this->sanitizeHtml($content);

            // Image counter for this post
            $imgCounter = 0;

            // Resolve featured image — download if enabled
            $image = null;
            if ($thumbnailId && isset($attachments[$thumbnailId])) {
                $attUrl = $attachments[$thumbnailId]['url'];
                if ($attUrl && filter_var($attUrl, FILTER_VALIDATE_URL)) {
                    if ($downloadImages) {
                        $localPath = $this->downloadImage($attUrl, $baseSlug, $imgCounter);
                        $image = $localPath ?: $attUrl;
                    } else {
                        $image = $attUrl;
                    }
                }
            }

            // Process base64 images in content
            $contentSlug = $baseSlug;
            $content = preg_replace_callback(
                '/<img([^>]*)\ssrc=["\']data:image\/([a-z]+);base64,([^"\']+)["\']([^>]*)>/i',
                function ($matches) use (&$imgCounter, $contentSlug) {
                    $beforeSrc = $matches[1];
                    $ext = $matches[2];
                    $base64Data = $matches[3];
                    $afterSrc = $matches[4];

                    $allowedExts = ['jpeg', 'jpg', 'png', 'gif', 'webp'];
                    if (!in_array($ext, $allowedExts)) {
                        return $matches[0];
                    }

                    $decoded = base64_decode($base64Data, true);
                    if ($decoded === false || strlen($decoded) > 10 * 1024 * 1024) {
                        return $matches[0];
                    }

                    $imgCounter++;
                    $ext = $ext === 'jpeg' ? 'jpg' : $ext;
                    $folder = 'images/blog/import/' . $contentSlug;
                    $dir = public_path($folder);
                    if (!is_dir($dir)) {
                        mkdir($dir, 0755, true);
                    }
                    $filename = $contentSlug . '-' . $imgCounter . '.' . $ext;
                    file_put_contents($dir . '/' . $filename, $decoded);
                    $newSrc = asset($folder . '/' . $filename);

                    return '<img' . $beforeSrc . ' src="' . $newSrc . '"' . $afterSrc . '>';
                },
                $content
            );

            // Download external images in content
            if ($downloadImages) {
                $content = preg_replace_callback(
                    '/<img([^>]*)\ssrc=["\']((https?:\/\/[^"\']+))["\']([^>]*)>/i',
                    function ($matches) use (&$imgCounter, $contentSlug) {
                        $beforeSrc = $matches[1];
                        $url = $matches[2];
                        $afterSrc = $matches[4];

                        // Skip already-local images
                        if (strpos($url, url('/')) === 0) {
                            return $matches[0];
                        }

                        $localPath = $this->downloadImage($url, $contentSlug, $imgCounter);
                        if ($localPath) {
                            return '<img' . $beforeSrc . ' src="' . $localPath . '"' . $afterSrc . '>';
                        }

                        return $matches[0]; // Keep original if download fails
                    },
                    $content
                );
            }

            // Auto-detect featured image from content if none found (after image processing)
            if (!$image && !empty($content)) {
                $firstImg = $this->extractFirstImage($content);
                if ($firstImg) {
                    $image = $firstImg;
                }
            }

            // Rewrite internal links from old WordPress domain to nhaxa.vn
            if ($wpBaseUrl && $wpBaseUrl !== url('/')) {
                $content = str_replace($wpBaseUrl, url('/'), $content);
            }

            // Map status — always publish on import
            $status = 'published';

            // Parse published_at
            $publishedAt = now();
            if ($pubDate) {
                try {
                    $publishedAt = \Carbon\Carbon::parse($pubDate);
                } catch (\Exception $e) {
                    $publishedAt = now();
                }
            }

            // Auto-generate excerpt if empty
            if (empty(trim($excerpt)) && !empty($content)) {
                $excerpt = $this->generateExcerpt($content);
            }

            // Ensure unique slug
            $finalSlug = $baseSlug;
            $counter = 1;
            while (Post::where('slug', $finalSlug)->exists()) {
                $finalSlug = $baseSlug . '-' . $counter;
                $counter++;
            }

            try {
                Post::create([
                    'title' => $title,
                    'slug' => $finalSlug,
                    'content' => $content,
                    'excerpt' => $excerpt ?: null,
                    'author' => $overrideAuthor ?: ($author ?: 'Admin'),
                    'category' => $overrideCategory ?: 'Kiến thức lụa',
                    'status' => $status,
                    'published_at' => $publishedAt,
                    'image' => $image,
                    'meta_title' => $metaTitle ?: null,
                    'meta_description' => $metaDescription ?: null,
                    'focus_keyword' => $focusKeyword ?: null,
                ]);
                $imported++;
            } catch (\Exception $e) {
                $errors[] = "Lỗi '{$title}': " . Str::limit($e->getMessage(), 80);
                Log::error('Import post failed: ' . $title, ['error' => $e->getMessage()]);
            }
        }

        return [
            'imported' => $imported,
            'skipped' => $skipped,
            'errors' => $errors,
        ];
    }
}
