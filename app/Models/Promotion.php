<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Promotion extends Model
{
    public const TEMPLATES = [
        'banner' => 'Full-width Banner',
        'card' => 'Card Grid',
        'sidebar' => 'Sidebar Ad',
        'hero' => 'Hero Spotlight',
        'strip' => 'Announcement Strip',
    ];

    protected $fillable = [
        'title',
        'description',
        'template',
        'image',
        'link',
        'button_text',
        'background_color',
        'starts_at',
        'ends_at',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'date',
            'ends_at' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('starts_at')->orWhere('starts_at', '<=', now());
            })
            ->where(function ($q) {
                $q->whereNull('ends_at')->orWhere('ends_at', '>=', now());
            });
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }

    public function scopeTemplate($query, string $template)
    {
        return $query->where('template', $template);
    }
}
