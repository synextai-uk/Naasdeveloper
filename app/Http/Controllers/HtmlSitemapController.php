<?php

namespace App\Http\Controllers;

use App\Support\SiteMap;
use Illuminate\View\View;

class HtmlSitemapController extends Controller
{
    public function __invoke(): View
    {
        return view('pages.sitemap', [
            'groups' => SiteMap::groups(),
        ]);
    }
}
