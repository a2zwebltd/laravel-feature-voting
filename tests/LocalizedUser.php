<?php

namespace A2ZWeb\FeatureVoting\Tests;

use Illuminate\Contracts\Translation\HasLocalePreference;

/**
 * A user whose mail goes out in Polish, like a host's User with a `locale` column.
 */
class LocalizedUser extends User implements HasLocalePreference
{
    protected $table = 'users';

    public function preferredLocale(): string
    {
        return 'pl';
    }
}
