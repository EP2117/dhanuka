<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\DB;

class BulkLogActivityJob implements ShouldQueue
{
    use Dispatchable, Queueable;

    protected $logs;

    public function __construct(array $logs)
    {
        $this->logs = $logs;
    }

    public function handle(): void
    {
        if (empty($this->logs)) {
            return;
        }

        DB::table('activity_logs')->insert($this->logs);
    }
}

