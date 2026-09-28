<x-mail::message>
# {{ __('Update on your feature request') }}

{!! __('Your request **:title** is now **:status**.', ['title' => e($featureRequest->title), 'status' => e($currentStatus->label())]) !!}

@if($featureRequest->admin_response)
<x-mail::panel>
{{ $featureRequest->admin_response }}
</x-mail::panel>
@endif

{{ __('Previous status: :status', ['status' => $previousStatus->label()]) }}

{{ __('Thanks for the feedback!') }}<br>
{{ config('app.name') }}
</x-mail::message>
