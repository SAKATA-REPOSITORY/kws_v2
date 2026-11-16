<?php

namespace App\Http\Controllers;

use App\Models\GalleryItem;
use App\Services\FileSecurityValidator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class GalleryPublicSubmissionController extends Controller
{
    /**
     * Handle public memory submission from wargi.
     */
    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $request->merge([
            'period' => $request->input('period') ?? $request->input('year'),
            'submitted_by' => $request->input('submitted_by') ?? $request->input('name'),
            'submitter_phone' => $request->input('submitter_phone') ?? $request->input('phone'),
            'submitter_lineage' => $request->input('submitter_lineage') ?? $request->input('lineage'),
        ]);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'in:situs,naskah,silaturahmi,pusaka,foto_lawas'],
            'period' => ['nullable', 'string', 'max:100'],
            'location' => ['nullable', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'submitted_by' => ['required', 'string', 'max:255'],
            'submitter_lineage' => ['nullable', 'string', 'max:255'],
            'submitter_phone' => ['nullable', 'string', 'max:50'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:10240'],
            'image_url' => ['nullable', 'string', 'max:500'],
        ]);

        $categoryLabel = match ($validated['category']) {
            'situs' => 'Situs & Kabuyutan',
            'naskah' => 'Naskah & Piagam Kuno',
            'pusaka' => 'Pusaka & Artefak',
            'foto_lawas' => 'Foto Lawas Menak',
            default => 'Silaturahmi Akbar',
        };

        $imageUrl = '/images/hero-poster.jpg';
        if ($request->hasFile('image')) {
            $uploadedFile = $request->file('image');
            $securityCheck = FileSecurityValidator::validateUploadedImage($uploadedFile);
            if (! $securityCheck['valid']) {
                if ($request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => $securityCheck['message'],
                    ], 422);
                }

                return back()->withErrors(['image' => $securityCheck['message']]);
            }

            FileSecurityValidator::ensureShieldFiles(
                storage_path('app/public/gallery'),
                storage_path('app/public')
            );

            $path = $uploadedFile->store('gallery', 'public');
            $imageUrl = '/storage/'.$path;
        } elseif (! empty($validated['image_url'])) {
            $imageUrl = $validated['image_url'];
        }

        $summary = Str::limit(strip_tags($validated['description']), 160);
        $figure = ! empty($validated['submitter_lineage'])
            ? $validated['submitter_lineage']
            : ('Dzuriah '.$validated['submitted_by']);

        $item = GalleryItem::create([
            'title' => $validated['title'],
            'category' => $validated['category'],
            'category_label' => $categoryLabel,
            'period' => (! empty($validated['period'])) ? $validated['period'] : 'Tahun Tidak Diketahui',
            'location' => (! empty($validated['location'])) ? $validated['location'] : 'Koleksi Pribadi Wargi Sukapura',
            'badge' => 'Titipan Wargi',
            'summary' => $summary,
            'description' => $validated['description'],
            'figure' => $figure,
            'image_url' => $imageUrl,
            'likes_count' => 1,
            'is_featured' => false,
            'is_pinned' => false,
            'sort_order' => (GalleryItem::max('sort_order') ?? 0) + 1,
            'status' => 'pending',
            'submitted_by' => $validated['submitted_by'],
            'submitter_phone' => $validated['submitter_phone'] ?? null,
            'submitter_lineage' => $validated['submitter_lineage'] ?? null,
        ]);

        $msg = 'Hatur nuhun! Kenangan keluarga Anda berhasil dikirimkan dan sedang menunggu kurasi serta verifikasi (ACC) Dewan Arsiparis KWS.';

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $msg,
                'item' => $item,
            ]);
        }

        return back()->with('success', $msg);
    }
}
