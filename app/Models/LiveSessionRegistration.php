<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LiveSessionRegistration extends Model
{
    protected $fillable = [
        'session_key',
        'full_name',
        'phone',
        'role',
        'email',
        'telegram',
        'learning_goal',
        'locale',
        'consented_at',
    ];

    protected function casts(): array
    {
        return [
            'consented_at' => 'datetime',
        ];
    }

    public function roleLabel(): string
    {
        return config("live_session.form.roles.{$this->role}.en", $this->role);
    }
}
