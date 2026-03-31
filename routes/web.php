<?php

use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;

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

Route::middleware('guest')->group(function () {
    Route::controller(LoginController::class)->group(function () {
        Route::get('/', 'index')->name('login');
        Route::post('iniciar_sesion', 'iniciar_sesion')->name('login.iniciar_sesion');
        Route::get('modal_horario', 'modal_horario')->name('login.modal_horario');
        Route::get('modal_fut', 'modal_fut')->name('login.modal_fut');
    });
});

Route::middleware(['auth'])->group(function () {
    Route::controller(LoginController::class)->group(function(){
        Route::get('home', 'home')->name('home');
        Route::get('cerrar_sesion', 'cerrar_sesion')->name('login.cerrar_sesion');
    });
});
