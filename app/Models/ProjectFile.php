<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

use App\Models\Project;

class ProjectFile extends Model
{
    // zapisywanie informacji o przeslanych plikach
    protected $fillable = [
        'project_id',
        'original_name',
        'file_path',
    ];
    // kazdy plik wie do jakiego projektu nalezy 
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }


}
