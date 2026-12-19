<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class InquiryController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();
        $q = $request->string('q')->toString();

        $inquiries = Lead::query()
            ->when($status, fn ($query) => $query->where('status', $status))
            ->when($q, fn ($query) => $query->where(function ($inner) use ($q) {
                $inner->where('name', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%")
                    ->orWhere('phone', 'like', "%{$q}%");
            }))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.inquiries.index', compact('inquiries', 'status', 'q'));
    }

    public function show(Lead $lead): View
    {
        if (! $lead->is_read) {
            $lead->update(['is_read' => true]);
        }

        return view('admin.inquiries.show', ['inquiry' => $lead]);
    }

    public function update(Request $request, Lead $lead): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['new', 'contacted', 'qualified', 'won', 'lost'])],
            'notes' => ['nullable', 'string'],
        ]);

        $lead->update($data);

        return back()->with('success', 'Inquiry updated.');
    }

    public function destroy(Lead $lead): RedirectResponse
    {
        $lead->delete();

        return redirect()->route('admin.inquiries.index')->with('success', 'Inquiry deleted.');
    }

    public function export(): StreamedResponse
    {
        $filename = 'naas-inquiries-'.now()->format('Y-m-d').'.csv';

        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['When', 'Name', 'Phone', 'Email', 'Type', 'Service', 'Location', 'Plot', 'Preferred', 'Status', 'Message']);
            Lead::query()->latest()->each(function (Lead $lead) use ($out) {
                fputcsv($out, [
                    $lead->created_at, $lead->name, $lead->phone, $lead->email, $lead->project_type,
                    $lead->service, $lead->location, $lead->plot_size, $lead->preferred_contact, $lead->status, $lead->message,
                ]);
            });
            fclose($out);
        }, $filename);
    }
}
