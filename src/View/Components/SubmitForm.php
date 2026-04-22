<?php

namespace A2ZWeb\FeatureVoting\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class SubmitForm extends Component
{
    public function render(): View
    {
        return view('feature-voting::components.submit-form');
    }
}
