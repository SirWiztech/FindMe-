<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'whatsapp_group_url'])]
class City extends Model
{
    public $timestamps = false;

    public function files()
    {
        return $this->hasMany(ContactFile::class);
    }

    public function currentFile()
    {
        return $this->hasOne(ContactFile::class)->ofMany('number', 'max');
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [];
    }
}
