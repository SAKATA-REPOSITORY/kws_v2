<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AboutManagementController extends Controller
{
    public function index(): RedirectResponse
    {
        return redirect()->route('superadmin.cms.index', ['page' => 'about']);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'about_history_timeline' => ['nullable', 'array'],
            'about_karuhun_sites' => ['nullable', 'array'],
            'about_cultural_values' => ['nullable', 'array'],
        ]);

        if (isset($validated['about_history_timeline'])) {
            SiteSetting::set('about_history_timeline', $validated['about_history_timeline'], 'about', 'json', 'Linimasa Sejarah Sukapura');
        }

        if (isset($validated['about_karuhun_sites'])) {
            SiteSetting::set('about_karuhun_sites', $validated['about_karuhun_sites'], 'about', 'json', 'Situs Makam & Peninggalan Karuhun');
        }

        if (isset($validated['about_cultural_values'])) {
            SiteSetting::set('about_cultural_values', $validated['about_cultural_values'], 'about', 'json', 'Falsafah Luhur Sukapura');
        }

        return back()->with('success', 'Konten Halaman Tentang Kami berhasil diperbarui!');
    }
}
