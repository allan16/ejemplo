<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TemperaturaController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


//se agrega la ruta a la que se puede acceder
Route::get('/temperatura/{ciudad?}', [TemperaturaController::class, 'show']);

?>
