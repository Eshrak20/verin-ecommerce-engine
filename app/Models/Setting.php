<?php

namespace App\Models;

use App\Traits\HasImageUrls;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasImageUrls;

    protected $fillable = [
        'company_name',
        'short_description',
        'copyright_text',
        'addresses',
        'phones',
        'emails',
        'social_links',
        'download_options',
        'logos',
    ];

    protected $imageFields = [
        'download_options.*.image',
        'logos.light_theme',
        'logos.dark_theme',
        'logos.favicon',
    ];

    protected function casts(): array
    {
        return [
            'addresses' => 'array',
            'phones' => 'array',
            'emails' => 'array',
            'social_links' => 'array',
            'download_options' => 'array',
            'logos' => 'array',
        ];
    }
}
