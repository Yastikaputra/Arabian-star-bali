<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AirportTransferZone;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AirportZoneController extends Controller
{
    public function index(): View
    {
        $zones = AirportTransferZone::orderBy('sort_order')->orderBy('id')->get();

        return view('admin.airport-zones.index', compact('zones'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateZone($request);
        AirportTransferZone::create($validated);

        return back()->with('status', 'Transfer zone added.');
    }

    public function update(Request $request, AirportTransferZone $airportZone): RedirectResponse
    {
        $validated = $this->validateZone($request);
        $airportZone->update($validated);

        return back()->with('status', 'Transfer zone updated.');
    }

    public function destroy(AirportTransferZone $airportZone): RedirectResponse
    {
        $airportZone->delete();

        return back()->with('status', 'Transfer zone deleted.');
    }

    public function toggleActive(AirportTransferZone $airportZone): RedirectResponse
    {
        $airportZone->update(['is_active' => ! $airportZone->is_active]);

        return back()->with('status', 'Transfer zone status updated.');
    }

    private function validateZone(Request $request): array
    {
        $validated = $request->validate([
            'area_en' => ['required', 'string', 'max:160'],
            'area_ar' => ['required', 'string', 'max:160'],
            'estimated_time_en' => ['required', 'string', 'max:80'],
            'estimated_time_ar' => ['required', 'string', 'max:80'],
            'price_idr' => ['required', 'integer', 'min:0'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        return $validated;
    }
}
