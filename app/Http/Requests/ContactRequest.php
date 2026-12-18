<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:40'],
            'email' => ['required', 'email', 'max:120'],
            'project_type' => ['required', 'string', Rule::in(array_keys(config('naas.project_types')))],
            'location' => ['nullable', 'string', 'max:160'],
            'plot_size' => ['nullable', 'string', 'max:80'],
            'service' => ['nullable', 'string', 'max:80'],
            'message' => ['required', 'string', 'max:5000'],
            'preferred_contact' => ['required', Rule::in(['whatsapp', 'call', 'email'])],
            'consent' => ['accepted'],
            'website' => ['nullable', 'string'], // honeypot — discarded in controller
            'tour_intent' => ['nullable', 'string', 'max:80'],
            'preferred_slot' => ['nullable', 'string', 'max:120'],
            'attendees' => ['nullable', 'string', 'max:40'],
            'from_tour' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'consent.accepted' => 'Please confirm we may contact you about your enquiry.',
        ];
    }
}
