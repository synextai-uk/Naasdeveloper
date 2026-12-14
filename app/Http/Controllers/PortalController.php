<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PortalController extends Controller
{
    public function __invoke(): View
    {
        return view('pages.portal');
    }
}
