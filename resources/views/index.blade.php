@extends(config('feature-voting.views.component') ? 'feature-voting::layouts.component' : config('feature-voting.views.layout'))

@section(config('feature-voting.views.section'))
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-semibold">Feature Requests</h1>
                <p class="text-sm text-zinc-500 dark:text-zinc-400">Suggest improvements and vote on ideas.</p>
            </div>
        </div>

        @if (session('status'))
            <div class="rounded-md bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-2 text-sm dark:bg-emerald-900/30 dark:border-emerald-800 dark:text-emerald-200">
                {{ session('status') }}
            </div>
        @endif

        <x-feature-voting::submit-form />

        <div class="flex items-center gap-2">
            <a href="{{ route('feature-voting.index', ['sort' => 'top']) }}"
               class="text-sm px-3 py-1.5 rounded-md border {{ $sort === 'top' ? 'bg-emerald-600 text-white border-emerald-600' : 'border-zinc-200 dark:border-zinc-700' }}">Top</a>
            <a href="{{ route('feature-voting.index', ['sort' => 'new']) }}"
               class="text-sm px-3 py-1.5 rounded-md border {{ $sort === 'new' ? 'bg-emerald-600 text-white border-emerald-600' : 'border-zinc-200 dark:border-zinc-700' }}">New</a>
        </div>

        <div class="space-y-3">
            @forelse ($featureRequests as $featureRequest)
                <x-feature-voting::request-card :request="$featureRequest" />
            @empty
                <div class="rounded-md border border-dashed border-zinc-300 dark:border-zinc-700 p-8 text-center text-sm text-zinc-500">
                    No feature requests yet. Be the first to suggest one!
                </div>
            @endforelse
        </div>

        <div>{{ $featureRequests->links() }}</div>
    </div>
@endsection
