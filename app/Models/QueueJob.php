<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QueueJob extends Model
{
    protected $table = 'jobs';

    public $timestamps = false;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'attempts' => 'integer',
            'reserved_at' => 'integer',
            'available_at' => 'integer',
            'created_at' => 'integer',
        ];
    }

    public function getJobNameAttribute(): string
    {
        $payload = json_decode((string) $this->payload, true);

        if (! is_array($payload)) {
            return 'Unknown job';
        }

        $displayName = $payload['displayName'] ?? $payload['job'] ?? null;

        return is_string($displayName) && $displayName !== ''
            ? class_basename($displayName)
            : 'Unknown job';
    }
}
