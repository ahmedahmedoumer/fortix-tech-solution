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
        'business_type',
        'business_name',
        'interest',
        'status',
        'notes',
        'email',
        'telegram',
        'learning_goal',
        'locale',
        'consented_at',
    ];

    /** Follow-up steps used in the admin panel. */
    public const STATUSES = [
        'new' => 'New',
        'contacted' => 'Contacted',
        'interested' => 'Interested',
        'client' => 'Became a client',
        'not_interested' => 'Not interested',
    ];

    protected $attributes = [
        'status' => 'new',
    ];

    protected function casts(): array
    {
        return [
            'consented_at' => 'datetime',
        ];
    }

    /**
     * First-version registrations have a role instead of a business type.
     */
    public function businessTypeLabel(): string
    {
        return config("live_session.form.business_types.{$this->business_type}.en")
            ?? ($this->business_type === 'other' ? 'Other' : $this->business_type)
            ?? config("live_session.form.roles.{$this->role}.en")
            ?? '';
    }

    public function interestLabel(): string
    {
        return config("live_session.form.interests.{$this->interest}.en") ?? '';
    }
}
