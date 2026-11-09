<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class TestimonialManagementController extends Controller
{
    public function index(): Response
    {
        $testimonials = Testimonial::orderByDesc('id')->get();

        return Inertia::render('Superadmin/Testimonials/Index', [
            'testimonials' => $testimonials,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'author_name' => ['required', 'string', 'max:255'],
            'author_role' => ['nullable', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'status' => ['required', 'string', 'in:approved,pending,rejected'],
            'is_featured' => ['nullable', 'boolean'],
        ]);

        $validated['is_featured'] = (bool) ($validated['is_featured'] ?? false);

        Testimonial::create($validated);

        return back()->with('success', 'Ulasan testimoni wargi berhasil ditambahkan!');
    }

    public function update(Request $request, Testimonial $testimonial): RedirectResponse
    {
        $validated = $request->validate([
            'author_name' => ['required', 'string', 'max:255'],
            'author_role' => ['nullable', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'status' => ['required', 'string', 'in:approved,pending,rejected'],
            'is_featured' => ['nullable', 'boolean'],
        ]);

        $validated['is_featured'] = (bool) ($validated['is_featured'] ?? false);

        $testimonial->update($validated);

        return back()->with('success', 'Ulasan testimoni berhasil diperbarui!');
    }

    public function updateStatus(Request $request, Testimonial $testimonial): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', 'in:approved,pending,rejected'],
        ]);

        $testimonial->update(['status' => $validated['status']]);

        return back()->with('success', 'Status moderasi testimoni berhasil diubah.');
    }

    public function destroy(Testimonial $testimonial): RedirectResponse
    {
        $testimonial->delete();

        return back()->with('success', 'Ulasan testimoni berhasil dihapus.');
    }
}
