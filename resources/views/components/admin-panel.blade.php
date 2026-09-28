<div class="rounded-lg border border-dashed border-emerald-300 dark:border-emerald-800 bg-emerald-50/50 dark:bg-emerald-900/10 p-4 space-y-4">
    <div class="text-xs font-semibold uppercase tracking-wide text-emerald-700 dark:text-emerald-300">{{ __('Admin controls') }}</div>

    @if ($featureRequest->isPendingApproval())
        <div class="flex flex-wrap items-center justify-between gap-3 rounded-md border border-amber-300 bg-amber-50 px-3 py-2 dark:border-amber-800 dark:bg-amber-900/30">
            <p class="text-sm text-amber-800 dark:text-amber-200">{{ __('Waiting for approval. Only the author and admins can see this request.') }}</p>
            <form method="POST" action="{{ route('feature-voting.admin.publish', $featureRequest) }}">
                @csrf
                <button type="submit" class="inline-flex items-center rounded-md bg-emerald-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-emerald-700">
                    {{ __('Approve') }}
                </button>
            </form>
        </div>
    @endif

    <form method="POST" action="{{ route('feature-voting.admin.update', $featureRequest) }}" class="space-y-3">
        @csrf
        @method('PATCH')
        <div>
            <label for="fv-status" class="block text-sm font-medium">{{ __('Status') }}</label>
            <select id="fv-status" name="status"
                class="mt-1 block w-full rounded-md border border-zinc-300 dark:border-zinc-600 bg-white dark:bg-zinc-900 px-3 py-2 text-sm">
                @foreach ($statuses as $value => $label)
                    <option value="{{ $value }}" @selected($featureRequest->status->value === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="fv-admin-response" class="block text-sm font-medium">{{ __('Admin response (optional — shown publicly)') }}</label>
            <textarea id="fv-admin-response" name="admin_response" rows="3"
                class="mt-1 block w-full rounded-md border border-zinc-300 dark:border-zinc-600 bg-white dark:bg-zinc-900 px-3 py-2 text-sm">{{ old('admin_response', $featureRequest->admin_response) }}</textarea>
        </div>
        <div class="flex justify-end gap-2">
            <button type="submit" class="inline-flex items-center rounded-md bg-emerald-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-emerald-700">
                {{ __('Update') }}
            </button>
        </div>
    </form>

    <form method="POST" action="{{ route('feature-voting.admin.destroy', $featureRequest) }}"
          onsubmit="return confirm(@js(__('Delete this request? This cannot be undone.')))" class="flex justify-end">
        @csrf
        @method('DELETE')
        <button type="submit" class="text-sm text-red-600 hover:underline">{{ __('Delete request') }}</button>
    </form>
</div>
