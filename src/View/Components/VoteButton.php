<?php

namespace A2ZWeb\FeatureVoting\View\Components;

use A2ZWeb\FeatureVoting\Models\FeatureRequest;
use A2ZWeb\FeatureVoting\Services\FeatureVotingService;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\Component;
use Illuminate\View\View;

class VoteButton extends Component
{
    public function __construct(public FeatureRequest $request) {}

    public function render(): View
    {
        $user = Auth::user();
        $hasVoted = $user ? app(FeatureVotingService::class)->userHasVoted($user, $this->request) : false;

        return view('feature-voting::components.vote-button', [
            'featureRequest' => $this->request,
            'hasVoted' => $hasVoted,
            'canVote' => $user !== null && $user->can('vote', $this->request),
        ]);
    }
}
