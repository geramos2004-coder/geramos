<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\IngredienteController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\CajeroController;
use App\Http\Controllers\OrdenesController;
use App\Http\Controllers\PagoController;
use App\Http\Controllers\PedidosController;
use App\Http\Controllers\ReporteController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::middleware(['auth'])->group(function () {

    Route::get('/mesero', function () {
        return view('mesero');
    })->name('mesero');

    Route::get('/cajero', function () {
        return view('cajero');
    })->name('cajero');
});


Route::get('/categoria', [CategoriaController::class, 'index'])->name('categoria.index');
Route::post('/categoria', [CategoriaController::class, 'store'])->name('categoria.store');
Route::get('/categoria/{id}/edit', [CategoriaController::class, 'edit'])->name('categoria.edit');
Route::put('/categoria/{id}', [CategoriaController::class, 'update'])->name('categoria.update');
Route::delete('/categoria/{id}', [CategoriaController::class, 'destroy'])->name('categoria.destroy');

Route::get('/ingrediente', [IngredienteController::class, 'index'])->name('ingrediente.index');
Route::post('/ingrediente', [IngredienteController::class, 'store'])->name('ingrediente.store');
Route::delete('/ingrediente/{id}', [IngredienteController::class, 'destroy'])->name('ingrediente.destroy');

Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');
Route::post('/menu', [MenuController::class, 'store'])->name('menu.store');
Route::delete('/menu/{id}', [MenuController::class, 'destroy'])->name('menu.destroy');


Route::get('/ordenes', [OrdenesController::class, 'crear'])->name('ordenes.crear');
Route::post('/ordenes/agregar-detalle', [OrdenesController::class, 'agregarDetalle'])->name('ordenes.agregarDetalle');
Route::post('/ordenes/registrar', [OrdenesController::class, 'registrar'])->name('ordenes.registrar');

Route::get('/ordenes', [OrdenesController::class, 'index'])->name('ordenes.index');
Route::post('/ordenes/agregar', [OrdenesController::class, 'agregar'])->name('ordenes.agregar');
Route::post('/ordenes/registrar', [OrdenesController::class, 'registrar'])->name('ordenes.registrar');


Route::get('/pago/{id}', [PagoController::class, 'mostrar'])->name('pago.mostrar');
Route::post('/pago/{id}', [PagoController::class, 'pagar'])->name('pago.pagar');

Route::get('/orden/{id}/pago', [PagoController::class, 'show'])->name('pago.form');
Route::post('/orden/{id}/pago', [PagoController::class, 'pagar'])->name('pago.confirmar');


Route::get('/ordenes', [OrdenesController::class, 'index'])->name('ordenes.index');
Route::post('/ordenes/agregar', [OrdenesController::class, 'agregarTemporal'])->name('ordenes.agregar');
Route::post('/ordenes/registrar', [OrdenesController::class, 'registrar'])->name('ordenes.registrar');

Route::get('/pago/{id}', [PagoController::class, 'formulario'])->name('pago.formulario');
Route::post('/pago/realizar', [PagoController::class, 'realizarPago'])->name('pago.realizar');

Route::get('/pago/{id}', [PagoController::class, 'show'])->name('pago.show');

Route::get('/cajero', [OrdenesController::class, 'index'])->name('cajero');

Route::post('/ordenes/agregar', [OrdenesController::class, 'agregar'])->name('ordenes.agregar');

Route::post('/pago/{id}', [PagoController::class, 'confirmar'])->name('pago.confirmar');


Route::post('/pago/{id}', [PagoController::class, 'pagar'])->name('pago.confirmar');

Route::get('/mesero', [PedidosController::class, 'index'])->name('mesero.index');
Route::post('/mesero/{id}/estado', [PedidosController::class, 'actualizarEstado'])->name('pedidos.actualizarEstado');

Route::get('/mesero', [PedidosController::class, 'index'])->name('mesero');

Route::get('/ingrediente/{id}/edit', [IngredienteController::class, 'edit'])->name('ingrediente.edit');
Route::put('/ingrediente/{id}', [IngredienteController::class, 'update'])->name('ingrediente.update');

Route::get('/menu/{id}/edit', [MenuController::class, 'edit'])->name('menu.edit');
Route::put('/menu/{id}', [MenuController::class, 'update'])->name('menu.update');

Route::get('/ordenes/{detalle}/editar', [OrdenesController::class, 'editarDetalle'])->name('ordenes.editarDetalle');
Route::put('/ordenes/{detalle}', [OrdenesController::class, 'actualizarDetalle'])->name('ordenes.actualizarDetalle');
Route::delete('/ordenes/{detalle}', [OrdenesController::class, 'eliminarDetalle'])->name('ordenes.eliminarDetalle');













