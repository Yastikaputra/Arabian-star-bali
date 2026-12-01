<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesImageUploads;
use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class VehicleController extends Controller
{
    use HandlesImageUploads;

    public function index(): View
    {
        $vehicles = Vehicle::orderBy('sort_order')->orderBy('id')->get();

        return view('admin.vehicles.index', compact('vehicles'));
    }

    public function create(): View
    {
        return view('admin.vehicles.form', [
            'vehicle' => new Vehicle([
                'price_unit_en' => '10 Hours',
                'price_unit_ar' => '10 ساعات',
                'is_active' => true,
                'sort_order' => Vehicle::count() + 1,
            ]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateVehicle($request);

        if ($request->hasFile('image_file')) {
            $data['image'] = $this->storePublicUpload($request->file('image_file'), 'vehicles');
        } elseif (empty($data['image'])) {
            $data['image'] = 'images/cars/toyota-avanza.jpg';
        }

        $data['slug'] = $this->uniqueSlug($data['name_en']);
        Vehicle::create($data);

        return redirect()->route('admin.vehicles.index')
            ->with('status', 'Vehicle added to fleet.');
    }

    public function edit(Vehicle $vehicle): View
    {
        return view('admin.vehicles.form', compact('vehicle'));
    }

    public function update(Request $request, Vehicle $vehicle): RedirectResponse
    {
        $data = $this->validateVehicle($request);

        if ($request->hasFile('image_file')) {
            $data['image'] = $this->storePublicUpload($request->file('image_file'), 'vehicles');
        } elseif (empty($data['image'])) {
            $data['image'] = $vehicle->image;
        }

        $vehicle->update($data);

        return redirect()->route('admin.vehicles.index')
            ->with('status', 'Vehicle updated successfully.');
    }

    public function destroy(Vehicle $vehicle): RedirectResponse
    {
        $vehicle->delete();

        return redirect()->route('admin.vehicles.index')
            ->with('status', 'Vehicle removed from fleet.');
    }

    public function toggleActive(Vehicle $vehicle): RedirectResponse
    {
        $vehicle->update(['is_active' => ! $vehicle->is_active]);

        return back()->with('status', 'Vehicle visibility updated.');
    }

    private function validateVehicle(Request $request): array
    {
        $validated = $request->validate([
            'name_en' => ['required', 'string', 'max:160'],
            'name_ar' => ['required', 'string', 'max:160'],
            'category_en' => ['required', 'string', 'max:120'],
            'category_ar' => ['required', 'string', 'max:120'],
            'passenger_capacity_en' => ['required', 'string', 'max:80'],
            'passenger_capacity_ar' => ['required', 'string', 'max:80'],
            'luggage_capacity_en' => ['required', 'string', 'max:80'],
            'luggage_capacity_ar' => ['required', 'string', 'max:80'],
            'transmission_en' => ['required', 'string', 'max:60'],
            'transmission_ar' => ['required', 'string', 'max:60'],
            'facilities_en_text' => ['nullable', 'string'],
            'facilities_ar_text' => ['nullable', 'string'],
            'price_idr' => ['required', 'integer', 'min:0'],
            'price_unit_en' => ['required', 'string', 'max:60'],
            'price_unit_ar' => ['required', 'string', 'max:60'],
            'image' => ['nullable', 'string', 'max:255'],
            'image_file' => ['nullable', 'image', 'max:4096'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        return [
            'name_en' => $validated['name_en'],
            'name_ar' => $validated['name_ar'],
            'category_en' => $validated['category_en'],
            'category_ar' => $validated['category_ar'],
            'passenger_capacity_en' => $validated['passenger_capacity_en'],
            'passenger_capacity_ar' => $validated['passenger_capacity_ar'],
            'luggage_capacity_en' => $validated['luggage_capacity_en'],
            'luggage_capacity_ar' => $validated['luggage_capacity_ar'],
            'transmission_en' => $validated['transmission_en'],
            'transmission_ar' => $validated['transmission_ar'],
            'facilities_en' => $this->linesToArray($validated['facilities_en_text'] ?? ''),
            'facilities_ar' => $this->linesToArray($validated['facilities_ar_text'] ?? ''),
            'price_idr' => $validated['price_idr'],
            'price_unit_en' => $validated['price_unit_en'],
            'price_unit_ar' => $validated['price_unit_ar'],
            'image' => $validated['image'] ?? null,
            'is_active' => $request->boolean('is_active'),
            'sort_order' => $validated['sort_order'] ?? 0,
        ];
    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'vehicle';
        $slug = $base;
        $counter = 2;
        while (Vehicle::where('slug', $slug)->exists()) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
