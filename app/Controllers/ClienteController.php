<?php

namespace App\Controllers;

use App\Services\ClienteService;
use App\Services\PagoService;
use App\Middleware\AuthMiddleware;


class ClienteController
{

    private $service;
    private $pagoService;

    public function __construct()
    {
        $this->service = new ClienteService();
        $this->pagoService = new PagoService();
    }

    public function registrar()
    {
        $data = json_decode(file_get_contents("php://input"), true);
        $cliente = $this->service->registrar($data);
        echo json_encode(["mensaje" => "Cliente registrado", "cliente" => $cliente]);
    }

    public function obtenerCliente()
    {
        if (!isset($_GET['id_cliente'])) {
            http_response_code(400);
            echo json_encode(["error" => "Falta el parámetro id_cliente"]);
            return;
        }

        $id = (int) $_GET['id_cliente'];

        $cliente = $this->service->obtener($id);

        if (!$cliente) {
            http_response_code(404);
            echo json_encode(["error" => "Cliente no encontrado"]);
            return;
        }

        echo json_encode($cliente);
    }

    public function listarClientes()
    {
        $clientes = $this->service->listar();
        echo json_encode($clientes);
    }

    public function login()
    {
        $data = json_decode(file_get_contents("php://input"), true);
        $token = $this->service->login($data['correo'], $data['contrasena']);

        if (!$token) {
            http_response_code(401);
            echo json_encode(["error" => "Credenciales inválidas"]);
            return;
        }

        echo json_encode(["token" => $token]);
    }

    public function actualizar()
    {
        $clienteData = AuthMiddleware::verificar(); // JWT
        $id = $clienteData['id_cliente'];

        $data = json_decode(file_get_contents("php://input"), true);

        try {
            $this->service->actualizar($id, $data);
            echo json_encode(["mensaje" => "Datos actualizados"]);
        } catch (\Exception $e) {
            http_response_code(400);
            echo json_encode(["error" => $e->getMessage()]);
        }
    }

    public function eliminar()
{
    $id = $_GET['id_cliente'] ?? null;

    if (!$id) {
        http_response_code(400);
        echo json_encode(["error" => "ID requerido"]);
        return;
    }

    $this->service->eliminarDefinitivoSiCorresponde($id);

    echo json_encode(["mensaje" => "Cuenta eliminada definitivamente (modo prueba)"]);
}

    public function listarPagosClientes()
    {
        $id_cliente = $_GET['id_cliente'] ?? null;
        $pagos = $this->pagoService->listarPagosClientes($id_cliente);
        echo json_encode($pagos);
    }

    public function detallesPagos()
    {
        $id_pago = $_GET['id_pago'] ?? null;
        $pagos = $this->pagoService->detallesPagos($id_pago);
        echo json_encode($pagos);
    }

    public function solicitarEliminacion()
{
    $clienteData = AuthMiddleware::verificar();
    $id = $clienteData['id_cliente'];

    $this->service->marcarInactivo($id);

    echo json_encode([
        "mensaje" => "Cuenta inactivada. Puede reactivarla iniciando sesión nuevamente."
    ]);
}

public function reactivarCuenta()
{
    $data = json_decode(file_get_contents("php://input"), true);

    if (
        empty($data['correo']) ||
        empty($data['contrasena'])
    ) {
        http_response_code(400);
        echo json_encode(["error" => "Correo y contraseña requeridos"]);
        return;
    }

    $this->service->reactivarCuenta(
        $data['correo'],
        $data['contrasena']
    );

    echo json_encode([
        "mensaje" => "Cuenta reactivada correctamente"
    ]);
}
}
