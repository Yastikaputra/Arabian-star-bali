<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesImageUploads;
use App\Http\Controllers\Controller;
use App\Models\TourPackage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PackageController extends Controller
{
    use HandlesImageUploads;

    public function index(): View
    {
        $packages = TourPackage::orderBy('sort_order')->orderBy('id')->get();

        return view('admin.packages.index', compact('packages'));
    }

    public function create(): View
    {
        return view('admin.packages.form', [
            'package' => new TourPackage([
                'category' => 'bali_full_day',
                'duration_hours' => 10,
                'is_active' => true,
                'sort_order' => TourPackage::count() + 1,
                'included_en' => ['Private Vehicle', 'Professional Driver', 'Fuel', 'Parking Fees'],
                'included_ar' => ['سيارة خاصة مكيفة', 'سائق محترف', 'الوقود', 'رسوم المواقف'],
                'excluded_en' => ['Entrance Tickets', 'Meals', 'Personal Expenses'],
                'excluded_ar' => ['تذاكر الدخول', 'الوجبات', 'المصاريف الشخصية'],
            ]),
            'categories' => TourPackage::CATEGORIES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatePackage($request);

        if ($request->hasFile('main_image_file')) {
            $data['main_image'] = $this->storePublicUpload($request->file('main_image_file'), 'packages');
        } elseif (empty($data['main_image'])) {
            $data['main_image'] = 'images/packages/ubud-highlights.jpg';
        }

        $data['slug'] = $this->uniqueSlug($data['title_en']);
        TourPackage::create($data);

        return redirect()->route('admin.packages.index')
            ->with('status', 'Tour package created successfully.');
    }

    public function edit(TourPackage $package): View
    {
        return view('admin.packages.form', [
            'package' => $package,
            'categories' => TourPackage::CATEGORIES,
        ]);
    }

    public function update(Request $request, TourPackage $package): RedirectResponse
    {
        $data = $this->validatePackage($request, $package->id);

        if ($request->hasFile('main_image_file')) {
            $data['main_image'] = $this->storePublicUpload($request->file('main_image_file'), 'packages');
        } elseif (empty($data['main_image'])) {
            $data['main_image'] = $package->main_image;
        }

        $package->update($data);

        return redirect()->route('admin.packages.index')
            ->with('status', 'Tour package updated successfully.');
    }

    public function destroy(TourPackage $package): RedirectResponse
    {
        $package->delete();

        return redirect()->route('admin.packages.index')
            ->with('status', 'Tour package deleted.');
    }

    public function toggleActive(TourPackage $package): RedirectResponse
    {
        $package->update(['is_active' => ! $package->is_active]);

        return back()->with('status', 'Package visibility updated.');
    }

    public function togglePopular(TourPackage $package): RedirectResponse
    {
        $package->update(['is_popular' => ! $package->is_popular]);

        return back()->with('status', 'Package featured status updated.');
    }

    private function validatePackage(Request $request, ?int $ignoreId = null): array
    {
        $validated = $request->validate([
            'category' => ['required', 'string', 'in:' . implode(',', array_keys(TourPackage::CATEGORIES))],
            'title_en' => ['required', 'string', 'max:200'],
            'title_ar' => ['required', 'string', 'max:200'],
            'duration_en' => ['required', 'string', 'max:80'],
            'duration_ar' => ['required', 'string', 'max:80'],
            'duration_hours' => ['nullable', 'integer', 'min:1', 'max:720'],
            'destinations_en' => ['required', 'string', 'max:1000'],
            'destinations_ar' => ['required', 'string', 'max:1000'],
            'short_description_en' => ['nullable', 'string', 'max:500'],
            'short_description_ar' => ['nullable', 'string', 'max:500'],
            'description_en' => ['required', 'string', 'max:5000'],
            'description_ar' => ['required', 'string', 'max:5000'],
            'price_idr' => ['required', 'integer', 'min:0'],
            'main_image' => ['nullable', 'string', 'max:255'],
            'main_image_file' => ['nullable', 'image', 'max:4096'],
            'included_en_text' => ['nullable', 'string'],
            'included_ar_text' => ['nullable', 'string'],
            'excluded_en_text' => ['nullable', 'string'],
            'excluded_ar_text' => ['nullable', 'string'],
            'notes_en_text' => ['nullable', 'string'],
            'notes_ar_text' => ['nullable', 'string'],
            'itinerary_en_text' => ['nullable', 'string'],
            'itinerary_ar_text' => ['nullable', 'string'],
            'faq_en_text' => ['nullable', 'string'],
            'faq_ar_text' => ['nullable', 'string'],
            'pricing_tiers_en_text' => ['nullable', 'string'],
            'pricing_tiers_ar_text' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        return [
            'category' => $validated['category'],
            'title_en' => $validated['title_en'],
            'title_ar' => $validated['title_ar'],
            'duration_en' => $validated['duration_en'],
            'duration_ar' => $validated['duration_ar'],
            'duration_hours' => $validated['duration_hours'] ?? null,
            'destinations_en' => $validated['destinations_en'],
            'destinations_ar' => $validated['destinations_ar'],
            'short_description_en' => $validated['short_description_en'] ?? null,
            'short_description_ar' => $validated['short_description_ar'] ?? null,
            'description_en' => $validated['description_en'],
            'description_ar' => $validated['description_ar'],
            'price_idr' => $validated['price_idr'],
            'main_image' => $validated['main_image'] ?? null,
            'included_en' => $this->linesToArray($validated['included_en_text'] ?? ''),
            'included_ar' => $this->linesToArray($validated['included_ar_text'] ?? ''),
            'excluded_en' => $this->linesToArray($validated['excluded_en_text'] ?? ''),
            'excluded_ar' => $this->linesToArray($validated['excluded_ar_text'] ?? ''),
            'notes_en' => $this->linesToArray($validated['notes_en_text'] ?? ''),
            'notes_ar' => $this->linesToArray($validated['notes_ar_text'] ?? ''),
            'itinerary_en' => $this->parsePipeRows($validated['itinerary_en_text'] ?? '', ['time', 'title', 'detail']),
            'itinerary_ar' => $this->parsePipeRows($validated['itinerary_ar_text'] ?? '', ['time', 'title', 'detail']),
            'faq_en' => $this->parsePipeRows($validated['faq_en_text'] ?? '', ['q', 'a']),
            'faq_ar' => $this->parsePipeRows($validated['faq_ar_text'] ?? '', ['q', 'a']),
            'pricing_tiers_en' => $this->parseTierRows($validated['pricing_tiers_en_text'] ?? ''),
            'pricing_tiers_ar' => $this->parseTierRows($validated['pricing_tiers_ar_text'] ?? ''),
            'is_popular' => $request->boolean('is_popular'),
            'is_active' => $request->boolean('is_active'),
            'sort_order' => $validated['sort_order'] ?? 0,
        ];
    }

    private function parsePipeRows(string $text, array $keys): array
    {
        $rows = [];
        foreach ($this->linesToArray($text) as $line) {
            $parts = array_map('trim', explode('|', $line, count($keys)));
            if (count($parts) >= 2) {
                $row = [];
                foreach ($keys as $index => $key) {
                    $row[$key] = $parts[$index] ?? '';
                }
                $rows[] = $row;
            }
        }

        return $rows;
    }

    private function parseTierRows(string $text): array
    {
        $rows = [];
        foreach ($this->linesToArray($text) as $line) {
            $parts = array_map('trim', explode('|', $line, 2));
            if (count($parts) === 2) {
                $rows[] = [
                    'label' => $parts[0],
                    'price_idr' => (int) preg_replace('/[^0-9]/', '', $parts[1]),
                ];
            }
        }

        return $rows;
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'package';
        $slug = $base;
        $counter = 2;
        while (TourPackage::where('slug', $slug)->exists()) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
