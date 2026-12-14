<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Mail\LeadSubmitted;
use App\Models\Lead;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function show(): View
    {
        return view('pages.contact', [
            'projectTypes' => config('naas.project_types'),
            'services' => config('naas.services'),
            'prefillService' => request('service'),
            'prefillType' => request('type'),
        ]);
    }

    public function store(ContactRequest $request): RedirectResponse
    {
        if ($request->filled('website')) {
            return redirect()
                ->route('contact.show')
                ->with('success', 'Thank you. We will be in touch shortly.');
        }

        $lead = Lead::query()->create([
            ...$request->safe()->except(['consent', 'website']),
            'source_url' => $request->headers->get('referer'),
            'status' => 'new',
        ]);

        $to = config('naas.lead_notification_email');

        if ($to) {
            Mail::to($to)->send(new LeadSubmitted($lead));
        }

        return redirect()
            ->route('contact.show')
            ->with('success', 'Thank you. Your enquiry has been received — we will respond shortly.');
    }
}
