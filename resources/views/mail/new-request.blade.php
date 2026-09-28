<x-mail::message>
# {{ $awaitingApproval ? __('New feature request awaiting approval') : __('New feature request') }}

@if($awaitingApproval)
{{ __('Only its author and the admins can see it until you approve it.') }}

@endif
**{{ $featureRequest->title }}**

{{ $featureRequest->description }}

<x-mail::panel>
{{ __('Submitted by: :email', ['email' => optional($featureRequest->user)->email ?? __('Unknown user')]) }}<br>
{{ __('Status: :status', ['status' => $featureRequest->status->label()]) }}
</x-mail::panel>

@if(\Illuminate\Support\Facades\Route::has('feature-voting.show'))
<x-mail::button :url="route('feature-voting.show', $featureRequest)">
{{ $awaitingApproval ? __('Review and approve') : __('View request') }}
</x-mail::button>
@endif

{{ __('Thanks,') }}<br>
{{ config('app.name') }}
</x-mail::message>
