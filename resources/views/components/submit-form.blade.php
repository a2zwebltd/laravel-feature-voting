<details class="rounded-lg border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-800">
    <summary class="cursor-pointer select-none px-4 py-3 text-sm font-medium flex items-center gap-2">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-emerald-600" viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd"/>
        </svg>
        {{ __('Suggest a feature') }}
    </summary>
    <form method="POST" action="{{ route('feature-voting.store') }}" class="border-t border-zinc-200 dark:border-zinc-700 p-4 space-y-3">
        @csrf
        <div>
            <label for="fv-title" class="block text-sm font-medium">{{ __('Title') }}</label>
            <input type="text" id="fv-title" name="title" required maxlength="160"
                class="mt-1 block w-full rounded-md border border-zinc-300 dark:border-zinc-600 bg-white dark:bg-zinc-900 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500"
                value="{{ old('title') }}">
            @error('title') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="fv-description" class="block text-sm font-medium">{{ __('Description') }}</label>
            <textarea id="fv-description" name="description" rows="4" required
                class="mt-1 block w-full rounded-md border border-zinc-300 dark:border-zinc-600 bg-white dark:bg-zinc-900 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">{{ old('description') }}</textarea>
            @error('description') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
        <div class="flex justify-end">
            <button type="submit" class="inline-flex items-center rounded-md bg-emerald-600 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-700">
                {{ __('Submit') }}
            </button>
        </div>
        @if (\A2ZWeb\FeatureVoting\Models\FeatureRequest::moderationEnabled())
            <p class="text-xs text-zinc-500">{{ __('An admin reviews every request before it goes public. Until then only you can see it.') }}</p>
        @endif
    </form>
</details>
