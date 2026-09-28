<?php

namespace A2ZWeb\FeatureVoting\Enums;

enum FeatureRequestStatus: string
{
    case UnderReview = 'under_review';
    case Planned = 'planned';
    case InProgress = 'in_progress';
    case Completed = 'completed';
    case Declined = 'declined';

    /**
     * Translated through the host's lang/*.json (key = the English label).
     */
    public function label(): string
    {
        return match ($this) {
            self::UnderReview => __('Under Review'),
            self::Planned => __('Planned'),
            self::InProgress => __('In Progress'),
            self::Completed => __('Completed'),
            self::Declined => __('Declined'),
        };
    }

    /**
     * Tailwind color token. Consumers map it onto their component library
     * (e.g. <flux:badge color="{color}">, or bg-{color}-100 text-{color}-700).
     */
    public function color(): string
    {
        return match ($this) {
            self::UnderReview => 'zinc',
            self::Planned => 'blue',
            self::InProgress => 'amber',
            self::Completed => 'emerald',
            self::Declined => 'red',
        };
    }

    public function isOpen(): bool
    {
        return in_array($this, [self::UnderReview, self::Planned, self::InProgress], true);
    }

    /**
     * @return array<string, string> value => label
     */
    public static function options(): array
    {
        $options = [];
        foreach (self::cases() as $case) {
            $options[$case->value] = $case->label();
        }

        return $options;
    }
}
