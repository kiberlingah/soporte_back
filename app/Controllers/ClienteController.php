<?php
namespace App\Controllers;

use App\Services\ClienteService;
use App\Services\PagoService;

class ClienteController {

    private $service;
    private $pagoService;

    public function __construct() {
        $this->service = new ClienteService();
        $this->pagoService = new PagoService();
    }

    public function registrar() {
        $data = json_decode(file_get_contents("php://input"), true);
        $cliente = $this->service->registrar($data);
        echo json_encode(["mensaje"=>"Cliente registrado","cliente"=>$cliente]);
    }

    public function obtenerCliente() {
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

    public function login() {
        $data = json_decode(file_get_contents("php://input"), true);
        $token = $this->service->login($data['correo'], $data['contrasena']);

        if (!$token) {
            http_response_code(401);
            echo json_encode(["error" => "Credenciales inválidas"]);
            return;
        }

        echo json_encode(["token" => $token]);
    }

    public function actualizar() {
        /*$clienteData = AuthMiddleware::verificar(); // ← Valida JWT
        $id = $clienteData['id']; // evita que otro cambie datos*/

        $id = $_GET['id_cliente'] ?? null;

        $data = json_decode(file_get_contents("php://input"), true);

        try {
            $this->service->actualizar($id, $data);
            echo json_encode(["mensaje"=>"Datos actualizados"]);
        } catch (\Exception $e) {
            http_response_code(400);
            echo json_encode(["error"=>$e->getMessage()]);
        }
    }

    public function eliminar() {
        $id = $_GET['id_cliente'] ?? null;
        $this->service->eliminar($id);
        echo json_encode(["mensaje"=>"Cuenta marcada como inactiva (pendiente eliminación)"]);
    }

    public function listarPagosClientes() {
        $id = $_GET['id_cliente'] ?? null;
        $pagos = $this->pagoService->listarPagosClientes($id);
        echo json_encode($pagos);
    }


}