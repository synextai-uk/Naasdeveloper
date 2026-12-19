<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PaymentMilestonesController extends Controller
{
    public function __invoke(): View
    {
        return view('pages.payment-milestones', [
            'page' => \App\Support\Cms::content('payment', config('naas_seo.payment_milestones')),
            'steps' => config('naas.process_steps'),
            'updatedAt' => config('naas_seo.meta.updated_at'),
        ]);
    }
}
