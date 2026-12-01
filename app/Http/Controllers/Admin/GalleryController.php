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
