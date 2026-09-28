<div class="space-y-6">
    <x-feature-voting::submit-form />

    <div class="flex items-center gap-2">
        <a href="{{ route('feature-voting.index', ['sort' => 'top']) }}"
           class="text-sm px-3 py-1.5 rounded-md border {{ $sort === 'top' ? 'bg-emerald-600 text-white border-emerald-600' : 'border-zinc-200 dark:border-zinc-700' }}">{{ __('Top') }}</a>
        <a href="{{ route('feature-voting.index', ['sort' => 'new']) }}"
           class="text-sm px-3 py-1.5 rounded-md border {{ $sort === 'new' ? 'bg-emerald-600 text-white border-emerald-600' : 'border-zinc-200 dark:border-zinc-700' }}">{{ __('New') }}</a>
    </div>

    <div class="space-y-3">
        @forelse ($featureRequests as $featureRequest)
            <x-feature-voting::request-card :request="$featureRequest" />
        @empty
            <div class="rounded-md border border-dashed border-zinc-300 dark:border-zinc-700 p-8 text-center text-sm text-zinc-500">
                {{ __('No feature requests yet.') }}
            </div>
        @endforelse
    </div>

    <div>{{ $featureRequests->links() }}</div>
</div>
