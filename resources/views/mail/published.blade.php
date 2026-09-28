<x-mail::message>
# {{ __('Your feature request is public') }}

{!! __('Your request **:title** has been approved. Everyone can see it, vote on it and comment on it now.', ['title' => e($featureRequest->title)]) !!}

@if(\Illuminate\Support\Facades\Route::has('feature-voting.show'))
<x-mail::button :url="route('feature-voting.show', $featureRequest)">
{{ __('View request') }}
</x-mail::button>
@endif

{{ __('Thanks for the feedback!') }}<br>
{{ config('app.name') }}
</x-mail::message>
