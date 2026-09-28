@if ($canVote)
    <form method="POST" action="{{ route('feature-voting.vote', $featureRequest) }}">
        @csrf
        <button type="submit" title="{{ trans_choice(':count vote|:count votes', $featureRequest->votes_count) }}"
            aria-label="{{ $hasVoted ? __('Remove your vote') : __('Vote for this request') }} ({{ trans_choice(':count vote|:count votes', $featureRequest->votes_count) }})"
            class="flex items-center gap-2 rounded-md border px-3 py-1.5 text-sm {{ $hasVoted ? 'bg-emerald-600 border-emerald-600 text-white' : 'border-zinc-300 dark:border-zinc-600 hover:border-emerald-500' }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                <path d="M10 3l7 8h-4v6h-6v-6H3z"/>
            </svg>
            <span class="font-semibold">{{ $featureRequest->votes_count }}</span>
        </button>
    </form>
@else
    <div title="{{ trans_choice(':count vote|:count votes', $featureRequest->votes_count) }}" class="flex items-center gap-2 rounded-md border border-zinc-200 dark:border-zinc-700 px-3 py-1.5 text-sm text-zinc-500">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
            <path d="M10 3l7 8h-4v6h-6v-6H3z"/>
        </svg>
        <span class="font-semibold">{{ $featureRequest->votes_count }}</span>
    </div>
@endif
