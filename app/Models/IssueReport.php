<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IssueReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'reporter_name',
        'reporter_email',
        'page_url',
        'issue_type',
        'severity',
        'description',
        'screenshot_path',
        'status',
        'admin_notes',
    ];

    /**
     * @var array<int, string>
     */
    protected $appends = [
        'screenshot_url',
    ];

    public function getScreenshotUrlAttribute(): ?string
    {
        if (! $this->screenshot_path) {
            return null;
        }

        if (str_starts_with($this->screenshot_path, 'http://') || str_starts_with($this->screenshot_path, 'https://')) {
            return $this->screenshot_path;
        }

        return asset('storage/'.ltrim($this->screenshot_path, '/'));
    }
}
