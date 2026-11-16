<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\GalleryItem;
use App\Services\FileSecurityValidator;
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
    public function index(Request $request): Response
    {
        $galleryItems = GalleryItem::orderByDesc('is_pinned')
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->get();

        $counts = [
            'all' => $galleryItems->count(),
            'approved' => GalleryItem::where(function ($q) {
                $q->where('status', 'approved')->orWhereNull('status');
            })->count(),
            'pending' => GalleryItem::where('status', 'pending')->count(),
            'rejected' => GalleryItem::where('status', 'rejected')->count(),
        ];

        return Inertia::render('Superadmin/Gallery/Index', [
            'galleryItems' => $galleryItems,
            'counts' => $counts,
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
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,gif', 'max:10240'],
            'image_url' => ['nullable', 'string', 'max:500'],
            'is_featured' => ['nullable'],
            'is_pinned' => ['nullable'],
            'sort_order' => ['nullable', 'integer'],
            'status' => ['nullable', 'string', 'in:approved,pending,rejected'],
            'submitted_by' => ['nullable', 'string', 'max:255'],
            'submitter_phone' => ['nullable', 'string', 'max:50'],
            'submitter_lineage' => ['nullable', 'string', 'max:255'],
            'rejection_reason' => ['nullable', 'string', 'max:500'],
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

        if ($request->hasFile('image')) {
            $uploadedFile = $request->file('image');
            $securityCheck = FileSecurityValidator::validateUploadedImage($uploadedFile, ['jpg', 'jpeg', 'png', 'webp', 'gif']);
            if (! $securityCheck['valid']) {
                return back()->with('error', $securityCheck['message']);
            }

            FileSecurityValidator::ensureShieldFiles(
                storage_path('app/public/gallery'),
                storage_path('app/public')
            );

            $path = $uploadedFile->store('gallery', 'public');
            $validated['image_url'] = '/storage/'.$path;
        } elseif (empty($validated['image_url'])) {
            $validated['image_url'] = '/images/hero-poster.jpg';
        }
        unset($validated['image']);

        $validated['is_featured'] = filter_var($request->input('is_featured', true), FILTER_VALIDATE_BOOLEAN);

        if ($request->filled('is_pinned')) {
            $isPinned = filter_var($request->input('is_pinned'), FILTER_VALIDATE_BOOLEAN);
            if ($isPinned) {
                $pinnedCount = GalleryItem::where('is_pinned', true)->count();
                if ($pinnedCount >= 4) {
                    return back()->with('error', 'Maksimal 4 foto dapat disematkan (pin) ke posisi teratas.');
                }
            }
            $validated['is_pinned'] = $isPinned;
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
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,gif', 'max:10240'],
            'image_url' => ['nullable', 'string', 'max:500'],
            'is_featured' => ['nullable'],
            'is_pinned' => ['nullable'],
            'sort_order' => ['nullable', 'integer'],
            'status' => ['nullable', 'string', 'in:approved,pending,rejected'],
            'submitted_by' => ['nullable', 'string', 'max:255'],
            'submitter_phone' => ['nullable', 'string', 'max:50'],
            'submitter_lineage' => ['nullable', 'string', 'max:255'],
            'rejection_reason' => ['nullable', 'string', 'max:500'],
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

        if ($request->hasFile('image')) {
            $uploadedFile = $request->file('image');
            $securityCheck = FileSecurityValidator::validateUploadedImage($uploadedFile, ['jpg', 'jpeg', 'png', 'webp', 'gif']);
            if (! $securityCheck['valid']) {
                return back()->with('error', $securityCheck['message']);
            }

            FileSecurityValidator::ensureShieldFiles(
                storage_path('app/public/gallery'),
                storage_path('app/public')
            );

            $path = $uploadedFile->store('gallery', 'public');
            $validated['image_url'] = '/storage/'.$path;
        } elseif (empty($validated['image_url'])) {
            unset($validated['image_url']);
        }
        unset($validated['image']);

        if ($request->has('is_featured')) {
            $validated['is_featured'] = filter_var($request->input('is_featured'), FILTER_VALIDATE_BOOLEAN);
        }

        if ($request->has('is_pinned')) {
            $isPinned = filter_var($request->input('is_pinned'), FILTER_VALIDATE_BOOLEAN);
            if ($isPinned && ! $gallery->is_pinned) {
                $pinnedCount = GalleryItem::where('is_pinned', true)->where('id', '!=', $gallery->id)->count();
                if ($pinnedCount >= 4) {
                    return back()->with('error', 'Maksimal 4 foto dapat disematkan (pin) ke posisi teratas.');
                }
            }
            $validated['is_pinned'] = $isPinned;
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
     * Update moderation status of the gallery item (ACC / Tolak).
     */
    public function updateStatus(Request $request, GalleryItem $gallery): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', 'in:approved,pending,rejected'],
            'rejection_reason' => ['nullable', 'string', 'max:500'],
        ]);

        $gallery->update([
            'status' => $validated['status'],
            'rejection_reason' => $validated['rejection_reason'] ?? null,
        ]);

        $statusLabel = match ($validated['status']) {
            'approved' => 'disetujui (ACC) dan diterbitkan ke galeri publik',
            'rejected' => 'ditolak',
            default => 'diubah menjadi status menunggu kurasi',
        };

        $msg = "Kenangan '{$gallery->title}' berhasil {$statusLabel}.";

        if (! $request->header('X-Inertia') && ($request->wantsJson() || $request->ajax())) {
            return response()->json([
                'success' => true,
                'message' => $msg,
                'status' => $gallery->status,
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
