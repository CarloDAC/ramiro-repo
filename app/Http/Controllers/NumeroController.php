<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Sleep;
use Illuminate\Support\Facades\Http;
use App\Http\Requests\NumRequest;
use App\Models\NumeroModel as registros;
 use Illuminate\Support\Facades\DB;

class NumeroController extends Controller
{
    public function index()
    {
        return view('welcome');
    }

   public function store(NumRequest $request){

        $numeroRecibido = $request->numero;
        
        if (registros::where('numero', $numeroRecibido)->exists()) {
            return response()->json(["status" => "ya procesado", "numero" => $numeroRecibido], 200);
        }
        
        
        $registro = registros::create($request->validated());
        $datos = ['numero' => $registro->numero + 1]; 
        Sleep::for(rand(1, 5))->seconds();
        
       Http::post('https://irmgard-nonvinous-unsolidly.ngrok-free.dev/api/numero', $datos)->withAddedHeader('Accept', 'application/json');
        
        return response()->json(["status" => "ok", "data" => $registro], 200);
    }

}
