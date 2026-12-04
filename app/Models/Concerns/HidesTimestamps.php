<?php

namespace App\Models\Concerns;

trait HidesTimestamps
{
    public function initializeHidesTimestamps(): void
    {
        $this->makeHidden([
            'created_at',
            'updated_at',
        ]);
    }
}