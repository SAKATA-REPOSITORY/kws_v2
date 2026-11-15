<?php

namespace App\Models;

use Database\Factories\GalleryItemFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'title',
    'category',
    'category_label',
    'period',
    'location',
    'badge',
    'summary',
    'description',
    'figure',
    'image_url',
    'likes_count',
    'is_featured',
    'is_pinned',
    'sort_order',
    'status',
    'submitted_by',
    'submitter_phone',
    'submitter_lineage',
    'rejection_reason',
])]
class GalleryItem extends Model
{
    /** @use HasFactory<GalleryItemFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'likes_count' => 'integer',
            'is_featured' => 'boolean',
            'is_pinned' => 'boolean',
            'sort_order' => 'integer',
        ];
    }
}
