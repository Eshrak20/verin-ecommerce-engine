<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        /** @var array<string, mixed> $content */
        $content = json_decode(
            file_get_contents(resource_path('data/home.json')),
            true,
            512,
            JSON_THROW_ON_ERROR
        );

        return view('welcome', compact('content'));
    }
}
