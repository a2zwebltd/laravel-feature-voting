<?php

namespace A2ZWeb\FeatureVoting\View\Components;

use A2ZWeb\FeatureVoting\Models\FeatureRequest;
use Illuminate\View\Component;
use Illuminate\View\View;

class Comments extends Component
{
    public function __construct(public FeatureRequest $request) {}

    public function render(): View
    {
        return view('feature-voting::components.comments', [
            'featureRequest' => $this->request,
            'comments' => $this->request->comments()->with('user')->oldest()->get(),
        ]);
    }
}
