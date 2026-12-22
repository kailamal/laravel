<?php

namespace App\Models;

use Database\Factories\DramaNoteFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DramaNote extends Model
{
    /** @use HasFactory<DramaNoteFactory> */
    use HasFactory;

    protected $fillable = ['drama_id', 'title', 'body', 'is_spoiler'];

    public function drama(): BelongsTo
    {
        return $this->belongsTo(Drama::class);
    }
}
