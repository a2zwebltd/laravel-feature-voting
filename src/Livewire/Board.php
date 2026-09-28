<?php

namespace A2ZWeb\FeatureVoting\Livewire;

use A2ZWeb\FeatureVoting\Http\Requests\StoreFeatureRequestRequest;
use A2ZWeb\FeatureVoting\Models\FeatureRequest;
use A2ZWeb\FeatureVoting\Services\FeatureVotingService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class Board extends Component
{
    use WithPagination;

    #[Url(as: 'sort')]
    public string $sort = 'top';

    public string $title = '';

    public string $description = '';

    public function rules(): array
    {
        return (new StoreFeatureRequestRequest)->rules();
    }

    public function setSort(string $sort): void
    {
        $this->sort = in_array($sort, ['top', 'new'], true) ? $sort : 'top';
        $this->resetPage();
    }

    public function submit(): void
    {
        $this->validate();

        $featureRequest = app(FeatureVotingService::class)->submit(
            Auth::user(),
            $this->title,
            $this->description,
        );

        $this->reset(['title', 'description']);
        $this->resetPage();
        session()->flash('status', $featureRequest->isPendingApproval()
            ? __('Thanks! Your request is waiting for approval. Only you can see it until an admin approves it.')
            : __('Feature request submitted.'));
    }

    public function render()
    {
        $query = FeatureRequest::query()->visibleTo(Auth::user());
        $query = $this->sort === 'new' ? $query->newest() : $query->top();
        $perPage = config('feature-voting.pagination.per_page', 15);

        return view('feature-voting::livewire.board', [
            'featureRequests' => $query->paginate($perPage),
        ]);
    }
}
