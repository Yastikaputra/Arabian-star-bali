<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesImageUploads;
use App\Http\Controllers\Controller;
use App\Models\GalleryItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GalleryController extends Controller
{
    use HandlesImageUploads;

    public function index(): View
    {
        $items = GalleryItem::orderBy('sort_order')->orderBy('id')->get();
        $categories = GalleryItem::CATEGORIES;

        return view('admin.gallery.index', compact('items', 'categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category' => ['required', 'string', 'in:' . implode(',', array_keys(GalleryItem::CATEGORIES))],
            'title_en' => ['required', 'string', 'max:160'],
            'title_ar' => ['required', 'string', 'max:160'],
            'caption_en' => ['nullable', 'string', 'max:500'],
            'caption_ar' => ['nullable', 'string', 'max:500'],
            'image_file' => ['required_without:image', 'nullable', 'image', 'max:4096'],
            'image' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $imagePath = $request->hasFile('image_file')
            ? $this->storePublicUpload($request->file('image_file'), 'gallery')
            : ($validated['image'] ?? 'images/hero/uluwatu-sunset.jpg');

        GalleryItem::create([
            'category' => $validated['category'],
            'title_en' => $validated['title_en'],
            'title_ar' => $validated['title_ar'],
            'caption_en' => $validated['caption_en'] ?? null,
            'caption_ar' => $validated['caption_ar'] ?? null,
            'image' => $imagePath,
            'is_active' => $request->boolean('is_active', true),
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        return back()->with('status', 'Gallery photo added.');
    }

    public function update(Request $request, GalleryItem $gallery): RedirectResponse
    {
        $validated = $request->validate([
            'category' => ['required', 'string', 'in:' . implode(',', array_keys(GalleryItem::CATEGORIES))],
            'title_en' => ['required', 'string', 'max:160'],
            'title_ar' => ['required', 'string', 'max:160'],
            'caption_en' => ['nullable', 'string', 'max:500'],
            'caption_ar' => ['nullable', 'string', 'max:500'],
            'image_file' => ['nullable', 'image', 'max:4096'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data = [
            'category' => $validated['category'],
            'title_en' => $validated['title_en'],
            'title_ar' => $validated['title_ar'],
            'caption_en' => $validated['caption_en'] ?? null,
            'caption_ar' => $validated['caption_ar'] ?? null,
            'is_active' => $request->boolean('is_active'),
            'sort_order' => $validated['sort_order'] ?? 0,
        ];

        if ($request->hasFile('image_file')) {
            $data['image'] = $this->storePublicUpload($request->file('image_file'), 'gallery');
        }

        $gallery->update($data);

        return back()->with('status', 'Gallery item updated.');
    }

    public function importZip(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category' => ['required', 'string', 'in:' . implode(',', array_keys(GalleryItem::CATEGORIES))],
            'title_prefix_en' => ['nullable', 'string', 'max:120'],
            'title_prefix_ar' => ['nullable', 'string', 'max:120'],
            'zip_file' => ['required', 'file', 'mimes:zip', 'max:30720'],
        ]);

        if (! class_exists(\ZipArchive::class)) {
            return back()->withErrors(['zip_file' => 'ZIP extraction is not enabled on this PHP runtime.']);
        }

        $zip = new \ZipArchive();
        if ($zip->open($request->file('zip_file')->getRealPath()) !== true) {
            return back()->withErrors(['zip_file' => 'Unable to open uploaded ZIP archive.']);
        }

        $targetDir = public_path('images/gallery/uploads');
        if (! is_dir($targetDir)) {
            @mkdir($targetDir, 0755, true);
        }

        $nextOrder = ((int) GalleryItem::max('sort_order')) + 1;
        $imported = 0;
        $prefixEn = trim((string) ($validated['title_prefix_en'] ?? 'Guest Moment'));
        $prefixAr = trim((string) ($validated['title_prefix_ar'] ?? 'لحظات ضيوف بالي'));
        $allowedExt = ['jpg', 'jpeg', 'png', 'webp'];

        for ($i = 0; $i < $zip->numFiles; $i++) {
            $entryName = $zip->getNameIndex($i);
            if (! $entryName || str_ends_with($entryName, '/') || str_contains($entryName, '__MACOSX')) {
                continue;
            }

            $ext = strtolower(pathinfo($entryName, PATHINFO_EXTENSION));
            if (! in_array($ext, $allowedExt, true)) {
                continue;
            }

            $stream = $zip->getStream($entryName);
            if (! $stream) {
                continue;
            }

            $contents = stream_get_contents($stream);
            fclose($stream);
            if ($contents === false || $contents === '') {
                continue;
            }

            $safeName = 'zip-' . date('YmdHis') . '-' . ($i + 1) . '-' . \Illuminate\Support\Str::random(5) . '.' . ($ext === 'jpeg' ? 'jpg' : $ext);
            if (is_writable($targetDir)) {
                file_put_contents($targetDir . DIRECTORY_SEPARATOR . $safeName, $contents);
                $publicRelPath = 'images/gallery/uploads/' . $safeName;
            } else {
                \Illuminate\Support\Facades\Storage::disk('public')->put('uploads/gallery/' . $safeName, $contents);
                $publicRelPath = 'storage/uploads/gallery/' . $safeName;
            }

            $num = $imported + 1;
            GalleryItem::create([
                'category' => $validated['category'],
                'title_en' => "{$prefixEn} #{$num}",
                'title_ar' => "{$prefixAr} #{$num}",
                'caption_en' => null,
                'caption_ar' => null,
                'image' => $publicRelPath,
                'is_active' => true,
                'sort_order' => $nextOrder++,
            ]);
            $imported++;
        }

        $zip->close();

        return back()->with('status', "{$imported} gallery photo(s) imported from ZIP archive.");
    }

    public function destroy(GalleryItem $gallery): RedirectResponse
    {
        $gallery->delete();

        return back()->with('status', 'Gallery photo removed.');
    }

    public function toggleActive(GalleryItem $gallery): RedirectResponse
    {
        $gallery->update(['is_active' => ! $gallery->is_active]);

        return back()->with('status', 'Gallery visibility updated.');
    }
}
