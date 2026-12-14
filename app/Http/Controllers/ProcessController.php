<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class ProcessController extends Controller
{
    public function __invoke(): View
    {
        return view('pages.process', [
            'steps' => config('naas.process_steps'),
            'intro' => config('naas.process_intro'),
        ]);
    }
}
