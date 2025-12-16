<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Athlete extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'position',
        'section',
        'team_id',
    ];

    // An athlete belongs to a team
    public function team()
    {
        return $this->belongsTo(Team::class);
    }
}
