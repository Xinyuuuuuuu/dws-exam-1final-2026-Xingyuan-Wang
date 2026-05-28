<?php

namespace App\Http\Controllers;

use App\Models\Championship;
use App\Http\Controllers\Controller;
use App\Models\Song;
use App\Models\Team;
use Illuminate\Http\Request;

class ChampionshipController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $nombre = $request->input('nombre','');
        $sport= $request->input('sport', '');
        $ciudad = $request->input('ciudad', '');

       $query = Championship::with(['teams']);


        if ($nombre != '') {
            $query->where('name', 'like', '%' . $nombre . '%');
        }
        if ($sport != '') {
            $query->where('sport', 'like', '%' . $sport . '%');
        }
        if ($ciudad != '') {
            $query->where('city', 'like', '%' . $ciudad . '%');
        }

        $championships=$query->get();

        $availableSports = Championship::select('sport')->distinct()->pluck('sport')->toArray();

        return view('championships.index', compact('championships', 'nombre', 'ciudad','sport','availableSports'));
    }

    public function create()
    {
        $teams = Team::all();
        return view('championships.create', compact('teams'));
    }

    //store con PIVOT NO ARRAY
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:150',
            'sport' => 'required|string|max:80',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'city' => 'required|string|max:100',

        ]);

        Championship::create([
            'name' => $request->input('name'),
            'sport' => $request->input('sport'),
            'start_date' => $request->input('start_date'),
            'end_date' => $request->input('end_date'),
            'city' => $request->input('city'),
        ]);

       

        return redirect('/')->with('success', 'Campeonato creado correctamente.');
        
    }

    public function delete ($id){
        $championship=Championship::find($id);

        if (!$championship) {
            return redirect('/championships')->with('error', 'No existe este cameonato');;
        }
        
        $championship->delete();

        return redirect ('/')->with('success','"'.$championship->name. '" ha sido borrado correctamente');
    }

    public function show($id)
    {
        $championship = Championship::with('teams')->find($id);

        if (!$championship) {
            return redirect('/championships')->with('error', 'Campeonato no encontrado.');
        }

        $totalTeams = $championship->teams->count();
        return view('championships.show', compact('championship', 'totalTeams'));
    }

    public function estadisticas (){
        $championships=Championship::with('teams')->get();

        $teams = Team::all(); //checkbox

        //$best=$championships->team->championships()->wherePivot('position', 1)->get();

        return view('championships.estadisticas', compact('championships', 'teams',));
    }
}
