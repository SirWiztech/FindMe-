<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['user_id', 'city_id', 'name', 'category', 'category_id', 'group', 'services', 'address', 'phone', 'photo_path', 'gallery', 'ip_address', 'host_device', 'timezone'])]
class Business extends Model
{
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function categoryRecord()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function reports()
    {
        return $this->hasMany(Report::class);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'user_id' => 'integer',
            'city_id' => 'integer',
            'category_id' => 'integer',
            'gallery' => 'array',
        ];
    }
}
