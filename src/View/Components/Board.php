<?php

namespace A2ZWeb\FeatureVoting\View\Components;

use A2ZWeb\FeatureVoting\Models\FeatureRequest;
use Illuminate\View\Component;
use Illuminate\View\View;

class Board extends Component
{
    public function __construct(
        public string $sort = 'top',
        public int $perPage = 15,
    ) {}

    public function render(): View
    {
        $query = FeatureRequest::query();
        $query = $this->sort === 'new' ? $query->newest() : $query->top();

        return view('feature-voting::components.board', [
            'featureRequests' => $query->paginate($this->perPage),
            'sort' => $this->sort,
        ]);
    }
}
