<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    //Relacion de Uno a Muchos (inversa) con President
    public function president(){
        return $this->belongsTo('App\Models\President');
    }
    //Relacion de Uno a Muchos con Player
    public function players(){
        return $this->hasMany('App\Models\Player');
    }
    //Relacion de Muchos a Muchos con Game (inversa)
    public function games(){
        return $this->belongsToMany('App\Models\Game', 'team_games');
    }
}
