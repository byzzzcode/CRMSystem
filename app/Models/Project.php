<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Dzięki temu Laravel wie, że projekt może mieć wiele plików
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    protected $fillable = [
        'customer_id',
        'name',
        'description',
        'status',
        'deadline',
        'start_date',
        'end_date',
        'priority',
        'budget',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    // pobieranie plikow przypisanych do projektu 
    public function files(): HasMany
    {
        return $this->hasMany(ProjectFile::class);
    }

}