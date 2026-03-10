<?php

namespace Wonderfulso\WonderAb\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Wonderfulso\WonderAb\Events\Track;

/**
 * @property int $id
 * @property string $goal
 * @property mixed $value
 * @property int $instance_id
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property-read string|null $instance_identifier
 */
class Goal extends Model
{
    protected $table = 'ab_goal';

    protected $fillable = ['goal', 'value', 'instance_id'];

    protected $appends = ['instance_identifier'];

    protected static function booted(): void
    {
        static::created(function ($model) {
            event(new Track($model));
        });
    }

    public function getInstanceIdentifierAttribute(): ?string
    {
        /** @var Instance|null $instanceModel */
        $instanceModel = $this->instanceRelation()->first();

        return $instanceModel?->instance;
    }

    public function experiment(): BelongsTo
    {
        return $this->belongsTo(Experiments::class);
    }

    public function instanceRelation(): BelongsTo
    {
        return $this->belongsTo(Instance::class, 'instance_id');
    }

    public function toExport(): array
    {
        $data = $this->toArray();
        /** @var Instance|null $instanceModel */
        $instanceModel = $this->instanceRelation()->first();
        $data['instance'] = $instanceModel?->instance;

        return $data;
    }
}
