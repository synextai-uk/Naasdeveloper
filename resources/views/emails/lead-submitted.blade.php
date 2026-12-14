New website enquiry

Name: {{ $lead->name }}
Phone: {{ $lead->phone }}
Email: {{ $lead->email }}
Project type: {{ config('naas.project_types.'.$lead->project_type, $lead->project_type) }}
Location: {{ $lead->location ?: '—' }}
Plot size: {{ $lead->plot_size ?: '—' }}
Service: {{ $lead->service ?: '—' }}
Preferred contact: {{ $lead->preferred_contact }}
Source: {{ $lead->source_url ?: '—' }}

Message:
{{ $lead->message }}
