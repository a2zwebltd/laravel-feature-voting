<?php

use A2ZWeb\FeatureVoting\Tests\LivewireTestCase;
use A2ZWeb\FeatureVoting\Tests\TestCase;

pest()->extend(TestCase::class)->in('Feature');

pest()->extend(LivewireTestCase::class)->in('Livewire');
