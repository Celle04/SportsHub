<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// app/Models/Participant.php
class Participant extends Model
{
    protected $fillable = [
        'name',
        'club',
        'year_section',
        'joined',
        'avatar'
    ];
}

