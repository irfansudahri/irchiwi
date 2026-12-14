<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'title',
    'slug',
    'category',
    'client_name',
    'summary',
    'description',
    'tech_stack',
    'year',
    'live_url',
    'is_featured',
])]
class Project extends Model
{
    protected function casts(): array
    {
        return [
            'tech_stack' => 'array',
            'year' => 'integer',
            'is_featured' => 'boolean',
        ];
    }
}
