New NAAS tour request

Name: {{ $tour->name }}
Phone: {{ $tour->phone }}
Email: {{ $tour->email }}
Tour type: {{ $tour->intentLabel() }}
Preferred slot: {{ $tour->preferred_slot ?: '—' }}
Attendees: {{ $tour->attendees ?: '—' }}
Project type: {{ $tour->project_type ?: '—' }}
Location: {{ $tour->location ?: '—' }}
Plot size: {{ $tour->plot_size ?: '—' }}
Service: {{ $tour->service ?: '—' }}

Message:
{{ $tour->message }}
