<?php
namespace App\Controllers;

use App\Services\UsuarioService;


class UsuarioController {
    private $service;

    public function __construct() {
        $this->service = new UsuarioService();
    }

    public function listar() {
        echo json_encode($this->service->listar());
    }

    public function obtener() {
        if (!isset($_GET['id_usuario'])) {
            http_response_code(400);
            echo json_encode(["error" => "Falta el parámetro id_usuario"]);
            return;
        }

        $id = (int) $_GET['id_usuario'];

        $usuario = $this->service->obtener($id);

        if (!$usuario) {
            http_response_code(404);
            echo json_encode(["error" => "Usuario no encontrado"]);
            return;
        }

        echo json_encode($usuario);
    }

    public function crear() {
        $data = json_decode(file_get_contents("php://input"), true);
        $this->service->crear($data);
        echo json_encode(["mensaje" => "Usuario creado correctamente"]);
    }

    public function actualizar() { 
        if (!isset($_GET['id_usuario'])) {
        http_response_code(400);
        echo json_encode(["error" => "Falta el parámetro id_usuario"]);
        return;
        }

        $id = (int) $_GET['id_usuario'];

        $data = json_decode(file_get_contents("php://input"), true);

        if (!$data) {
            http_response_code(400);
            echo json_encode(["error" => "JSON inválido o vacío"]);
            return;
        }

        $this->service->actualizar($id, $data);

        echo json_encode(["mensaje" => "Usuario actualizado correctamente"]);
    }

    public function eliminar() {
        if (!isset($_GET['id_usuario'])) {
            http_response_code(400);
            echo json_encode(["error" => "Falta el parámetro id_usuario"]);
            return;
        }

        $id = (int) $_GET['id_usuario'];

        $this->service->eliminar($id);

        echo json_encode(["mensaje" => "Usuario eliminado"]);
    }

    public function login() {
        $data = json_decode(file_get_contents("php://input"), true);

        if (!$data || !isset($data['correo']) || !isset($data['contrasena'])) {
            http_response_code(400);
            echo json_encode(["error" => "Datos incompletos"]);
            return;
        }

        $token = $this->service->login($data['correo'], $data['contrasena']);

        if (!$token) {
            http_response_code(401);
            echo json_encode(["error" => "Credenciales inválidas"]);
            return;
        }

        echo json_encode(["token" => $token]);
    }

    public function listarTecnicos() {
        echo json_encode($this->service->listarTecnicos());
    }
}