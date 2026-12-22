<?php

namespace App\Models;

use Database\Factories\WatchSessionFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WatchSession extends Model
{
    /** @use HasFactory<WatchSessionFactory> */
    use HasFactory;

    protected $fillable = ['drama_id', 'watched_on', 'minutes', 'platform'];

    public function drama(): BelongsTo
    {
        return $this->belongsTo(Drama::class);
    }
}
