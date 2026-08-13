<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Experience extends Model
{
    use HasFactory;

    protected $fillable = [
        'role',
        'organization',
        'period',
        'responsibilities',
        'is_current',
        'sort_order',
    ];

    protected $casts = [
        'is_current' => 'boolean',
    ];

    public function getResponsibilitiesArrayAttribute(): array
    {
        if (empty($this->responsibilities)) {
            return [];
        }
        return array_filter(array_map('trim', explode("\n", str_replace("\r", "", $this->responsibilities))));
    }
}
