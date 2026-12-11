<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Represents a school event, holiday, exam or meeting.
 */
class Event extends Model
{
    /** @use HasFactory<\Database\Factories\EventFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'title',
        'description',
        'start_date',
        'end_date',
        'type',
        'is_active',
        'created_by',
    ];

    /**
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Available event types mapped to their badge colour.
     *
     * @var array<string, string>
     */
    public const TYPES = [
        'holiday' => 'green',
        'exam' => 'red',
        'meeting' => 'amber',
        'event' => 'indigo',
    ];

    /**
     * The user who created the event.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<User, $this>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Scope a query to only include active events.
     *
     * @param  \Illuminate\Database\Eloquent\Builder<Event>  $query
     * @return \Illuminate\Database\Eloquent\Builder<Event>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope a query to events of a given type.
     *
     * @param  \Illuminate\Database\Eloquent\Builder<Event>  $query
     * @return \Illuminate\Database\Eloquent\Builder<Event>
     */
    public function scopeOfType(Builder $query, ?string $type): Builder
    {
        return $query->when(
            $type,
            fn (Builder $q) => $q->where('type', $type)
        );
    }

    /**
     * Scope a query to events overlapping the supplied date range.
     *
     * An event matches when its span overlaps [start, end] inclusive of the
     * boundary dates.
     *
     * @param  \Illuminate\Database\Eloquent\Builder<Event>  $query
     * @return \Illuminate\Database\Eloquent\Builder<Event>
     */
    public function scopeDateRange(Builder $query, ?string $start, ?string $end): Builder
    {
        return $query
            ->when($start, fn (Builder $q) => $q->whereDate('end_date', '>=', $start))
            ->when($end, fn (Builder $q) => $q->whereDate('start_date', '<=', $end));
    }

    /**
     * The Tailwind colour name associated with this event's type.
     */
    public function typeColor(): string
    {
        return self::TYPES[$this->type] ?? 'gray';
    }
}
