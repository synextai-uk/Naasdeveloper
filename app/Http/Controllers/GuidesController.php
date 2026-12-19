<?php

namespace App\Http\Controllers;

use App\Support\Cms;
use Illuminate\View\View;

class GuidesController extends Controller
{
    public function index(): View
    {
        return view('pages.guides.index', [
            'guides' => Cms::collection('guide'),
        ]);
    }

    public function show(string $slug): View
    {
        $guides = Cms::collection('guide');
        abort_unless(isset($guides[$slug]), 404);

        $guide = $guides[$slug];
        $guide['slug'] = $slug;

        return view('pages.guides.show', [
            'guide' => $guide,
            'guides' => $guides,
        ]);
    }
}
