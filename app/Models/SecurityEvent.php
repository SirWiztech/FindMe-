<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['ip', 'country', 'region', 'city', 'isp', 'device', 'user_agent', 'host', 'method', 'path', 'query', 'attack_type', 'status_code', 'created_at'])]
class SecurityEvent extends Model
{
    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'status_code' => 'integer',
            'created_at' => 'datetime',
        ];
    }
}
