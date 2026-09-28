@extends(config('feature-voting.views.component') ? 'feature-voting::layouts.component' : config('feature-voting.views.layout'))

@section(config('feature-voting.views.section'))
    <div class="space-y-6">
        <div class="flex items-center justify-between gap-4">
            <a href="{{ route('feature-voting.index') }}" class="text-sm text-zinc-500 hover:underline">← {{ __('Back to board') }}</a>
            <div class="flex items-center gap-2">
                @include('feature-voting::partials.pending-notice', ['featureRequest' => $featureRequest])
                <x-feature-voting::status-badge :status="$featureRequest->status" />
            </div>
        </div>

        @include('feature-voting::partials.status-flash')

        <div class="rounded-lg border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-800 p-6 space-y-4">
            <div class="flex items-start gap-4">
                @php($votesLabel = trans_choice(':count vote|:count votes', $featureRequest->votes_count))
                @can('vote', $featureRequest)
                    <form method="POST" action="{{ route('feature-voting.vote', $featureRequest) }}">
                        @csrf
                        <button type="submit" title="{{ $votesLabel }}" aria-label="{{ $hasVoted ? __('Remove your vote') : __('Vote for this request') }} ({{ $votesLabel }})"
                            class="flex flex-col items-center justify-center rounded-md border px-3 py-2 min-w-[64px] {{ $hasVoted ? 'bg-emerald-600 border-emerald-600 text-white' : 'border-zinc-300 dark:border-zinc-600 hover:border-emerald-500' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M10 3l7 8h-4v6h-6v-6H3z"/>
                            </svg>
                            <span class="text-sm font-semibold">{{ $featureRequest->votes_count }}</span>
                        </button>
                    </form>
                @else
                    <div title="{{ $votesLabel }}" class="flex flex-col items-center justify-center rounded-md border border-zinc-200 dark:border-zinc-700 px-3 py-2 min-w-[64px] text-zinc-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path d="M10 3l7 8h-4v6h-6v-6H3z"/>
                        </svg>
                        <span class="text-sm font-semibold">{{ $featureRequest->votes_count }}</span>
                    </div>
                @endcan
                <div class="flex-1">
                    <h1 class="text-xl font-semibold">{{ $featureRequest->title }}</h1>
                    <div class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">
                        @if ($featureRequest->user)
                            {{ __('Submitted :time by :name', ['time' => $featureRequest->created_at->diffForHumans(), 'name' => $featureRequest->user->name ?? $featureRequest->user->email]) }}
                        @else
                            {{ __('Submitted :time', ['time' => $featureRequest->created_at->diffForHumans()]) }}
                        @endif
                    </div>
                    <div class="mt-4 whitespace-pre-line text-sm leading-6">{{ $featureRequest->description }}</div>
                </div>
            </div>

            @if ($featureRequest->admin_response)
                <div class="rounded-md border border-emerald-200 dark:border-emerald-800 bg-emerald-50 dark:bg-emerald-900/30 p-4">
                    <div class="text-xs font-semibold uppercase tracking-wide text-emerald-700 dark:text-emerald-200">{{ __('Admin response') }}</div>
                    <div class="mt-1 text-sm whitespace-pre-line">{{ $featureRequest->admin_response }}</div>
                </div>
            @endif
        </div>

        @if ($isAdmin)
            <x-feature-voting::admin-panel :request="$featureRequest" />
        @endif

        <x-feature-voting::comments :request="$featureRequest" />
    </div>
@endsection
