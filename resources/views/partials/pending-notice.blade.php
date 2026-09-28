{{-- Moderation marker for a request that is not public yet. Renders nothing for published requests. --}}
@if ($featureRequest->isPendingApproval())
    <span data-fv-pending class="inline-flex items-center gap-1 rounded-full border border-amber-300 bg-amber-50 px-2.5 py-0.5 text-xs font-medium text-amber-800 dark:border-amber-800 dark:bg-amber-900/30 dark:text-amber-200">
        {{ $featureRequest->isOwnedBy(auth()->user()) ? __('Waiting for approval — only you can see it') : __('Waiting for approval') }}
    </span>
@endif
