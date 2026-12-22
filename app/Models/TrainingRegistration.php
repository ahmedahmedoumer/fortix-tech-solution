<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Schema;

class TrainingRegistration extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'email',
        'business_type',
        'pain',
        'team_size',
        'budget',
        'sessions',
        'claims_stock_gift',
        'source',
    ];

    protected function casts(): array
    {
        return [
            'sessions' => 'array',
            'claims_stock_gift' => 'boolean',
        ];
    }

    public function reminders(): HasMany
    {
        return $this->hasMany(TrainingReminder::class);
    }

    public static function giftClaimCount(): int
    {
        if (! Schema::hasTable('training_registrations')) {
            return 0;
        }

        return static::query()->where('claims_stock_gift', true)->count();
    }
}
