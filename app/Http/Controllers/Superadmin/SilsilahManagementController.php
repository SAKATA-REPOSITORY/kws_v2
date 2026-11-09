<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\SilsilahNode;
use App\Models\TrahBranch;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SilsilahManagementController extends Controller
{
    public function index(): Response
    {
        $nodes = SilsilahNode::orderBy('generation')
            ->orderBy('order')
            ->get();

        $branches = TrahBranch::all();

        return Inertia::render('Superadmin/Silsilah/Index', [
            'nodes' => $nodes,
            'branches' => $branches,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'title_honorific' => ['nullable', 'string', 'max:255'],
            'generation' => ['required', 'integer', 'min:1', 'max:30'],
            'era_period' => ['nullable', 'string', 'max:100'],
            'parent_name' => ['nullable', 'string', 'max:255'],
            'trah_name' => ['nullable', 'string', 'max:255'],
            'birth_death_years' => ['nullable', 'string', 'max:100'],
            'brief_history' => ['nullable', 'string'],
            'photo_url' => ['nullable', 'string', 'max:500'],
        ]);

        $validated['order'] = SilsilahNode::where('generation', $validated['generation'])->max('order') + 1;

        SilsilahNode::create($validated);

        return back()->with('success', 'Tokoh/Entri pohon silsilah berhasil ditambahkan!');
    }

    public function update(Request $request, SilsilahNode $node): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'title_honorific' => ['nullable', 'string', 'max:255'],
            'generation' => ['required', 'integer', 'min:1', 'max:30'],
            'era_period' => ['nullable', 'string', 'max:100'],
            'parent_name' => ['nullable', 'string', 'max:255'],
            'trah_name' => ['nullable', 'string', 'max:255'],
            'birth_death_years' => ['nullable', 'string', 'max:100'],
            'brief_history' => ['nullable', 'string'],
            'photo_url' => ['nullable', 'string', 'max:500'],
        ]);

        $node->update($validated);

        return back()->with('success', 'Entri silsilah berhasil diperbarui!');
    }

    public function destroy(SilsilahNode $node): RedirectResponse
    {
        $node->delete();

        return back()->with('success', 'Entri silsilah berhasil dihapus.');
    }
}
