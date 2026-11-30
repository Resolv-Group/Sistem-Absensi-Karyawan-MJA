<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PekerjaRegistrationLink extends Model
{
    protected $table = 'pekerja_registration_links';

    protected $fillable = [
        'token',
        'created_by',
        'pekerja_id',
        'expires_at',
        'used_at',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'used_at' => 'datetime',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function pekerja()
    {
        return $this->belongsTo(Pekerja::class, 'pekerja_id');
    }

    public function isExpired(): bool
    {
        return $this->expires_at && $this->expires_at->isPast();
    }

    public function isUsed(): bool
    {
        return !is_null($this->used_at);
    }
}

