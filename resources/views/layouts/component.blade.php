{{-- Bridges the @extends-based pages into a component layout (config: feature-voting.views.component). --}}
<x-dynamic-component :component="config('feature-voting.views.component')">
    @yield(config('feature-voting.views.section', 'content'))
</x-dynamic-component>
