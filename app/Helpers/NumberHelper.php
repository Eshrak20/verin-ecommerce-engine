<?php

namespace App\Helpers;

use NumberFormatter;

class NumberHelper
{
    public static function amountInWords(float|int $amount): string
    {
        $formatter = new NumberFormatter('en', NumberFormatter::SPELLOUT);

        return ucfirst($formatter->format($amount));
    }
}