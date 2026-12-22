<?php

namespace App\Models;

use Database\Factories\DramaFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Drama extends Model
{
    /** @use HasFactory<DramaFactory> */
    use HasFactory;

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function watchSessions(): HasMany
    {
        return $this->hasMany(WatchSession::class);
    }

    public function notes(): HasMany
    {
        return $this->hasMany(DramaNote::class);
    }

    public const GENRES = ['Romance', 'Fantasy', 'Mystery', 'Thriller', 'Comedy', 'Sci-fi', 'Historical', 'Family', 'Other'];

    public const STATUSES = [
        'planned' => 'Plan to watch',
        'watching' => 'Watching',
        'completed' => 'Completed',
        'paused' => 'On hold',
        'dropped' => 'Dropped',
    ];

    public static function genreOptions(): array
    {
        return array_combine(self::GENRES, self::GENRES);
    }

    protected $fillable = ['title', 'genre', 'watch_url', 'status', 'episodes_watched', 'total_episodes', 'rating', 'review'];

    /**
     * Keep the status and episode count in sync whenever a drama is saved.
     */
    protected static function booted(): void
    {
        static::saving(function (Drama $drama): void {
            if ($drama->status === 'completed') {
                $drama->episodes_watched = $drama->total_episodes;
            } elseif ($drama->episodes_watched == $drama->total_episodes) {
                $drama->status = 'completed';
            } elseif ($drama->status === 'planned' && $drama->episodes_watched > 0) {
                $drama->status = 'watching';
            }
        });
    }
}
