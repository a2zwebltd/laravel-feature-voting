<?php

namespace A2ZWeb\FeatureVoting\Http\Controllers;

use A2ZWeb\FeatureVoting\Http\Requests\StoreCommentRequest;
use A2ZWeb\FeatureVoting\Http\Requests\StoreFeatureRequestRequest;
use A2ZWeb\FeatureVoting\Models\FeatureRequest;
use A2ZWeb\FeatureVoting\Models\FeatureRequestVote;
use A2ZWeb\FeatureVoting\Services\FeatureVotingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\View\View;

class FeatureRequestController extends Controller
{
    public function __construct(private FeatureVotingService $service) {}

    public function index(Request $request): View
    {
        $sort = $request->query('sort', 'top');
        $perPage = config('feature-voting.pagination.per_page', 15);

        $query = FeatureRequest::query()->visibleTo($request->user());
        $query = $sort === 'new' ? $query->newest() : $query->top();

        $requests = $query->paginate($perPage)->withQueryString();

        $userVotes = [];
        if ($user = $request->user()) {
            $userVotes = FeatureRequestVote::query()
                ->where('user_id', $user->getAuthIdentifier())
                ->whereIn('feature_request_id', $requests->pluck('id'))
                ->pluck('feature_request_id')
                ->all();
        }

        return view('feature-voting::index', [
            'featureRequests' => $requests,
            'sort' => $sort,
            'userVotes' => $userVotes,
        ]);
    }

    public function show(Request $request, FeatureRequest $featureRequest): View
    {
        $this->ensureVisible($request, $featureRequest);

        $hasVoted = $this->service->userHasVoted($request->user(), $featureRequest);

        return view('feature-voting::show', [
            'featureRequest' => $featureRequest,
            'hasVoted' => $hasVoted,
            'comments' => $featureRequest->comments()->with('user')->oldest()->get(),
            'isAdmin' => $this->service->isAdmin($request->user()),
        ]);
    }

    public function store(StoreFeatureRequestRequest $request): RedirectResponse
    {
        $featureRequest = $this->service->submit(
            $request->user(),
            $request->string('title'),
            $request->string('description'),
        );

        return redirect()
            ->route('feature-voting.show', $featureRequest)
            ->with('status', $featureRequest->isPendingApproval()
                ? __('Thanks! Your request is waiting for approval. Only you can see it until an admin approves it.')
                : __('Feature request submitted. Thanks!'));
    }

    public function vote(Request $request, FeatureRequest $featureRequest): RedirectResponse
    {
        $this->ensureVisible($request, $featureRequest);
        abort_unless($request->user()->can('vote', $featureRequest), 403);

        $voted = $this->service->toggleVote($request->user(), $featureRequest);

        return back()->with('status', $voted ? __('Vote added.') : __('Vote removed.'));
    }

    public function comment(StoreCommentRequest $request, FeatureRequest $featureRequest): RedirectResponse
    {
        $this->ensureVisible($request, $featureRequest);
        abort_unless($request->user()->can('comment', $featureRequest), 403);

        $this->service->comment(
            $request->user(),
            $featureRequest,
            $request->string('body'),
        );

        return back()->with('status', __('Comment posted.'));
    }

    /**
     * A pending request someone else wrote does not exist as far as this user
     * can tell: 404, not 403, so the slug (and the title in it) leaks nothing.
     */
    private function ensureVisible(Request $request, FeatureRequest $featureRequest): void
    {
        abort_unless($featureRequest->isVisibleTo($request->user()), 404);
    }
}
