<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\TopicalGroup;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class ImportController extends Controller
{
    public function index()
    {
        $groups = TopicalGroup::withCount(['supportingArticles'])->orderBy('sort_order')->get();
        return view('admin.import.index', compact('groups'));
    }

    /**
     * Import JSON file: single article or topical structure
     */
    public function store(Request $request)
    {
        $request->validate([
            'json_file' => 'required|file|max:10240',
            'download_images' => 'nullable|boolean',
        ]);

        $file = $request->file('json_file');
        if (strtolower($file->getClientOriginalExtension()) !== 'json') {
            return back()->with('error', 'Chỉ chấp nhận file JSON.');
        }

        $raw = file_get_contents($file->getRealPath());
        $data = json_decode($raw, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return back()->with('error', 'File JSON không hợp lệ: ' . json_last_error_msg());
        }

        $downloadImages = $request->boolean('download_images', true);

        // Detect format: structure (has topical_groups or articles array) vs single article
        if (isset($data['topical_groups'])) {
            return $this->importStructure($data, $downloadImages);
        } elseif (isset($data['articles']) && is_array($data['articles'])) {
            return $this->importArticles($data['articles'], $data['brand'] ?? null, $downloadImages);
        } elseif (isset($data['title'])) {
            return $this->importSingleArticle($data, $downloadImages);
        }

        return back()->with('error', 'Không nhận dạng được định dạng JSON. Cần có topical_groups, articles, hoặc title.');
    }

    /**
     * Import full topical structure with groups + articles
     */
    private function importStructure(array $data, bool $downloadImages)
    {
        $brand = $data['brand'] ?? null;
        $imported = 0;
        $skipped = 0;
        $groupsCreated = 0;

        foreach ($data['topical_groups'] as $groupData) {
            $keyword = $groupData['keyword'] ?? $groupData['pillar_keyword'] ?? null;
            if (!$keyword) continue;

            // Create or update topical group
            $group = TopicalGroup::updateOrCreate(
                ['keyword' => $keyword],
                [
                    'title' => $groupData['title'] ?? $keyword,
                    'description' => $groupData['description'] ?? null,
                    'brand' => $brand,
                    'slug' => Str::slug($keyword),
                ]
            );
            if ($group->wasRecentlyCreated) $groupsCreated++;

            // Import pillar article
            if (isset($groupData['pillar'])) {
                $article = $groupData['pillar'];
                $article['role'] = 'pillar';
                $article['focus_keyword'] = $keyword;
                $article['brand'] = $brand;
                $result = $this->createPost($article, $downloadImages);
                if ($result === 'imported') $imported++;
                else $skipped++;
            }

            // Import supporting articles
            foreach ($groupData['supporting'] ?? [] as $article) {
                $article['role'] = 'supporting';
                $article['pillar_keyword'] = $keyword;
                $article['brand'] = $brand;
                $result = $this->createPost($article, $downloadImages);
                if ($result === 'imported') $imported++;
                else $skipped++;
            }
        }

        $msg = "Import hoàn tất: {$imported} bài viết, {$groupsCreated} nhóm chủ đề mới.";
        if ($skipped > 0) $msg .= " Bỏ qua {$skipped} bài trùng.";
        return redirect()->route('admin.import')->with('success', $msg);
    }

    /**
     * Import array of articles
     */
    private function importArticles(array $articles, ?string $brand, bool $downloadImages)
    {
        $imported = 0;
        $skipped = 0;

        foreach ($articles as $article) {
            $article['brand'] = $article['brand'] ?? $brand;
            $result = $this->createPost($article, $downloadImages);
            if ($result === 'imported') $imported++;
            else $skipped++;
        }

        $msg = "Import hoàn tất: {$imported} bài viết.";
        if ($skipped > 0) $msg .= " Bỏ qua {$skipped} bài trùng.";
        return redirect()->route('admin.import')->with('success', $msg);
    }

    /**
     * Import a single article
     */
    private function importSingleArticle(array $data, bool $downloadImages)
    {
        $result = $this->createPost($data, $downloadImages);
        if ($result === 'imported') {
            return redirect()->route('admin.import')->with('success', 'Import 1 bài viết thành công!');
        }
        return redirect()->route('admin.import')->with('error', 'Bài viết đã tồn tại (trùng tiêu đề).');
    }

    /**
     * Create a Post from article data array
     */
    private function createPost(array $data, bool $downloadImages): string
    {
        $title = $data['title'] ?? '';
        if (empty(trim($title))) return 'skipped';

        // Duplicate check
        if (Post::where('title', $title)->exists()) {
            return 'skipped';
        }

        // Build slug
        $slug = !empty($data['slug']) ? $data['slug'] : Str::slug($title);
        if (empty($slug)) $slug = 'post-' . time() . '-' . rand(100, 999);
        $baseSlug = $slug;
        $counter = 1;
        while (Post::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter++;
        }

        // Content: support markdown (if league/commonmark available) or plain HTML
        $content = $data['content'] ?? '';
        $isMarkdown = $data['format'] ?? 'html';
        if ($isMarkdown === 'markdown' && class_exists(\League\CommonMark\CommonMarkConverter::class)) {
            $converter = new \League\CommonMark\CommonMarkConverter();
            $content = $converter->convert($content)->getContent();
        }

        // Sanitize
        $content = $this->sanitizeHtml($content);

        // Download images in content if enabled
        $imgCounter = 0;
        if ($downloadImages) {
            $content = $this->downloadContentImages($content, $slug, $imgCounter);
        }

        // Featured image
        $image = $data['image'] ?? null;
        if ($image && $downloadImages && filter_var($image, FILTER_VALIDATE_URL)) {
            $localImg = $this->downloadImage($image, $slug, $imgCounter);
            if ($localImg) $image = $localImg;
        }

        // Auto excerpt
        $excerpt = $data['excerpt'] ?? '';
        if (empty(trim($excerpt)) && !empty($content)) {
            $excerpt = $this->generateExcerpt($content);
        }

        try {
            Post::create([
                'title' => $title,
                'slug' => $slug,
                'content' => $content,
                'excerpt' => $excerpt ?: null,
                'image' => $image,
                'meta_title' => $data['meta_title'] ?? $data['seo_title'] ?? null,
                'meta_description' => $data['meta_description'] ?? $data['seo_description'] ?? null,
                'focus_keyword' => $data['focus_keyword'] ?? null,
                'role' => $data['role'] ?? 'standalone',
                'pillar_keyword' => $data['pillar_keyword'] ?? null,
                'brand' => $data['brand'] ?? null,
                'author' => $data['author'] ?? 'Admin',
                'category' => $data['category'] ?? 'Kiến thức lụa',
                'status' => $data['status'] ?? 'published',
                'published_at' => isset($data['published_at']) ? \Carbon\Carbon::parse($data['published_at']) : now(),
            ]);
            return 'imported';
        } catch (\Exception $e) {
            Log::error('JSON import failed: ' . $title, ['error' => $e->getMessage()]);
            return 'skipped';
        }
    }

    private function sanitizeHtml(string $content): string
    {
        $content = preg_replace('/<script\b[^>]*>.*?<\/script>/is', '', $content);
        $content = preg_replace('/<iframe\b[^>]*>.*?<\/iframe>/is', '', $content);
        $content = preg_replace('/<(object|embed|applet)\b[^>]*>.*?<\/\1>/is', '', $content);
        $content = preg_replace('/<(object|embed|applet)\b[^>]*\/?>/is', '', $content);
        $content = preg_replace('/<form\b[^>]*>.*?<\/form>/is', '', $content);
        $content = preg_replace('/<(link|meta|base)\b[^>]*\/?>/is', '', $content);
        $content = preg_replace('/\s+on\w+\s*=\s*"[^"]*"/i', '', $content);
        $content = preg_replace('/\s+on\w+\s*=\s*\'[^\']*\'/i', '', $content);
        $content = preg_replace('/\s+on\w+\s*=\s*[^\s>]*/i', '', $content);
        $content = preg_replace('/(href|src|action)\s*=\s*["\']?\s*javascript\s*:[^"\'>\s]*/i', '$1=""', $content);
        return $content;
    }

    private function downloadContentImages(string $content, string $slug, int &$counter): string
    {
        return preg_replace_callback(
            '/<img([^>]*)\ssrc=["\']((https?:\/\/[^"\']+))["\']([^>]*)>/i',
            function ($matches) use (&$counter, $slug) {
                $url = $matches[2];
                if (strpos($url, url('/')) === 0) return $matches[0];
                $localPath = $this->downloadImage($url, $slug, $counter);
                if ($localPath) {
                    return '<img' . $matches[1] . ' src="' . $localPath . '"' . $matches[4] . '>';
                }
                return $matches[0];
            },
            $content
        );
    }

    private function downloadImage(string $url, string $slug, int &$counter): ?string
    {
        if (!filter_var($url, FILTER_VALIDATE_URL) || !preg_match('/^https?:\/\//i', $url)) {
            return null;
        }

        try {
            $context = stream_context_create([
                'http' => ['timeout' => 15, 'user_agent' => 'Mozilla/5.0 (compatible; NhaXa-Importer/1.0)', 'follow_location' => true, 'max_redirects' => 3],
                'ssl' => ['verify_peer' => false, 'verify_peer_name' => false],
            ]);

            $imageData = @file_get_contents($url, false, $context);
            if ($imageData === false || strlen($imageData) < 100 || strlen($imageData) > 10 * 1024 * 1024) {
                return null;
            }

            $finfo = new \finfo(FILEINFO_MIME_TYPE);
            $mimeType = $finfo->buffer($imageData);
            $extMap = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif', 'image/webp' => 'webp'];
            if (!isset($extMap[$mimeType])) return null;

            $counter++;
            $folder = 'images/blog/import/' . $slug;
            $dir = public_path($folder);
            if (!is_dir($dir)) mkdir($dir, 0755, true);
            $filename = $slug . '-' . $counter . '.' . $extMap[$mimeType];
            file_put_contents($dir . '/' . $filename, $imageData);

            return asset($folder . '/' . $filename);
        } catch (\Exception $e) {
            Log::warning('Import image download failed: ' . $url . ' — ' . $e->getMessage());
            return null;
        }
    }

    private function generateExcerpt(string $content, int $maxLength = 200): string
    {
        $text = strip_tags($content);
        $text = html_entity_decode($text, ENT_QUOTES, 'UTF-8');
        $text = preg_replace('/\s+/', ' ', trim($text));
        if (mb_strlen($text) <= $maxLength) return $text;
        $truncated = mb_substr($text, 0, $maxLength);
        $lastSpace = mb_strrpos($truncated, ' ');
        if ($lastSpace !== false && $lastSpace > $maxLength * 0.7) {
            $truncated = mb_substr($truncated, 0, $lastSpace);
        }
        return $truncated . '...';
    }
}
