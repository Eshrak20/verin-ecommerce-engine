<?php

namespace App\Models;

use App\Enums\IntegrationLogStatus;
use Illuminate\Database\Eloquent\Model;

class IntegrationLog extends Model
{
    protected $fillable = [
        'provider',
        'operation',
        'status',
        'reference_type',
        'reference_id',
        'http_status',
        'attempt_number',
        'request_metadata',
        'response_metadata',
        'error_message',
    ];

    protected function casts(): array
    {
        return [
            'status' => IntegrationLogStatus::class,
            'http_status' => 'integer',
            'attempt_number' => 'integer',
            'request_metadata' => 'array',
            'response_metadata' => 'array',
        ];
    }
}