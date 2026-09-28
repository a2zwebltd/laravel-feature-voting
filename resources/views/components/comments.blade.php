<div class="space-y-4">
    <h2 class="text-sm font-semibold text-zinc-600 dark:text-zinc-300 uppercase tracking-wide">
        {{ __('Comments') }} ({{ $comments->count() }})
    </h2>

    <div class="space-y-3">
        @forelse ($comments as $comment)
            <div class="rounded-md border {{ $comment->is_admin_response ? 'border-emerald-300 bg-emerald-50 dark:bg-emerald-900/20 dark:border-emerald-800' : 'border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-800' }} p-3">
                <div class="text-xs text-zinc-500 flex items-center gap-2">
                    <span class="font-medium text-zinc-700 dark:text-zinc-200">
                        {{ optional($comment->user)->name ?? optional($comment->user)->email ?? __('Deleted user') }}
                    </span>
                    @if ($comment->is_admin_response)
                        <span class="inline-flex items-center rounded-full bg-emerald-600 px-1.5 py-0.5 text-[10px] font-semibold uppercase text-white">{{ __('Admin') }}</span>
                    @endif
                    <span>· {{ $comment->created_at->diffForHumans() }}</span>
                </div>
                <div class="mt-1 text-sm whitespace-pre-line">{{ $comment->body }}</div>
            </div>
        @empty
            <p class="text-sm text-zinc-500">{{ __('No comments yet. Be the first to discuss this idea.') }}</p>
        @endforelse
    </div>

    @auth
        @can('comment', $featureRequest)
            <form method="POST" action="{{ route('feature-voting.comment', $featureRequest) }}" class="space-y-2">
                @csrf
                <textarea name="body" rows="3" required placeholder="{{ __('Add a comment...') }}"
                    class="block w-full rounded-md border border-zinc-300 dark:border-zinc-600 bg-white dark:bg-zinc-900 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">{{ old('body') }}</textarea>
                @error('body') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
                <div class="flex justify-end">
                    <button type="submit" class="inline-flex items-center rounded-md border border-emerald-600 text-emerald-700 dark:text-emerald-300 px-3 py-1.5 text-sm font-medium hover:bg-emerald-50 dark:hover:bg-emerald-900/30">
                        {{ __('Post comment') }}
                    </button>
                </div>
            </form>
        @else
            <p class="text-sm text-zinc-500">{{ __('Comments open once the request is approved.') }}</p>
        @endcan
    @endauth
</div>
