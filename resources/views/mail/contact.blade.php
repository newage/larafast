Imię: {{ $name ?: '—' }}
Email: {{ $email }}
@if ($serviceLabels !== [])
Usługi: {{ implode(', ', $serviceLabels) }}
@endif

{{ $body ?: '—' }}
