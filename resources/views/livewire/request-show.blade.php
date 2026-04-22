<div class="space-y-6">
    <div class="flex items-center justify-between gap-4">
        <a href="{{ route('feature-voting.index') }}" class="text-sm text-zinc-500 hover:underline" wire:navigate>← Back to board</a>
        <x-feature-voting::status-badge :status="$featureRequest->status" />
    </div>

    @if (session('status'))
        <div class="rounded-md bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-2 text-sm dark:bg-emerald-900/30 dark:border-emerald-800 dark:text-emerald-200">
            {{ session('status') }}
        </div>
    @endif

    <div class="rounded-lg border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-800 p-6 space-y-4">
        <div class="flex items-start gap-4">
            <livewire:feature-voting.vote-button :request="$featureRequest" />
            <div class="flex-1">
                <h1 class="text-xl font-semibold">{{ $featureRequest->title }}</h1>
                <div class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">
                    Submitted {{ $featureRequest->created_at->diffForHumans() }}
                    @if ($featureRequest->user) by {{ $featureRequest->user->name ?? $featureRequest->user->email }} @endif
                </div>
                <div class="mt-4 whitespace-pre-line text-sm leading-6">{{ $featureRequest->description }}</div>
            </div>
        </div>

        @if ($featureRequest->admin_response)
            <div class="rounded-md border border-emerald-200 dark:border-emerald-800 bg-emerald-50 dark:bg-emerald-900/30 p-4">
                <div class="text-xs font-semibold uppercase tracking-wide text-emerald-700 dark:text-emerald-200">Admin response</div>
                <div class="mt-1 text-sm whitespace-pre-line">{{ $featureRequest->admin_response }}</div>
            </div>
        @endif
    </div>

    @if ($isAdmin)
        <div class="rounded-lg border border-dashed border-emerald-300 dark:border-emerald-800 bg-emerald-50/50 dark:bg-emerald-900/10 p-4">
            <div class="text-xs font-semibold uppercase tracking-wide text-emerald-700 dark:text-emerald-300 mb-3">Admin controls</div>
            <form wire:submit.prevent="updateStatus" class="space-y-3">
                <div>
                    <label class="block text-sm font-medium">Status</label>
                    <select wire:model="adminStatus"
                        class="mt-1 block w-full rounded-md border border-zinc-300 dark:border-zinc-600 bg-white dark:bg-zinc-900 px-3 py-2 text-sm">
                        @foreach ($statuses as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium">Admin response (optional)</label>
                    <textarea wire:model="adminResponse" rows="3"
                        class="mt-1 block w-full rounded-md border border-zinc-300 dark:border-zinc-600 bg-white dark:bg-zinc-900 px-3 py-2 text-sm"></textarea>
                </div>
                <div class="flex justify-end">
                    <button type="submit" class="inline-flex items-center rounded-md bg-emerald-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-emerald-700">
                        Update
                    </button>
                </div>
            </form>
        </div>
    @endif

    <div class="space-y-4">
        <h2 class="text-sm font-semibold text-zinc-600 dark:text-zinc-300 uppercase tracking-wide">Comments ({{ $comments->count() }})</h2>

        <div class="space-y-3">
            @forelse ($comments as $comment)
                <div class="rounded-md border {{ $comment->is_admin_response ? 'border-emerald-300 bg-emerald-50 dark:bg-emerald-900/20 dark:border-emerald-800' : 'border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-800' }} p-3">
                    <div class="text-xs text-zinc-500 flex items-center gap-2">
                        <span class="font-medium text-zinc-700 dark:text-zinc-200">
                            {{ optional($comment->user)->name ?? optional($comment->user)->email ?? 'Deleted user' }}
                        </span>
                        @if ($comment->is_admin_response)
                            <span class="inline-flex items-center rounded-full bg-emerald-600 px-1.5 py-0.5 text-[10px] font-semibold text-white">ADMIN</span>
                        @endif
                        <span>· {{ $comment->created_at->diffForHumans() }}</span>
                    </div>
                    <div class="mt-1 text-sm whitespace-pre-line">{{ $comment->body }}</div>
                </div>
            @empty
                <p class="text-sm text-zinc-500">No comments yet.</p>
            @endforelse
        </div>

        @auth
            <form wire:submit.prevent="postComment" class="space-y-2">
                <textarea wire:model="commentBody" rows="3" required placeholder="Add a comment..."
                    class="block w-full rounded-md border border-zinc-300 dark:border-zinc-600 bg-white dark:bg-zinc-900 px-3 py-2 text-sm"></textarea>
                @error('commentBody') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
                <div class="flex justify-end">
                    <button type="submit" class="inline-flex items-center rounded-md border border-emerald-600 text-emerald-700 dark:text-emerald-300 px-3 py-1.5 text-sm font-medium hover:bg-emerald-50 dark:hover:bg-emerald-900/30">
                        Post comment
                    </button>
                </div>
            </form>
        @endauth
    </div>
</div>
