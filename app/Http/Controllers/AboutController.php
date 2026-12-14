<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class AboutController extends Controller
{
    public function __invoke(): View
    {
        return view('pages.about', [
            'paragraphs' => config('naas.about'),
            'ceo' => config('naas.ceo'),
            'team' => config('naas.team'),
            'commitments' => config('naas.commitments'),
        ]);
    }
}
