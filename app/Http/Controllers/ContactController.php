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
            'coverage' => config('naas_content.coverage_areas'),
            'faqs' => array_slice(config('naas_content.global_faqs'), 0, 5),
            'intents' => config('naas_content.tour_intents'),
        ]);
    }

    public function store(ContactRequest $request): RedirectResponse
    {
        $redirectRoute = $request->boolean('from_tour') ? 'tour' : 'contact.show';

        if ($request->filled('website')) {
            return redirect()
                ->route($redirectRoute)
                ->with('success', 'Thank you. We will be in touch shortly.');
        }

        $data = $request->safe()->except(['consent', 'website', 'tour_intent', 'preferred_slot', 'attendees', 'from_tour']);
        $message = $data['message'] ?? '';

        $tourBits = array_filter([
            $request->input('tour_intent') ? 'Tour intent: '.$request->input('tour_intent') : null,
            $request->input('preferred_slot') ? 'Preferred slot: '.$request->input('preferred_slot') : null,
            $request->input('attendees') ? 'Attendees: '.$request->input('attendees') : null,
        ]);

        if ($tourBits) {
            $message = implode("\n", $tourBits)."\n\n".$message;
            $data['message'] = $message;
        }

        $lead = Lead::query()->create([
            ...$data,
            'source_url' => $request->headers->get('referer'),
            'status' => 'new',
        ]);

        $to = config('naas.lead_notification_email');

        if ($to) {
            Mail::to($to)->send(new LeadSubmitted($lead));
        }

        return redirect()
            ->route($redirectRoute)
            ->with('success', 'Thank you. Your enquiry has been received — we will respond shortly.');
    }
}
