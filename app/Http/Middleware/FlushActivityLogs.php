<?php

namespace App\Http\Middleware;

use App\Services\ActivityBulkLogger;
use App\Jobs\BulkLogActivityJob;
use Closure;

class FlushActivityLogs
{
    public function handle($request, Closure $next)
    {
        $response = $next($request);

        $logs = ActivityBulkLogger::getBuffer();

        if (!empty($logs)) {
            BulkLogActivityJob::dispatch($logs);
            ActivityBulkLogger::clear();
        }

        return $response;
    }
}
