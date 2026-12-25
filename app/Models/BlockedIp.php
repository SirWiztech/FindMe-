<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['ip', 'country', 'region', 'city', 'isp', 'reason', 'attempts', 'blocked_at', 'last_attempt_at'])]
class BlockedIp extends Model
{
    protected function casts(): array
    {
        return [
            'attempts' => 'integer',
            'blocked_at' => 'datetime',
            'last_attempt_at' => 'datetime',
        ];
    }
}
