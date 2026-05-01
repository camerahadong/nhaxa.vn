<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;

class MediaController extends Controller
{
    public function index(Request $request)
    {
        $query = Media::query();

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('filename', 'like', "%{$s}%")
                  ->orWhere('title', 'like', "%{$s}%")
                  ->orWhere('alt', 'like', "%{$s}%");
            });
        }

        if ($request->filled('type') && $request->type !== 'all') {
            $query->ofType($request->type);
        }

        if ($request->filled('month')) {
            $query->whereRaw("DATE_FORMAT(created_at, '%Y-%m') = ?", [$request->month]);
        }

        $media = $query->latest()->paginate(60);

        $months = Media::selectRaw("DATE_FORMAT(created_at, '%Y-%m') as ym, DATE_FORMAT(created_at, '%m/%Y') as label")
            ->groupBy('ym', 'label')->orderByDesc('ym')->pluck('label', 'ym');

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'data' => $media->map(fn($m) => [
                    'id' => $m->id,
                    'url' => $m->url,
                    'thumb' => $m->thumb_url,
                    'filename' => $m->filename,
                    'mime_type' => $m->mime_type,
                    'size' => $m->human_size,
                    'width' => $m->width,
                    'height' => $m->height,
                    'title' => $m->title,
                    'alt' => $m->alt,
                    'caption' => $m->caption,
                    'date' => $m->created_at->format('d/m/Y H:i'),
                    'is_image' => $m->isImage(),
                ]),
                'next' => $media->nextPageUrl(),
            ]);
        }

        return view('admin.media.index', compact('media', 'months'));
    }

    public function upload(Request $request)
    {
        $request->validate([
            'files' => 'required|array|max:20',
            'files.*' => 'file|max:10240',
        ]);

        $uploaded = [];
        $year = date('Y');
        $month = date('m');
        $dir = "images/media/{$year}/{$month}";
        $fullDir = public_path($dir);

        if (!is_dir($fullDir)) {
            mkdir($fullDir, 0755, true);
        }

        foreach ($request->file('files') as $file) {
            $origName = $file->getClientOriginalName();
            $ext = strtolower($file->getClientOriginalExtension());
            $safeName = time() . '-' . Str::slug(pathinfo($origName, PATHINFO_FILENAME)) . '.' . $ext;

            $file->move($fullDir, $safeName);
            $path = "{$dir}/{$safeName}";
            $fullPath = public_path($path);

            $width = null;
            $height = null;
            $thumbs = [];
            $mime = mime_content_type($fullPath);

            // Image dimensions + thumbnails
            if (str_starts_with($mime, 'image/') && in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                $imgSize = @getimagesize($fullPath);
                if ($imgSize) {
                    $width = $imgSize[0];
                    $height = $imgSize[1];
                }
                $thumbs = $this->generateThumbnails($fullPath, $dir, $safeName, $ext);
            }

            $media = Media::create([
                'filename' => $origName,
                'path' => $path,
                'mime_type' => $mime,
                'size' => filesize($fullPath),
                'width' => $width,
                'height' => $height,
                'title' => pathinfo($origName, PATHINFO_FILENAME),
                'thumbnails' => $thumbs ?: null,
                'uploaded_by' => auth()->id(),
            ]);

            $uploaded[] = [
                'id' => $media->id,
                'url' => $media->url,
                'thumb' => $media->thumb_url,
                'filename' => $media->filename,
            ];
        }

        return response()->json(['success' => true, 'files' => $uploaded]);
    }

    public function show(Media $medium)
    {
        return response()->json([
            'id' => $medium->id,
            'url' => $medium->url,
            'thumb' => $medium->thumb_url,
            'medium_url' => $medium->medium_url,
            'filename' => $medium->filename,
            'mime_type' => $medium->mime_type,
            'size' => $medium->human_size,
            'size_bytes' => $medium->size,
            'width' => $medium->width,
            'height' => $medium->height,
            'title' => $medium->title,
            'alt' => $medium->alt,
            'caption' => $medium->caption,
            'description' => $medium->description,
            'date' => $medium->created_at->format('d/m/Y H:i'),
            'uploader' => $medium->uploader?->name ?? 'Admin',
            'is_image' => $medium->isImage(),
        ]);
    }

    public function update(Request $request, Media $medium)
    {
        $medium->update($request->only(['title', 'alt', 'caption', 'description']));
        return response()->json(['success' => true]);
    }

    public function destroy(Media $medium)
    {
        // Delete files
        if ($medium->path && file_exists(public_path($medium->path))) {
            @unlink(public_path($medium->path));
        }
        if ($medium->thumbnails) {
            foreach ($medium->thumbnails as $thumb) {
                if (file_exists(public_path($thumb))) @unlink(public_path($thumb));
            }
        }
        $medium->delete();
        return response()->json(['success' => true]);
    }

    public function bulkDelete(Request $request)
    {
        $ids = $request->input('ids', []);
        $items = Media::whereIn('id', $ids)->get();
        foreach ($items as $item) {
            if ($item->path && file_exists(public_path($item->path))) @unlink(public_path($item->path));
            if ($item->thumbnails) {
                foreach ($item->thumbnails as $thumb) {
                    if (file_exists(public_path($thumb))) @unlink(public_path($thumb));
                }
            }
            $item->delete();
        }
        return response()->json(['success' => true, 'deleted' => count($items)]);
    }

    private function generateThumbnails(string $fullPath, string $dir, string $filename, string $ext): array
    {
        $thumbs = [];
        $sizes = ['thumb' => 150, 'medium' => 300, 'large' => 1024];

        foreach ($sizes as $name => $maxDim) {
            try {
                $src = $this->loadImage($fullPath, $ext);
                if (!$src) continue;

                $origW = imagesx($src);
                $origH = imagesy($src);
                if ($origW <= $maxDim && $origH <= $maxDim) {
                    imagedestroy($src);
                    continue;
                }

                $ratio = min($maxDim / $origW, $maxDim / $origH);
                $newW = (int)($origW * $ratio);
                $newH = (int)($origH * $ratio);

                $dst = imagecreatetruecolor($newW, $newH);
                if (in_array($ext, ['png', 'webp'])) {
                    imagealphablending($dst, false);
                    imagesavealpha($dst, true);
                }
                imagecopyresampled($dst, $src, 0, 0, 0, 0, $newW, $newH, $origW, $origH);

                $thumbName = pathinfo($filename, PATHINFO_FILENAME) . "-{$name}.{$ext}";
                $thumbPath = "{$dir}/{$thumbName}";
                $this->saveImage($dst, public_path($thumbPath), $ext);

                imagedestroy($src);
                imagedestroy($dst);
                $thumbs[$name] = $thumbPath;
            } catch (\Throwable $e) {
                continue;
            }
        }

        return $thumbs;
    }

    private function loadImage(string $path, string $ext)
    {
        return match ($ext) {
            'jpg', 'jpeg' => @imagecreatefromjpeg($path),
            'png' => @imagecreatefrompng($path),
            'gif' => @imagecreatefromgif($path),
            'webp' => @imagecreatefromwebp($path),
            default => null,
        };
    }

    private function saveImage($resource, string $path, string $ext): void
    {
        match ($ext) {
            'jpg', 'jpeg' => imagejpeg($resource, $path, 85),
            'png' => imagepng($resource, $path, 8),
            'gif' => imagegif($resource, $path),
            'webp' => imagewebp($resource, $path, 85),
        };
    }
}
