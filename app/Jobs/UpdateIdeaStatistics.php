<?php

namespace App\Jobs;

use App\Models\Idea;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class UpdateIdeaStatistics implements ShouldQueue
{
    use Queueable;

    public function handle(): void
    {
        Log::info('Total ideas: ' . Idea::count());
    }
}