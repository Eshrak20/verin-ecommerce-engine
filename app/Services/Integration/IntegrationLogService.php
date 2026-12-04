<?php

namespace App\Services\Integration;

use App\Enums\IntegrationLogStatus;
use App\Models\IntegrationLog;

class IntegrationLogService
{
    public function record(
        string $provider,
        string $operation,
        IntegrationLogStatus $status,
        ?string $referenceType = null,
        ?int $referenceId = null,
        ?int $httpStatus = null,
        int $attemptNumber = 1,
        ?array $requestMetadata = null,
        ?array $responseMetadata = null,
        ?string $errorMessage = null,
    ): IntegrationLog {
        return IntegrationLog::query()->create([
            'provider' => $provider,
            'operation' => $operation,
            'status' => $status,
            'reference_type' => $referenceType,
            'reference_id' => $referenceId,
            'http_status' => $httpStatus,
            'attempt_number' => $attemptNumber,
            'request_metadata' => $requestMetadata,
            'response_metadata' => $responseMetadata,
            'error_message' => $errorMessage,
        ]);
    }
}