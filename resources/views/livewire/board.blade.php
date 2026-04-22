<div class="space-y-6">
    @if (session('status'))
        <div class="rounded-md bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-2 text-sm dark:bg-emerald-900/30 dark:border-emerald-800 dark:text-emerald-200">
            {{ session('status') }}
        </div>
    @endif

    <details class="rounded-lg border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-800">
        <summary class="cursor-pointer select-none px-4 py-3 text-sm font-medium">Suggest a feature</summary>
        <form wire:submit.prevent="submit" class="border-t border-zinc-200 dark:border-zinc-700 p-4 space-y-3">
            <div>
                <label class="block text-sm font-medium">Title</label>
                <input type="text" wire:model="title" required maxlength="160"
                    class="mt-1 block w-full rounded-md border border-zinc-300 dark:border-zinc-600 bg-white dark:bg-zinc-900 px-3 py-2 text-sm">
                @error('title') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium">Description</label>
                <textarea wire:model="description" rows="4" required
                    class="mt-1 block w-full rounded-md border border-zinc-300 dark:border-zinc-600 bg-white dark:bg-zinc-900 px-3 py-2 text-sm"></textarea>
                @error('description') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>
            <div class="flex justify-end">
                <button type="submit" class="inline-flex items-center rounded-md bg-emerald-600 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-700">
                    Submit
                </button>
            </div>
        </form>
    </details>

    <div class="flex items-center gap-2">
        <button wire:click="setSort('top')"
            class="text-sm px-3 py-1.5 rounded-md border {{ $sort === 'top' ? 'bg-emerald-600 text-white border-emerald-600' : 'border-zinc-200 dark:border-zinc-700' }}">Top</button>
        <button wire:click="setSort('new')"
            class="text-sm px-3 py-1.5 rounded-md border {{ $sort === 'new' ? 'bg-emerald-600 text-white border-emerald-600' : 'border-zinc-200 dark:border-zinc-700' }}">New</button>
    </div>

    <div class="space-y-3">
        @forelse ($featureRequests as $featureRequest)
            <div class="rounded-lg border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-800 p-4">
                <div class="flex items-start gap-4">
                    <livewire:feature-voting.vote-button :request="$featureRequest" :key="'vote-'.$featureRequest->id" />
                    <div class="flex-1 min-w-0">
                        <div class="flex items-start justify-between gap-3">
                            <a href="{{ route('feature-voting.show', $featureRequest) }}" class="font-medium hover:underline" wire:navigate>
                                {{ $featureRequest->title }}
                            </a>
                            <x-feature-voting::status-badge :status="$featureRequest->status" />
                        </div>
                        <p class="mt-1 text-sm text-zinc-600 dark:text-zinc-400 line-clamp-2">{{ $featureRequest->description }}</p>
                        <div class="mt-2 text-xs text-zinc-500">
                            {{ $featureRequest->comments_count }} comments · {{ $featureRequest->created_at->diffForHumans() }}
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="rounded-md border border-dashed border-zinc-300 dark:border-zinc-700 p-8 text-center text-sm text-zinc-500">
                No feature requests yet.
            </div>
        @endforelse
    </div>

    <div>{{ $featureRequests->links() }}</div>
</div>
