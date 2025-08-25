<?php

namespace App\Models;

/*use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;*/
use MongoDB\Laravel\Eloquent\Model;
//as Eloquent;

class TemperaturaModel extends Model
{
	//se declaran los datos que se pueden llenar en la tabla
	protected $connection = 'mongodb';

    protected $table = "temperatura";
	protected $primaryKey = ['fecha', "ciudad"];
	public $timestamps = false;
	 public $incrementing = false;
	 
	 protected $fillable = [
        'fecha',
        'ciudad',
        'temperatura',
		"latitud",
		"longitud"
    ]; 
	
}
