<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\GalleryItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class GalleryController extends Controller
{
    /**
     * Display the gallery items list in the Superadmin CMS.
     */
    public function index(): Response
    {
        $galleryItems = GalleryItem::orderByDesc('is_featured')
            ->orderByDesc('id')
            ->get();

        return Inertia::render('Superadmin/Gallery/Index', [
            'galleryItems' => $galleryItems,
        ]);
    }

    /**
     * Store a newly created gallery item.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:50'],
            'period' => ['nullable', 'string', 'max:100'],
            'location' => ['nullable', 'string', 'max:255'],
            'badge' => ['nullable', 'string', 'max:100'],
            'summary' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'figure' => ['nullable', 'string', 'max:255'],
            'image_url' => ['nullable', 'string', 'max:500'],
            'is_featured' => ['nullable', 'boolean'],
        ]);

        if (empty($validated['category_label'])) {
            $validated['category_label'] = match ($validated['category']) {
                'situs' => 'Situs & Kabuyutan',
                'naskah' => 'Naskah & Piagam Kuno',
                'pusaka' => 'Pusaka & Artefak',
                'foto_lawas' => 'Foto Lawas Menak',
                default => 'Silaturahmi Akbar',
            };
        }

        if (empty($validated['badge'])) {
            $validated['badge'] = $validated['category_label'];
        }

        if (empty($validated['image_url'])) {
            $validated['image_url'] = '/images/logo-kws.png';
        }

        $validated['is_featured'] = (bool) ($validated['is_featured'] ?? true);

        GalleryItem::create($validated);

        return back()->with('success', 'Item galeri berhasil ditambahkan.');
    }

    /**
     * Update the specified gallery item.
     */
    public function update(Request $request, GalleryItem $gallery): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:50'],
            'period' => ['nullable', 'string', 'max:100'],
            'location' => ['nullable', 'string', 'max:255'],
            'badge' => ['nullable', 'string', 'max:100'],
            'summary' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'figure' => ['nullable', 'string', 'max:255'],
            'image_url' => ['nullable', 'string', 'max:500'],
            'is_featured' => ['nullable', 'boolean'],
        ]);

        if (empty($validated['category_label'])) {
            $validated['category_label'] = match ($validated['category']) {
                'situs' => 'Situs & Kabuyutan',
                'naskah' => 'Naskah & Piagam Kuno',
                'pusaka' => 'Pusaka & Artefak',
                'foto_lawas' => 'Foto Lawas Menak',
                default => 'Silaturahmi Akbar',
            };
        }

        if (empty($validated['badge'])) {
            $validated['badge'] = $validated['category_label'];
        }

        $gallery->update($validated);

        return back()->with('success', 'Item galeri berhasil diperbarui.');
    }

    /**
     * Remove the specified gallery item.
     */
    public function destroy(GalleryItem $gallery): RedirectResponse
    {
        $gallery->delete();

        return back()->with('success', 'Item galeri berhasil dihapus.');
    }

    /**
     * Toggle featured status of the gallery item.
     */
    public function toggleFeatured(GalleryItem $gallery): RedirectResponse
    {
        $gallery->update([
            'is_featured' => ! $gallery->is_featured,
        ]);

        return back()->with('success', 'Status unggulan galeri berhasil diperbarui.');
    }
}
