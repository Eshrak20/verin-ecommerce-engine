<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FailedQueueJob extends Model
{
    protected $table = 'failed_jobs';

    public $timestamps = false;

    protected $guarded = [];

    protected function casts(): array
    {
        return ['failed_at' => 'datetime'];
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
