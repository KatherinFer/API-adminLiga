<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Team;
use App\Models\Game;
use App\Models\Player;
use App\Models\President;
use App\Models\Goal;

class ConsultasController extends Controller
{
    // ==== Trae todos los equipos con sus respectivos presidentes. ====

    //public function consulta()
    //{
    //    $teams = Team::with('president')->get();

    //    return $teams;
    //}

    // ==== Trae todos los jugadores con sus goles. ====

    //public function consulta()
    //{
    //    $players = Player::with('goals')->get();

    //    return $players;
    //}

    // ==== Trae todos los juegos con sus respectivos goles y el jugador que anoto cada gol. ====

    //public function consulta()
    //{
    //    $games = Game::with('goals.player')->get();

    //    return $games;
    //}

    // ==== Trae todos los juegos con los equipos que se enfrentaron y los goles marcados y que jugador los anotó. ====

    //public function consulta() 
    //{
    //    $games = Game::with('teams', 'goals.player')->get();
        
    //    return $games;
    //}

    // ==== Trae todos los presidentes con sus equipos, los jugadores de cada equipo, los goles y el partido en el cual se hizo ese gol. ====

    public function consulta() 
    {
        $presidents = President::with('teams.players.goals.game')->get();

        return $presidents;
    }
}
