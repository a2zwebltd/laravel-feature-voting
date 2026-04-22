<x-mail::message>
# New feature request

**{{ $featureRequest->title }}**

{{ $featureRequest->description }}

<x-mail::panel>
Submitted by: {{ optional($featureRequest->user)->email ?? 'Unknown user' }}
Status: {{ $featureRequest->status->label() }}
</x-mail::panel>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
