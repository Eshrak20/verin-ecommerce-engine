<?php

namespace App\Enums\Fraud;

enum FraudScoreType: string
{
    case FRAUD_RISK = 'fraud_risk';
    case DELIVERY_SUCCESS = 'delivery_success';
}