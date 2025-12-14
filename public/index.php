<?php
require_once __DIR__ . '/../vendor/autoload.php';

use App\Core\Router;
use App\Controllers\UsuarioController;
use App\Controllers\ClienteController;
use App\Controllers\DistritoController;
use App\Controllers\ModalidadServicioController;
use App\Controllers\ServicioController;
use App\Controllers\HorarioController;
use App\Controllers\TarifaDomicilioController;
use App\Controllers\CitaPagoController;
use App\Controllers\ServicioPagoController;
use App\Controllers\CitaDiagnosticoController;
use App\Controllers\MercadoPagoController;
use App\Controllers\ServicioTecnicoController;

header("Content-Type: application/json; charset=UTF-8");

// CORS
header("Access-Control-Allow-Origin: http://localhost:4200"); //para pasar a producción poner el enlace del dominio de front
header("Access-Control-Allow-Credentials: true");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");

// Manejo de errores (sin romper JSON)
error_reporting(E_ALL & ~E_WARNING & ~E_NOTICE & ~E_DEPRECATED);
ini_set('display_errors', 0);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$router = new Router();

// usuarios:
$router->get('/usuarios/listar', [UsuarioController::class, 'listar']);
$router->get('/usuarios/ver', [UsuarioController::class, 'obtener']);
$router->post('/usuarios/registrar', [UsuarioController::class, 'crear']);
$router->put('/usuarios/actualizar', [UsuarioController::class, 'actualizar']);
$router->delete('/usuarios/eliminar', [UsuarioController::class, 'eliminar']);
$router->get('/usuarios/lista_tecnicos', [UsuarioController::class, 'listarTecnicos']);
$router->post('/usuarios/login', [UsuarioController::class, 'login']);

//clientes
$router->post('/clientes/registrar', [ClienteController::class, 'registrar']);
$router->get('/clientes/ver', [ClienteController::class, 'obtenerCliente']);
$router->get('/clientes/listar', [ClienteController::class, 'listarClientes']);
$router->post('/clientes/login', [ClienteController::class, 'login']);
$router->put('/clientes/actualizar', [ClienteController::class, 'actualizar']);
$router->delete('/clientes/eliminar', [ClienteController::class, 'eliminar']);
$router->get('/clientes/lista_pagos', [ClienteController::class, 'listarPagosClientes']);
$router->get('/clientes/detalles_pago', [ClienteController::class, 'detallesPagos']);
$router->put('/clientes/solicitar_eliminacion', [ClienteController::class, 'solicitarEliminacion']);
$router->post('/clientes/reactivar_cuenta', [ClienteController::class, 'reactivarCuenta']);


//distritos
$router->get('/distritos/listar', [DistritoController::class, 'listar']);
$router->get('/distritos/ver', [DistritoController::class, 'obtener']);

//modalidades de servicio
$router->get('/modalidades/listar', [ModalidadServicioController::class, 'listar']);
$router->get('/modalidades/ver', [ModalidadServicioController::class, 'obtener']);

//servicios
$router->get('/servicios/listar', [ServicioController::class, 'listar']);
$router->get('/servicios/listaInstalacion', [ServicioController::class, 'listarInstalacion']);
$router->get('/servicios/listaReparacion', [ServicioController::class, 'listarReparacion']);
$router->get('/servicios/ver', [ServicioController::class, 'obtener']);

//horarios

$router->get('/horarios/listar', [HorarioController::class, 'listar']);
$router->get('/horarios/ver', [HorarioController::class, 'obtener']);

//tarifas
$router->get('/tarifas/listar', [TarifaDomicilioController::class, 'listar']);
$router->get('/tarifas_distritos', [TarifaDomicilioController::class, 'listarNombreDistrito']);
$router->get('/tarifas/ver', [TarifaDomicilioController::class, 'obtener']);
$router->get('/tarifas_distritos/ver', [TarifaDomicilioController::class, 'obtenerNombreDistrito']);
$router->get('/tarifas/verdistrito', [TarifaDomicilioController::class, 'obtenerTarifaDistrito']);

//cita
$router->post('/citas/cita_pago', [CitaPagoController::class, 'registrarCitaYPago']);
$router->get('/citas/obtenerId', [CitaDiagnosticoController::class, 'obtenerCitaId']);
$router->get('/citas/listapendientes', [CitaDiagnosticoController::class, 'listarPendientes']);
$router->get('/citas/listatecnico', [CitaDiagnosticoController::class, 'listarPorTecnico']);
$router->put('/citas/asignar-tecnico', [CitaDiagnosticoController::class, 'asignarTecnico']);
$router->put('/citas/comentario-tecnico', [CitaDiagnosticoController::class, 'actualizarComentarioTecnico']);
$router->post('/citas/finalizar', [CitaDiagnosticoController::class, 'finalizarCita']);

//servicio_Tecnico
$router->post('/servicios_tecnicos/instalacion_pago', [ServicioPagoController::class, 'registrarServicioYPago']);
$router->post('/servicios_tecnicos/reparacion', [ServicioPagoController::class, 'registrarServicioSinPago']);
$router->get( '/servicios_tecnicos/falta-pago',[ServicioTecnicoController::class, 'obtenerFaltaPago']);
$router->post('/servicios_tecnicos/registrar-pago-rep', [ServicioPagoController::class, 'registrarPago']);

$router->get('/servicios_tecnicos/obtenerId', [ServicioTecnicoController::class, 'obtenerServicioTecnicoId']);
$router->get('/servicios_tecnicos/listapendientes', [ServicioTecnicoController::class, 'listarPendientes']);
$router->get('/servicios_tecnicos/listatecnico', [ServicioTecnicoController::class, 'listarPorTecnico']);
$router->put('/servicios_tecnicos/asignar-tecnico', [ServicioTecnicoController::class, 'asignarTecnico']);
$router->put('/servicios_tecnicos/comentario-tecnico', [ServicioTecnicoController::class, 'actualizarComentarioTecnico']);


//Mercado Pago
$router->post('/mercado-pago/procesar-pago', [MercadoPagoController::class, 'procesarPago']);

$router->dispatch();

/*use App\Core\Database;

header('Content-Type: application/json');

try {
    $db = Database::getConnection();
    echo json_encode(["status" => "success", "message" => "Conexión exitosa a la base de datos"]);
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}*/