@if (session('status'))
    <div class="rounded-md bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-2 text-sm dark:bg-emerald-900/30 dark:border-emerald-800 dark:text-emerald-200">
        {{ session('status') }}
    </div>
@endif
