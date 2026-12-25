<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class AdmissionPath extends Model
{
    public const STATUS_OPEN = 'Dibuka';

    public const STATUS_UPCOMING = 'Segera';

    public const STATUS_CLOSED = 'Ditutup';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'description',
        'requirements',
        'start_date',
        'end_date',
        'quota',
        'is_active',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'quota' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get the inquiries associated with this admission path.
     *
     * @return HasMany<Inquiry, $this>
     */
    public function inquiries(): HasMany
    {
        return $this->hasMany(Inquiry::class);
    }

    /**
     * Scope a query to only include active admission paths.
     *
     * @param  Builder<AdmissionPath>  $query
     * @return Builder<AdmissionPath>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope a query to only include active admission paths that have not closed.
     *
     * @param  Builder<AdmissionPath>  $query
     * @return Builder<AdmissionPath>
     */
    public function scopeOpenPaths(Builder $query): Builder
    {
        $today = Carbon::today(config('app.timezone'))->toDateString();

        return $query->active()->where('end_date', '>=', $today);
    }

    /**
     * Compute the admission path status based on today's date in the app timezone.
     *
     * @return Attribute<string, never>
     */
    protected function status(): Attribute
    {
        return Attribute::get(function (): string {
            $today = Carbon::today(config('app.timezone'))->toDateString();
            $startDate = $this->start_date->toDateString();
            $endDate = $this->end_date->toDateString();

            if ($today < $startDate) {
                return self::STATUS_UPCOMING;
            }

            if ($today > $endDate) {
                return self::STATUS_CLOSED;
            }

            return self::STATUS_OPEN;
        });
    }
}
