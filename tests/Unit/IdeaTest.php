<?php

use App\Models\Idea;

it('has a pending state by default', function () {
    $idea = new Idea();

    expect($idea->state)->toBe('pending');
});