<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\TrahBranch;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class TrahManagementController extends Controller
{
    public function index(): Response
    {
        $branches = TrahBranch::orderBy('id')->get();

        return Inertia::render('Superadmin/Trah/Index', [
            'branches' => $branches,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'founder' => ['nullable', 'string', 'max:255'],
            'generation_era' => ['nullable', 'string', 'max:100'],
            'location' => ['nullable', 'string', 'max:255'],
            'descendant_count' => ['nullable', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'string', 'in:aktif,verifikasi,arsip'],
        ]);

        $validated['slug'] = Str::slug($validated['name']).'-'.rand(100, 999);
        $validated['descendant_count'] = $validated['descendant_count'] ?? 0;

        TrahBranch::create($validated);

        return back()->with('success', 'Cabang Trah Wargi berhasil ditambahkan!');
    }

    public function update(Request $request, TrahBranch $branch): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'founder' => ['nullable', 'string', 'max:255'],
            'generation_era' => ['nullable', 'string', 'max:100'],
            'location' => ['nullable', 'string', 'max:255'],
            'descendant_count' => ['nullable', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'string', 'in:aktif,verifikasi,arsip'],
        ]);

        $branch->update($validated);

        return back()->with('success', 'Data Cabang Trah Wargi berhasil diperbarui!');
    }

    public function destroy(TrahBranch $branch): RedirectResponse
    {
        $branch->delete();

        return back()->with('success', 'Cabang Trah Wargi berhasil dihapus.');
    }
}
