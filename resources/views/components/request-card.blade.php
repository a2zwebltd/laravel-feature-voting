<div class="rounded-lg border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-800 p-4 hover:border-emerald-300 transition">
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
            <div class="mt-2 text-xs text-zinc-500">
                {{ $featureRequest->comments_count }} comment{{ $featureRequest->comments_count === 1 ? '' : 's' }}
                · {{ $featureRequest->created_at->diffForHumans() }}
            </div>
        </div>
    </div>
</div>
