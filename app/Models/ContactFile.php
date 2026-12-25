<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['city_id', 'number', 'target_count', 'released_at', 'released_by'])]
class ContactFile extends Model
{
    public const DEFAULT_TARGET = 1000;

    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function contacts()
    {
        return $this->hasMany(Contact::class);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'city_id' => 'integer',
            'number' => 'integer',
            'target_count' => 'integer',
            'released_at' => 'datetime',
            'released_by' => 'integer',
        ];
    }
}
