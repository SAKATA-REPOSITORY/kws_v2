<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\GalleryItem;
use App\Models\TrahBranch;
use Inertia\Inertia;
use Inertia\Response;

class CategoriesManagementController extends Controller
{
    public function index(): Response
    {
        $galleryCategories = [
            ['key' => 'situs', 'name' => 'Situs & Kabuyutan', 'count' => GalleryItem::where('category', 'situs')->count()],
            ['key' => 'naskah', 'name' => 'Naskah & Piagam Kuno', 'count' => GalleryItem::where('category', 'naskah')->count()],
            ['key' => 'pusaka', 'name' => 'Pusaka & Artefak', 'count' => GalleryItem::where('category', 'pusaka')->count()],
            ['key' => 'foto_lawas', 'name' => 'Foto Lawas Menak', 'count' => GalleryItem::where('category', 'foto_lawas')->count()],
            ['key' => 'silaturahmi', 'name' => 'Silaturahmi Akbar', 'count' => GalleryItem::where('category', 'silaturahmi')->count()],
        ];

        $branches = TrahBranch::all();

        return Inertia::render('Superadmin/Categories/Index', [
            'galleryCategories' => $galleryCategories,
            'branches' => $branches,
        ]);
    }
}
