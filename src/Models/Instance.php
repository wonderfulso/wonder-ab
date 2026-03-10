<?php

namespace Wonderfulso\WonderAb\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Wonderfulso\WonderAb\Events\Track;

/**
 * @property int $id
 * @property string $instance
 * @property string|null $identifier
 * @property array $metadata
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property \Illuminate\Database\Eloquent\Collection<int, Events> $events
 * @property \Illuminate\Database\Eloquent\Collection<int, Goal> $goals
 */
class Instance extends Model
{
    protected $table = 'ab_instance';

    protected $fillable = ['instance', 'metadata', 'identifier'];

    protected $casts = [
        'metadata' => 'array',
    ];

    protected static function booted(): void
    {
        static::creating(function ($model) {
            event(new Track($model));
        });
    }

    public function events(): HasMany
    {
        return $this->hasMany(Events::class);
    }

    public function goals(): HasMany
    {
        return $this->hasMany(Goal::class);
    }

    public function toExport(): array
    {
        return $this->toArray();
    }
}
