<?php

namespace A2ZWeb\FeatureVoting\View\Components;

use A2ZWeb\FeatureVoting\Enums\FeatureRequestStatus;
use A2ZWeb\FeatureVoting\Models\FeatureRequest;
use A2ZWeb\FeatureVoting\Services\FeatureVotingService;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\Component;
use Illuminate\View\View;

class AdminPanel extends Component
{
    public function __construct(public FeatureRequest $request) {}

    public function shouldRender(): bool
    {
        $user = Auth::user();

        return $user !== null && app(FeatureVotingService::class)->isAdmin($user);
    }

    public function render(): View
    {
        return view('feature-voting::components.admin-panel', [
            'featureRequest' => $this->request,
            'statuses' => FeatureRequestStatus::options(),
        ]);
    }
}
