<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SeoAudit;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SeoOverviewController extends Controller
{
    public function index(Request $request): View
    {
        $audits = SeoAudit::query()
            ->with('auditable')
            ->when($request->boolean('low'), fn ($q) => $q->where('score', '<', 80))
            ->orderBy('score')
            ->paginate(40)
            ->withQueryString();

        return view('admin.seo.index', compact('audits'));
    }
}
