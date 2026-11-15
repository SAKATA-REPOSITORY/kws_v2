<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class FaqManagementController extends Controller
{
    public function index(): Response
    {
        $faqs = Faq::orderBy('order')
            ->orderBy('id')
            ->get();

        $categories = [
            'Semua',
            'Tentang Silsilah',
            'Pendaftaran Anggota',
            'Membaca Diagram',
            'Privasi & Keamanan',
            'Layanan & Foto',
        ];

        return Inertia::render('Superadmin/Faq/Index', [
            'faqs' => $faqs,
            'categories' => $categories,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category' => ['required', 'string', 'max:100'],
            'question' => ['required', 'string', 'max:500'],
            'answer' => ['required', 'string'],
            'order' => ['nullable', 'integer'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $validated['order'] = $validated['order'] ?? (Faq::max('order') + 1);
        $validated['is_published'] = (bool) ($validated['is_published'] ?? true);

        Faq::create($validated);

        return back()->with('success', 'Butir Tanya Jawab (FAQ) berhasil ditambahkan!');
    }

    public function reorder(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'order' => ['required', 'array'],
            'order.*' => ['required', 'integer'],
        ]);

        foreach ($validated['order'] as $index => $id) {
            Faq::where('id', $id)->update([
                'order' => $index + 1,
            ]);
        }

        if ($request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Urutan pertanyaan (FAQ) berhasil diperbarui!',
            ]);
        }

        return back()->with('success', 'Urutan pertanyaan (FAQ) berhasil diperbarui!');
    }

    public function update(Request $request, Faq $faq): RedirectResponse
    {
        $validated = $request->validate([
            'category' => ['required', 'string', 'max:100'],
            'question' => ['required', 'string', 'max:500'],
            'answer' => ['required', 'string'],
            'order' => ['nullable', 'integer'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $validated['is_published'] = (bool) ($validated['is_published'] ?? true);

        $faq->update($validated);

        return back()->with('success', 'Tanya Jawab (FAQ) berhasil diperbarui!');
    }

    public function destroy(Faq $faq): RedirectResponse
    {
        $faq->delete();

        return back()->with('success', 'Tanya Jawab (FAQ) berhasil dihapus.');
    }
}
