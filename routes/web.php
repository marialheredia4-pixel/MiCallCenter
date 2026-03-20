<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request; // Añadimos esto para manejar los datos del formulario

/*
|--------------------------------------------------------------------------
| Web Routes - PRISMA GLOBAL SERVICES (MODO SIN BASE DE DATOS)
|--------------------------------------------------------------------------
*/

// 1. PANTALLA PRINCIPAL
Route::get('/', function () {
    return view('inicio_prisma');
})->name('ir.inicio');

// 2. SELECCIÓN DE ROL
Route::get('/seleccion', function () {
    return view('seleccion_rol');
})->name('ir.seleccion');

// 3. RUTAS DE LOS LOGINS
Route::get('/login-cliente', function () { return view('login_cliente'); })->name('ir.login_cliente');
Route::get('/login-empleado', function () { return view('login_empleado'); })->name('ir.login_empleado');
Route::get('/login-supervisor', function () { return view('login_supervisor'); })->name('ir.login_supervisor');

// 4. RUTAS DE LOS PANELES (DESTINOS)
Route::get('/dashboard-cliente', function () { 
    return view('dashboard_cliente'); 
})->name('ir.dashboard_cliente');

Route::get('/panel-empleado', function () { 
    return view('panel_empleado'); 
})->name('ir.panel_empleado');

Route::get('/panel-supervisor', function () { 
    return view('panel_supervisor'); 
})->name('ir.supervisor'); 

// 5. RUTAS PARA PROCESAR (SIN BASE DE DATOS)
// He quitado el controlador y ahora los datos solo se reciben y te devuelven con un mensaje de éxito.
Route::post('/guardar-observacion', function (Request $request) {
    // Aquí puedes hacer un return back() para simular que se guardó
    return back()->with('success', 'Observación recibida correctamente (Modo simulación)');
})->name('supervisor.obs.store');

Route::post('/registrar-evaluacion', function (Request $request) {
    return back()->with('success', 'Evaluación registrada con éxito');
})->name('supervisor.eval.store');

Route::post('/guardar-analisis-final', function (Request $request) {
    return back()->with('success', 'Análisis final procesado');
})->name('supervisor.analisis.store');


// 6. RUTA DEL FORMULARIO ADICIONAL
Route::get('/formulario-evaluacion', function () { 
    return view('formulario_evaluacion'); 
})->name('ir.formulario_evaluacion');