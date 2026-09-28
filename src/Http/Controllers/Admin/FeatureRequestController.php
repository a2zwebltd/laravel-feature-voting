<?php

namespace A2ZWeb\FeatureVoting\Http\Controllers\Admin;

use A2ZWeb\FeatureVoting\Enums\FeatureRequestStatus;
use A2ZWeb\FeatureVoting\Http\Requests\UpdateFeatureRequestRequest;
use A2ZWeb\FeatureVoting\Models\FeatureRequest;
use A2ZWeb\FeatureVoting\Services\FeatureVotingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class FeatureRequestController extends Controller
{
    public function __construct(private FeatureVotingService $service) {}

    public function update(UpdateFeatureRequestRequest $request, FeatureRequest $featureRequest): RedirectResponse
    {
        abort_unless($request->user()?->can('changeStatus', $featureRequest), 403);

        $this->service->updateStatus(
            $request->user(),
            $featureRequest,
            FeatureRequestStatus::from($request->string('status')),
            $request->input('admin_response') ?: null,
        );

        return back()->with('status', __('Status updated.'));
    }

    public function publish(Request $request, FeatureRequest $featureRequest): RedirectResponse
    {
        abort_unless($request->user()?->can('publish', $featureRequest), 403);

        $this->service->publish($featureRequest);

        return back()->with('status', __('Request approved. Everyone can see it now.'));
    }

    public function destroy(Request $request, FeatureRequest $featureRequest): RedirectResponse
    {
        abort_unless($request->user()?->can('delete', $featureRequest), 403);

        $featureRequest->delete();

        return redirect()->route('feature-voting.index')->with('status', __('Request removed.'));
    }
}
