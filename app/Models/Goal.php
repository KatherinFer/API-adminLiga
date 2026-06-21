<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Goal extends Model
{
    //Relacion Uno a Muchos (inversa) con Game
    public function game(){
        return $this->belongsTo('App\Models\Game');
    }

    //Relacion Uno a Muchos (inversa) con Player
    public function player(){
        return $this->belongsTo('App\Models\Player');
    }
}
