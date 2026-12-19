<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TourRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TourAdminController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();

        $tours = TourRequest::query()
            ->when($status, fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.tours.index', compact('tours', 'status'));
    }

    public function show(TourRequest $tour): View
    {
        if (! $tour->is_read) {
            $tour->update(['is_read' => true]);
        }

        return view('admin.tours.show', compact('tour'));
    }

    public function update(Request $request, TourRequest $tour): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['new', 'confirmed', 'completed', 'cancelled'])],
            'confirmed_slot' => ['nullable', 'string', 'max:160'],
            'notes' => ['nullable', 'string'],
        ]);

        $tour->update($data);

        return back()->with('success', 'Tour request updated.');
    }

    public function destroy(TourRequest $tour): RedirectResponse
    {
        $tour->delete();

        return redirect()->route('admin.tours.index')->with('success', 'Tour request deleted.');
    }

    public function export(): StreamedResponse
    {
        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['When', 'Name', 'Phone', 'Email', 'Intent', 'Slot', 'Attendees', 'Status', 'Message']);
            TourRequest::query()->latest()->each(function (TourRequest $tour) use ($out) {
                fputcsv($out, [
                    $tour->created_at, $tour->name, $tour->phone, $tour->email, $tour->tour_intent,
                    $tour->preferred_slot, $tour->attendees, $tour->status, $tour->message,
                ]);
            });
            fclose($out);
        }, 'naas-tours-'.now()->format('Y-m-d').'.csv');
    }
}
