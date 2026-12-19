<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Mail\LeadSubmitted;
use App\Mail\TourSubmitted;
use App\Models\Lead;
use App\Models\TourRequest;
use App\Support\Cms;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function show(): View
    {
        $page = Cms::publishedPage('contact');

        return view('pages.contact', [
            'projectTypes' => config('naas.project_types'),
            'services' => Cms::services(),
            'prefillService' => request('service'),
            'prefillType' => request('type'),
            'coverage' => Cms::collection('location') ?: config('naas_content.coverage_areas'),
            'faqs' => $page?->faqPairs() ?: array_slice(config('naas_content.global_faqs'), 0, 5),
            'intents' => config('naas_content.tour_intents'),
            'page' => $page,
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

        $to = config('naas.lead_notification_email');

        if ($request->boolean('from_tour')) {
            $tour = TourRequest::query()->create([
                'name' => $request->string('name')->toString(),
                'phone' => $request->string('phone')->toString(),
                'email' => $request->string('email')->toString(),
                'tour_intent' => $request->input('tour_intent'),
                'preferred_slot' => $request->input('preferred_slot'),
                'attendees' => $request->input('attendees'),
                'project_type' => $request->input('project_type'),
                'location' => $request->input('location'),
                'plot_size' => $request->input('plot_size'),
                'service' => $request->input('service'),
                'message' => $request->input('message'),
                'preferred_contact' => $request->input('preferred_contact'),
                'source_url' => $request->headers->get('referer'),
                'status' => 'new',
                'ip' => $request->ip(),
                'user_agent' => substr((string) $request->userAgent(), 0, 500),
            ]);

            if ($to) {
                Mail::to($to)->send(new TourSubmitted($tour));
            }

            return redirect()->route('tour')->with('success', 'Thank you. Your tour request has been received — we will confirm shortly.');
        }

        $data = $request->safe()->except(['consent', 'website', 'tour_intent', 'preferred_slot', 'attendees', 'from_tour']);

        $lead = Lead::query()->create([
            ...$data,
            'source_url' => $request->headers->get('referer'),
            'form_origin' => 'contact',
            'status' => 'new',
            'ip' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 500),
        ]);

        if ($to) {
            Mail::to($to)->send(new LeadSubmitted($lead));
        }

        return redirect()
            ->route('contact.show')
            ->with('success', 'Thank you. Your enquiry has been received — we will respond shortly.');
    }
}
