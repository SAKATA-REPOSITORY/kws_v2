<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\GalleryItem;
use Illuminate\Http\JsonResponse;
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
        $galleryItems = GalleryItem::orderByDesc('is_pinned')
            ->orderBy('sort_order')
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
            'is_pinned' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer'],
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

        if (! empty($validated['is_pinned'])) {
            $pinnedCount = GalleryItem::where('is_pinned', true)->count();
            if ($pinnedCount >= 4) {
                return back()->with('error', 'Maksimal 4 foto dapat disematkan (pin) ke posisi teratas.');
            }
            $validated['is_pinned'] = true;
        } else {
            $validated['is_pinned'] = false;
        }

        if (! isset($validated['sort_order'])) {
            $validated['sort_order'] = (GalleryItem::max('sort_order') ?? 0) + 1;
        }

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
            'is_pinned' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer'],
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

        if (isset($validated['is_pinned']) && $validated['is_pinned'] && ! $gallery->is_pinned) {
            $pinnedCount = GalleryItem::where('is_pinned', true)->where('id', '!=', $gallery->id)->count();
            if ($pinnedCount >= 4) {
                return back()->with('error', 'Maksimal 4 foto dapat disematkan (pin) ke posisi teratas.');
            }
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

    /**
     * Toggle pinned status of the gallery item (max 4 pinned items).
     */
    public function togglePin(Request $request, GalleryItem $gallery): RedirectResponse|JsonResponse
    {
        if (! $gallery->is_pinned) {
            $pinnedCount = GalleryItem::where('is_pinned', true)->where('id', '!=', $gallery->id)->count();
            if ($pinnedCount >= 4) {
                $errorMsg = 'Maksimal 4 foto dapat disematkan (pin) ke posisi teratas. Silakan lepas sematan foto lain terlebih dahulu.';
                if (! $request->header('X-Inertia') && ($request->wantsJson() || $request->ajax())) {
                    return response()->json(['success' => false, 'message' => $errorMsg], 422);
                }

                return back()->with('error', $errorMsg);
            }
            $gallery->update(['is_pinned' => true]);
            $msg = "Foto '{$gallery->title}' berhasil disematkan ke posisi teratas.";
        } else {
            $gallery->update(['is_pinned' => false]);
            $msg = "Sematan foto '{$gallery->title}' berhasil dilepas.";
        }

        if (! $request->header('X-Inertia') && ($request->wantsJson() || $request->ajax())) {
            return response()->json([
                'success' => true,
                'message' => $msg,
                'is_pinned' => $gallery->is_pinned,
            ]);
        }

        return back()->with('success', $msg);
    }

    /**
     * Reorder gallery items based on sort order array of IDs.
     */
    public function reorder(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'order' => ['required', 'array'],
            'order.*' => ['required', 'integer'],
        ]);

        foreach ($validated['order'] as $index => $id) {
            GalleryItem::where('id', $id)->update([
                'sort_order' => $index + 1,
            ]);
        }

        $msg = 'Urutan foto galeri berhasil diperbarui dan disimpan.';

        if (! $request->header('X-Inertia') && ($request->wantsJson() || $request->ajax())) {
            return response()->json([
                'success' => true,
                'message' => $msg,
            ]);
        }

        return back()->with('success', $msg);
    }
}
