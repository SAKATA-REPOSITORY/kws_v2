<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\GalleryItem;
use Inertia\Inertia;
use Inertia\Response;

class ManuscriptManagementController extends Controller
{
    public function index(): Response
    {
        $manuscripts = GalleryItem::where('category', 'naskah')
            ->orderByDesc('id')
            ->get();

        return Inertia::render('Superadmin/Manuscripts/Index', [
            'manuscripts' => $manuscripts,
        ]);
    }
}
