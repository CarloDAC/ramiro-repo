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

    public function store(NumRequest $request)
    {
DB::transaction(function () use ($request) {
    $ultimo = registros::lockForUpdate()->latest('id')->first();
    $numero = $ultimo ? $ultimo->numero + 1 : 1;

    $registro = registros::create([
        'numero' => $numero
    ]);

    Http::post('https://transorbital-crowingly-brittney.ngrok-free.dev/api/papa', [
        'numero' => $registro->numero
    ]);
});

        return response()->json(['message' => 'Número registrado y enviado con éxito.']);
    }

}
