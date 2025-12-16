<?php

// app/Models/Team.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'sport',
        'description',
        'coach_manager',
        'trainer',
        'contact_number',
        'email',
        'image',
    ];
}

