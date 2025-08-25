<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Http\Request;

class TemperaturaController extends Controller
{
    public function show(string $ciudad)
    {
		//se manda llamar el comando personalizado que guarda la temperatura
		//de la ciudad que se escribe
		//solo acepta 2 ciudades: Monterrey o Tampico
		$respuesta = Artisan::call('app:obtener-temperatura '.$ciudad);

		//regresa el ultimo registro de la ciudad de la base de datos
        $lectura = \DB::table('temperatura')->orderBy("fecha", "desc")->first();
		
		//Imprime la respuesta de la base de datos
		return response()->json($lectura);
    }
}
