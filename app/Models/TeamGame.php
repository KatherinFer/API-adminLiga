<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeamGame extends Model
{
    //Relacion de Muchos a Muchos con Team
    public function team(){
        return $this->belongsTo('App\Models\Team');
    }
    //Relacion de Muchos a Muchos con Game
    public function game(){
        return $this->belongsTo('App\Models\Game');
    }
}
