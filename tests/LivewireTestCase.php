<?php

namespace A2ZWeb\FeatureVoting\Tests;

use A2ZWeb\FeatureVoting\ServiceProvider;
use Livewire\LivewireServiceProvider;

abstract class LivewireTestCase extends TestCase
{
    protected function getPackageProviders($app): array
    {
        return [
            LivewireServiceProvider::class,
            ServiceProvider::class,
        ];
    }
}
