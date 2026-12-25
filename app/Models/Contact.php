<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['contact_file_id', 'business_name', 'email', 'phone', 'consented_at', 'privacy_policy_version', 'terms_version', 'privacy_policy_accepted_at', 'terms_accepted_at'])]
class Contact extends Model
{
    public function file()
    {
        return $this->belongsTo(ContactFile::class, 'contact_file_id');
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'contact_file_id' => 'integer',
            'consented_at' => 'datetime',
            'privacy_policy_accepted_at' => 'datetime',
            'terms_accepted_at' => 'datetime',
        ];
    }
}
