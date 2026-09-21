<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class ActivityBulkLogger
{
    protected static $buffer = [];

    public static function add(
        string $action,
        string $subjectType,
        int $subjectId,
        ?int $userId = null,
        ?array $oldValues = null,
        ?array $newValues = null,
        string $desc
    ): void {
        self::$buffer[] = [
            'user_id'      => $userId,
            'action'       => $action,
            'subject_type' => $subjectType,
            'subject_id'   => $subjectId,
            'old_values'   => $oldValues ? json_encode($oldValues) : null,
            'new_values'   => $newValues ? json_encode($newValues) : null,
            'description'  => $desc,
            'created_at'   => now(),
        ];
    }

    public static function flush(): void
    {
        if (empty(self::$buffer)) {
            return;
        }

        DB::table('activity_logs')->insert(self::$buffer);
        self::$buffer = [];
    }

    public static function getBuffer(): array
    {
        return self::$buffer;
    }

    public static function clear(): void
    {
        self::$buffer = [];
    }
}
