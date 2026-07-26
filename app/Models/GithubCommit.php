<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GithubCommit extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'activity_id',
        'commit_hash',
        'commit_url',
        'original_message',
        'overridden_message',
        'committed_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'committed_at' => 'datetime',
        ];
    }

    /**
     * Get the activity that owns the github commit.
     */
    public function activity(): BelongsTo
    {
        return $this->belongsTo(Activity::class);
    }

    /**
     * Get the final display message (overridden or original).
     */
    protected function displayMessage(): Attribute
    {
        return Attribute::make(
            get: fn (mixed $value, array $attributes) => $attributes['overridden_message'] ?? $attributes['original_message'],
        );
    }
}
