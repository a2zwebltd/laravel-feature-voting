<x-mail::message>
# Update on your feature request

Your request **{{ $featureRequest->title }}** is now **{{ $currentStatus->label() }}**.

@if($featureRequest->admin_response)
<x-mail::panel>
{{ $featureRequest->admin_response }}
</x-mail::panel>
@endif

Previous status: {{ $previousStatus->label() }}

Thanks for the feedback!<br>
{{ config('app.name') }}
</x-mail::message>
