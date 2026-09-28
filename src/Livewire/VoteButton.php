<?php

namespace A2ZWeb\FeatureVoting\Livewire;

use A2ZWeb\FeatureVoting\Models\FeatureRequest;
use A2ZWeb\FeatureVoting\Services\FeatureVotingService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Locked;
use Livewire\Component;

class VoteButton extends Component
{
    #[Locked]
    public int $featureRequestId;

    public int $votes;

    public bool $hasVoted = false;

    /**
     * Display only; toggle() authorizes again on the server.
     */
    #[Locked]
    public bool $canVote = false;

    public function mount(FeatureRequest $request): void
    {
        $this->featureRequestId = $request->id;
        $this->votes = $request->votes_count;

        if ($user = Auth::user()) {
            $this->canVote = $user->can('vote', $request);
            $this->hasVoted = app(FeatureVotingService::class)->userHasVoted($user, $request);
        }
    }

    public function toggle(): void
    {
        $user = Auth::user();

        if (! $user) {
            return;
        }

        $request = FeatureRequest::findOrFail($this->featureRequestId);

        abort_unless($request->isVisibleTo($user), 404);
        abort_unless($user->can('vote', $request), 403);

        $voted = app(FeatureVotingService::class)->toggleVote($user, $request);

        $this->hasVoted = $voted;
        $this->votes = $request->fresh()->votes_count;

        $this->dispatch('feature-voting.voted', featureRequestId: $this->featureRequestId, voted: $voted);
    }

    public function render()
    {
        return view('feature-voting::livewire.vote-button');
    }
}
