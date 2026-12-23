<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HealthCamp extends Model
{
    public const STATUSES = ['Upcoming', 'Ongoing', 'Completed', 'Cancelled'];

    protected $fillable = [
        'category_id', 'camp_code', 'camp_name', 'organizer_name',
        'location', 'city', 'camp_date', 'start_time', 'end_time',
        'doctor_name', 'specialization', 'max_participants',
        'contact_phone', 'contact_email', 'description', 'status',
    ];

    protected $casts = [
        'camp_date' => 'date',
        'max_participants' => 'integer',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(CampCategory::class, 'category_id');
    }

    // Search by camp name, city or doctor name
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (! $term) {
            return $query;
        }

        return $query->where(function ($q) use ($term) {
            $q->where('camp_name', 'like', "%{$term}%")
                ->orWhere('city', 'like', "%{$term}%")
                ->orWhere('doctor_name', 'like', "%{$term}%");
        });
    }

    public function getStartTimeShortAttribute(): string
    {
        return substr((string) $this->start_time, 0, 5);
    }

    public function getEndTimeShortAttribute(): string
    {
        return substr((string) $this->end_time, 0, 5);
    }

    public function getStatusClassAttribute(): string
    {
        return strtolower($this->status);
    }
}
