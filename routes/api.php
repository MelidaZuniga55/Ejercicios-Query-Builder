<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ConsultasController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
// http://localhost:8000/api

// Ruta para probar todas las consultas (incluye inserción automática de datos)
// http://localhost:8000/api/consultas
Route::get('/consultas', [ConsultasController::class, 'probarTodasLasConsultas']);

// Rutas individuales para cada consulta
// http://localhost:8000/api/pedidos-usuario-2
Route::get('/pedidos-usuario-2', [ConsultasController::class, 'pedidosUsuario2']);
// http://localhost:8000/api/pedidos-con-usuarios
Route::get('/pedidos-con-usuarios', [ConsultasController::class, 'pedidosConUsuarios']);
// http://localhost:8000/api/pedidos-rango
Route::get('/pedidos-rango', [ConsultasController::class, 'pedidosRango100a250']);
// http://localhost:8000/api/usuarios-nombre-r
Route::get('/usuarios-nombre-r', [ConsultasController::class, 'usuariosNombreR']);
// http://localhost:8000/api/total-pedidos-usuario-5
Route::get('/total-pedidos-usuario-5', [ConsultasController::class, 'totalPedidosUsuario5']);
// http://localhost:8000/api/pedidos-ordenados
Route::get('/pedidos-ordenados', [ConsultasController::class, 'pedidosConUsuariosOrdenados']);
// http://localhost:8000/api/suma-total
Route::get('/suma-total', [ConsultasController::class, 'sumaTotalPedidos']);
// http://localhost:8000/api/pedido-economico
Route::get('/pedido-economico', [ConsultasController::class, 'pedidoMasEconomico']);
// http://localhost:8000/api/pedidos-agrupados
Route::get('/pedidos-agrupados', [ConsultasController::class, 'pedidosAgrupadosPorUsuario']);