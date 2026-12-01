<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function index(): View
    {
        $reviews = Review::orderBy('sort_order')->orderByDesc('id')->get();

        return view('admin.reviews.index', compact('reviews'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateReview($request);
        Review::create($validated);

        return back()->with('status', 'Review added.');
    }

    public function update(Request $request, Review $review): RedirectResponse
    {
        $validated = $this->validateReview($request);
        $review->update($validated);

        return back()->with('status', 'Review updated.');
    }

    public function destroy(Review $review): RedirectResponse
    {
        $review->delete();

        return back()->with('status', 'Review deleted.');
    }

    public function toggleActive(Review $review): RedirectResponse
    {
        $review->update(['is_active' => ! $review->is_active]);

        return back()->with('status', 'Review visibility updated.');
    }

    private function validateReview(Request $request): array
    {
        $validated = $request->validate([
            'author_name' => ['nullable', 'string', 'max:120'],
            'origin_country_en' => ['nullable', 'string', 'max:80'],
            'origin_country_ar' => ['nullable', 'string', 'max:80'],
            'rating' => ['nullable', 'integer', 'min:1', 'max:5'],
            'content_en' => ['required', 'string', 'max:2000'],
            'content_ar' => ['required', 'string', 'max:2000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['is_placeholder'] = $request->boolean('is_placeholder');
        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        return $validated;
    }
}
