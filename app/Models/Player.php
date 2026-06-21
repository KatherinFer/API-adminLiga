<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Player extends Model
{
    //Relacion de Uno a Muchos (inversa) con Team
    public function team(){
        return $this->belongsTo('App\Models\Team');
    }

    //Relacion de Uno a Muchos con Goal
    public function goals(){
        return $this->hasMany('App\Models\Goal');
    }

}
