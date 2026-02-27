<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeamMember extends Model
{
    protected $fillable = [
        'name', 'position', 'bio', 'photo', 'is_active', 'order'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}