<?php

namespace App\Services\Pdf;

class PdfTheme
{
    public function css(): string
    {
        return file_get_contents(
            resource_path('views/pdfs/theme.css')
        ) ?: '';
    }
}
