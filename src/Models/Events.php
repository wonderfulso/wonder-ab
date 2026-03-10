<?php

namespace Wonderfulso\WonderAb\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Wonderfulso\WonderAb\Events\Track;

/**
 * @property int $id
 * @property string $name
 * @property string $value
 * @property int $instance_id
 * @property int $experiments_id
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property-read string|null $instance_identifier
 */
class Events extends Model
{
    protected $table = 'ab_events';

    protected $fillable = ['name', 'value', 'instance_id', 'experiments_id'];

    protected $touches = ['instanceRelation'];

    protected $appends = ['instance_identifier'];

    protected static function booted(): void
    {
        static::created(function ($model) {
            event(new Track($model));
        });
    }

    public function getInstanceIdentifierAttribute(): ?string
    {
        /** @var Instance|null $instance */
        $instance = $this->instanceRelation()->first();

        return $instance?->instance;
    }

    public function experiment(): BelongsTo
    {
        return $this->belongsTo(Experiments::class, 'experiments_id', 'id');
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
        /** @var Experiments|null $experimentModel */
        $experimentModel = $this->experiment()->first();

        $data['instance'] = $instanceModel ? $instanceModel->instance : null;
        $data['experiment'] = $experimentModel ? $experimentModel->experiment : null;

        return $data;
    }
}
