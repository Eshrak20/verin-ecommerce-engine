<?php

namespace App\Enums;

enum AutomationMode: string
{
    case MANUAL = 'manual';
    case AUTOMATIC = 'automatic';
    case CUSTOM = 'custom';
}
