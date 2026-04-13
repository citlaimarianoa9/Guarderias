<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AbonoController;
use App\Http\Controllers\AlergiaController;
use App\Http\Controllers\BajaNinioController;
use App\Http\Controllers\CentroController;
use App\Http\Controllers\FamiliarController;
use App\Http\Controllers\IngredienteController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\NinioController;
use App\Http\Controllers\ParentezcoController;
use App\Http\Controllers\PersonaController;
use App\Http\Controllers\PlatoController;
use App\Http\Controllers\RegistroComidaController;
use App\Http\Controllers\RegistroCuentaController;

Route::get('/', function () {
    return view('home');
});
//abonos
Route::resource("abonos",AbonoController::class);
Auth::routes();
//alergia
Route::resource("alergias",AlergiaController::class);
Auth::routes();
//bajaninio
Route::resource("baja_ninios",BajaNinioController::class);
Route::resource("centros",CentroController::class);
//fam
Route::resource("familiares",FamiliarController::class);
Route::resource("ingredientes",IngredienteController::class);
Auth::routes();
//menu
Route::resource("menus",MenuController::class);
Auth::routes();
//ninio
Route::resource("ninios",NinioController::class);
//parentezco
Route::resource("parentezcos",ParentezcoController::class);
Auth::routes();
//persona
Route::resource("personas",PersonaController::class);
//platos
Route::resource("platos",PlatoController::class);
Auth::routes();
//regcomida
Route::resource("registro_comidas",RegistroComidaController::class);
Auth::routes();
//regcuenta
Route::resource("registro_cuentas",RegistroCuentaController::class);
Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');