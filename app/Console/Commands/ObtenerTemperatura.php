<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use App\Models\TemperaturaModel;
use Illuminate\Support\Facades\DB;

class ObtenerTemperatura extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:obtener-temperatura {ciudad}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Obtiene la temperatura de Monterrey o San Pedro';

    /**
     * Execute the console command.
     */
    public function handle()
    {
		
        $ciudad = $this->argument('ciudad');
		$ciudades = array();
		$ciudades["Monterrey"] = array("lat" => 25.6754217, "lng" => -100.3898612);
		$ciudades["Tampico"] = array("lat" => 22.2831098, "lng" => -97.866722);
	
		if(isset($ciudades[$ciudad]) == FALSE)
		{
			$this->info("No se encontro la ciudad escrita");
			return Command::FAILURE;      
		}
		
		$latitud = $ciudades[$ciudad]["lat"];
		$longitud = $ciudades[$ciudad]["lng"];
		
		$endpoint = "https://api.open-meteo.com/v1/forecast?latitude={$latitud}&longitude={$longitud}&current=temperature_2m,wind_speed_10m&hourly=temperature_2m,relative_humidity_2m,wind_speed_10m";

		$response = Http::get($endpoint);

		if ($response->failed()) {
		    $this->info("Hubo un error");
			return Command::FAILURE;         
		} else {
			$data = json_decode($response, true);
			$temperatura = $data["current"]["temperature_2m"];
			$fecha = date("Y-m-d H:i:00");

			$lecturas = \DB::table('temperatura')->where("ciudad", $ciudad)->where("temperatura", $temperatura)->where("fecha", $fecha)->get();
			
			if(count($lecturas) == 0)
			{
				$model_tbl = new TemperaturaModel();
				$model_tbl->fecha = $fecha;
				$model_tbl->ciudad = $ciudad;
				$model_tbl->temperatura = $temperatura;
				$model_tbl->latitud = $latitud;
				$model_tbl->longitud = $longitud;
				$result_tbl = $model_tbl->save();
							
				$this->info("La temperatura en la ciudad de {$ciudad} es de {$temperatura}°C");
				 return Command::SUCCESS;  
			}
			else {
				$this->info("Ya habia un registro para la fecha {$fecha}");
				$this->info("La temperatura en la ciudad de {$ciudad} es de {$temperatura}°C");
				return Command::FAILURE;  
			}
		}		
    }
}
