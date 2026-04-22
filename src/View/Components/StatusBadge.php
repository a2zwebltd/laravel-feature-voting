<?php

namespace A2ZWeb\FeatureVoting\View\Components;

use A2ZWeb\FeatureVoting\Enums\FeatureRequestStatus;
use Illuminate\View\Component;
use Illuminate\View\View;

class StatusBadge extends Component
{
    public FeatureRequestStatus $status;

    public function __construct(FeatureRequestStatus|string $status)
    {
        $this->status = $status instanceof FeatureRequestStatus
            ? $status
            : FeatureRequestStatus::from($status);
    }

    public function render(): View
    {
        return view('feature-voting::components.status-badge', [
            'status' => $this->status,
            'label' => $this->status->label(),
            'color' => $this->status->color(),
        ]);
    }
}
