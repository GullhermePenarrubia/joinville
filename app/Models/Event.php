<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Event extends Model
{
    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'description',
        'date_time',
        'location',
        'capacity',
        'banner_path',
    ];

    protected function casts(): array
    {
        return [
            'date_time' => 'datetime',
        ];
    }

    public function organizer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function participants(): BelongsToMany
    {
        return $this->belongsToMany(User::class)
            ->withPivot(['ticket_code', 'status'])
            ->withTimestamps();
    }

    public function confirmedRegistrationsCount(): int
    {
        return $this->participants()
            ->wherePivot('status', 'Confirmada')
            ->count();
    }

    public function availableSpots(): int
    {
        return max(0, $this->capacity - $this->confirmedRegistrationsCount());
    }

    public function isFull(): bool
    {
        return $this->availableSpots() === 0;
    }

    public function hasRegistrations(): bool
    {
        return $this->confirmedRegistrationsCount() > 0;
    }

    public function bannerUrl(): ?string
    {
        if (! $this->banner_path) {
            return null;
        }

        return asset('storage/'.$this->banner_path);
    }
}
