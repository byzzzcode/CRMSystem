<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    protected $fillable = [
        'name',
        'vat',
        'email',
        'phone',
        'street',
        'building_number',
        'flat_number',
        'postcode',
        'city',
    ];

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }
}