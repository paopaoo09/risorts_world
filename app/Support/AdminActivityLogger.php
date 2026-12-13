<?php

namespace App\Support;

use App\Models\Log;
use LogicException;

class AdminActivityLogger
{
    public static function record(string $action): void
    {
        $userId = auth()->id();

        if (! $userId) {
            throw new LogicException('An authenticated admin is required to record an activity log.');
        }

        Log::create([
            'user_id' => $userId,
            'action' => $action,
        ]);
    }
}
