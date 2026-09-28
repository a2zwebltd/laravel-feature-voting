<?php

namespace A2ZWeb\FeatureVoting\Livewire;

use A2ZWeb\FeatureVoting\Enums\FeatureRequestStatus;
use A2ZWeb\FeatureVoting\Models\FeatureRequest;
use A2ZWeb\FeatureVoting\Services\FeatureVotingService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Locked;
use Livewire\Component;

class RequestShow extends Component
{
    #[Locked]
    public int $featureRequestId;

    public string $commentBody = '';

    public string $adminStatus = '';

    public string $adminResponse = '';

    public function mount(FeatureRequest $request): void
    {
        $this->featureRequestId = $request->id;
        $this->adminStatus = $request->status->value;
        $this->adminResponse = (string) $request->admin_response;
    }

    public function postComment(): void
    {
        $user = Auth::user();
        $request = $this->featureRequest();

        abort_unless($user && $user->can('comment', $request), 403);

        $this->validate(['commentBody' => ['required', 'string', 'min:1', 'max:5000']]);

        app(FeatureVotingService::class)->comment(
            $user,
            $request,
            $this->commentBody,
        );

        $this->reset('commentBody');
    }

    public function updateStatus(): void
    {
        $user = Auth::user();
        $request = $this->featureRequest();

        abort_unless($user && $user->can('changeStatus', $request), 403);

        $this->validate([
            'adminStatus' => ['required', 'string'],
            'adminResponse' => ['nullable', 'string', 'max:5000'],
        ]);

        app(FeatureVotingService::class)->updateStatus(
            $user,
            $request,
            FeatureRequestStatus::from($this->adminStatus),
            $this->adminResponse ?: null,
        );

        session()->flash('status', __('Status updated.'));
    }

    public function publish(): void
    {
        $user = Auth::user();
        $request = $this->featureRequest();

        abort_unless($user && $user->can('publish', $request), 403);

        app(FeatureVotingService::class)->publish($request);

        session()->flash('status', __('Request approved. Everyone can see it now.'));
    }

    /**
     * 404 for a pending request the current user may not see (moderation).
     */
    private function featureRequest(): FeatureRequest
    {
        $request = FeatureRequest::findOrFail($this->featureRequestId);

        abort_unless($request->isVisibleTo(Auth::user()), 404);

        return $request;
    }

    public function render()
    {
        $request = $this->featureRequest();
        $user = Auth::user();

        return view('feature-voting::livewire.request-show', [
            'featureRequest' => $request,
            'comments' => $request->comments()->with('user')->oldest()->get(),
            'isAdmin' => $user ? app(FeatureVotingService::class)->isAdmin($user) : false,
            'canComment' => $user !== null && $user->can('comment', $request),
            'statuses' => FeatureRequestStatus::options(),
        ]);
    }
}
