<?php

namespace App\Http\Controllers;

use App\Support\Cms;
use Illuminate\View\View;

class LegalController extends Controller
{
    public function privacy(): View
    {
        return view('pages.legal.privacy', [
            'page' => Cms::publishedPage('privacy'),
        ]);
    }

    public function terms(): View
    {
        return view('pages.legal.terms', [
            'page' => Cms::publishedPage('terms'),
        ]);
    }
}
