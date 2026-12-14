<?php

namespace App\Http\Controllers;

use App\Models\Villa;
use Illuminate\View\View;

class VillaController extends Controller
{
    public function index(): View
    {
        $villas = Villa::query()->published()->orderBy('sort_order')->get();

        abort_if($villas->isEmpty(), 404);

        return view('pages.villas.index', compact('villas'));
    }

    public function show(Villa $villa): View
    {
        abort_unless($villa->is_published, 404);

        return view('pages.villas.show', compact('villa'));
    }
}
