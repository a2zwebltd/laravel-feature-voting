<?php

namespace A2ZWeb\FeatureVoting\Tests;

use A2ZWeb\FeatureVoting\Traits\HasFeatureVoting;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFeatureVoting, Notifiable;

    protected $guarded = [];

    protected $hidden = ['password'];
}
