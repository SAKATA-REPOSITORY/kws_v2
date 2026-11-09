<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SilsilahNode extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'title_honorific',
        'generation',
        'era_period',
        'parent_name',
        'trah_name',
        'birth_death_years',
        'brief_history',
        'photo_url',
        'order',
    ];

    protected $casts = [
        'generation' => 'integer',
        'order' => 'integer',
    ];
}
