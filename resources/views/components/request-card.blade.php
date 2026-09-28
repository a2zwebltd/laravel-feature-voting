<div class="rounded-lg border {{ $featureRequest->isPendingApproval() ? 'border-amber-300 dark:border-amber-800' : 'border-zinc-200 dark:border-zinc-700' }} bg-white dark:bg-zinc-800 p-4 hover:border-emerald-300 transition">
    <div class="flex items-start gap-4">
        <x-feature-voting::vote-button :request="$featureRequest" />
        <div class="flex-1 min-w-0">
            <div class="flex items-start justify-between gap-3">
                <a href="{{ route('feature-voting.show', $featureRequest) }}" class="font-medium hover:underline">
                    {{ $featureRequest->title }}
                </a>
                <x-feature-voting::status-badge :status="$featureRequest->status" />
            </div>
            <p class="mt-1 text-sm text-zinc-600 dark:text-zinc-400 line-clamp-2">{{ $featureRequest->description }}</p>
            <div class="mt-2 flex flex-wrap items-center gap-2 text-xs text-zinc-500">
                <span>
                    {{ trans_choice(':count comment|:count comments', $featureRequest->comments_count) }}
                    · {{ $featureRequest->created_at->diffForHumans() }}
                </span>
                @include('feature-voting::partials.pending-notice', ['featureRequest' => $featureRequest])
                @if ($featureRequest->isPendingApproval())
                    @can('publish', $featureRequest)
                        <form method="POST" action="{{ route('feature-voting.admin.publish', $featureRequest) }}">
                            @csrf
                            <button type="submit" class="inline-flex items-center rounded-md bg-emerald-600 px-2 py-0.5 text-xs font-medium text-white hover:bg-emerald-700">
                                {{ __('Approve') }}
                            </button>
                        </form>
                    @endcan
                @endif
            </div>
        </div>
    </div>
</div>
