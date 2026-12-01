<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesImageUploads;
use App\Http\Controllers\Controller;
use App\Models\Driver;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DriverController extends Controller
{
    use HandlesImageUploads;

    public function index(): View
    {
        $drivers = Driver::orderByDesc('is_lead')->orderBy('sort_order')->orderBy('id')->get();

        return view('admin.drivers.index', compact('drivers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateDriver($request);
        if ($request->hasFile('photo_file')) {
            $data['photo'] = $this->storePublicUpload($request->file('photo_file'), 'drivers');
        }

        Driver::create($data);

        return back()->with('status', 'Driver profile added.');
    }

    public function update(Request $request, Driver $driver): RedirectResponse
    {
        $data = $this->validateDriver($request);
        if ($request->hasFile('photo_file')) {
            $data['photo'] = $this->storePublicUpload($request->file('photo_file'), 'drivers');
        }

        $driver->update($data);

        return back()->with('status', 'Driver profile updated.');
    }

    public function destroy(Driver $driver): RedirectResponse
    {
        $driver->delete();

        return back()->with('status', 'Driver profile removed.');
    }

    public function toggleActive(Driver $driver): RedirectResponse
    {
        $driver->update(['is_active' => ! $driver->is_active]);

        return back()->with('status', 'Driver visibility updated.');
    }

    private function validateDriver(Request $request): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'role_en' => ['required', 'string', 'max:120'],
            'role_ar' => ['required', 'string', 'max:120'],
            'languages_en' => ['required', 'string', 'max:160'],
            'languages_ar' => ['required', 'string', 'max:160'],
            'photo_file' => ['nullable', 'image', 'max:4096'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        return [
            'name' => $validated['name'],
            'role_en' => $validated['role_en'],
            'role_ar' => $validated['role_ar'],
            'languages_en' => $validated['languages_en'],
            'languages_ar' => $validated['languages_ar'],
            'is_lead' => $request->boolean('is_lead'),
            'is_placeholder' => $request->boolean('is_placeholder'),
            'is_active' => $request->boolean('is_active', true),
            'sort_order' => $validated['sort_order'] ?? 0,
        ];
    }
}
