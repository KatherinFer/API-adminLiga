<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    //Relacion Uno a Muchos con Goal
    public function goals(){
        return $this->hasMany('App\Models\Goal');
    }
    //Relacion de Muchos a Muchos con Team
    public function teams(){
        return $this->belongsToMany('App\Models\Team', 'team_games');
    }
}
