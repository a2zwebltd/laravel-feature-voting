<?php

namespace A2ZWeb\FeatureVoting\View\Components;

use A2ZWeb\FeatureVoting\Models\FeatureRequest;
use Illuminate\View\Component;
use Illuminate\View\View;

class RequestCard extends Component
{
    public function __construct(public FeatureRequest $request) {}

    public function render(): View
    {
        return view('feature-voting::components.request-card', [
            'featureRequest' => $this->request,
        ]);
    }
}
