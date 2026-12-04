<?php

namespace App\Enums;

enum IntegrationLogStatus: string
{
    case PENDING = 'pending';
    case SUCCESS = 'success';
    case FAILED = 'failed';
    case RETRYING = 'retrying';
}