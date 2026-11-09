<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrahBranch extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'founder',
        'generation_era',
        'location',
        'descendant_count',
        'description',
        'status',
    ];

    protected $casts = [
        'descendant_count' => 'integer',
    ];
}
