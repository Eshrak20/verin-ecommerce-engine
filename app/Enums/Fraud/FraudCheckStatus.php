<?php

namespace App\Enums\Fraud;

enum FraudCheckStatus: string
{
    case PENDING = 'pending';
    case COMPLETED = 'completed';
    case FAILED = 'failed';
    case UNAVAILABLE = 'unavailable';
}