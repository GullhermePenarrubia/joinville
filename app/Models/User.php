<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_PARTICIPANT = 'participant';

    public const ROLE_ORGANIZER = 'organizer';

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isOrganizer(): bool
    {
        return $this->role === self::ROLE_ORGANIZER;
    }

    public function isParticipant(): bool
    {
        return $this->role === self::ROLE_PARTICIPANT;
    }

    public function organizedEvents(): HasMany
    {
        return $this->hasMany(Event::class);
    }

    public function registrations(): BelongsToMany
    {
        return $this->belongsToMany(Event::class)
            ->withPivot(['ticket_code', 'status'])
            ->withTimestamps();
    }

    public function isRegisteredIn(Event $event): bool
    {
        return $this->registrations()
            ->where('event_id', $event->id)
            ->wherePivot('status', 'Confirmada')
            ->exists();
    }
}
