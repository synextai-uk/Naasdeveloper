<?php

namespace App\Http\Controllers;

use App\Support\Cms;
use Illuminate\View\View;

class ChecklistController extends Controller
{
    public function index(): View
    {
        return view('pages.checklists.index', [
            'checklists' => Cms::collection('checklist'),
            'updatedAt' => config('naas_seo.meta.updated_at'),
        ]);
    }

    public function show(string $slug): View
    {
        $items = Cms::collection('checklist');
        abort_unless(isset($items[$slug]), 404);

        return view('pages.checklists.show', [
            'item' => array_merge($items[$slug], ['slug' => $slug]),
            'checklists' => $items,
            'updatedAt' => config('naas_seo.meta.updated_at'),
        ]);
    }
}
