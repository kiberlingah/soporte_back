<?php
namespace App\Controllers;

use App\Services\CitaDiagnosticoService;

class CitaDiagnosticoController {
    private $service;

    public function __construct() {
        $this->service = new CitaDiagnosticoService();
    }

    public function listarPendientes() {
        $resultado = $this->service->listarPendientes();
        echo json_encode($resultado);
    }

    public function listarPorTecnico() {
        if (!isset($_GET['id_usuario'])) {
            http_response_code(400);
            echo json_encode(["error" => "Falta el parámetro id_usuario"]);
            return;
        }

        $idUsuario = (int) $_GET['id_usuario'];

        $resultado = $this->service->citasPorTecnico($idUsuario);

        echo json_encode($resultado);
    }

    public function asignarTecnico($id_cita) {

        $data = json_decode(file_get_contents("php://input"), true);
        
        if (!isset($data['id_usuario'])) {
            echo json_encode(["error" => "id_usuario es requerido"]);
            return;
        }

        $id_usuario = $data['id_usuario'];

        $resultado = $this->service->asignarTecnico($id_cita, $id_usuario);

        echo json_encode($resultado);
    }

    public function actualizarComentarioTecnico($id_cita)
    {
        $data = json_decode(file_get_contents("php://input"), true);

        if (!isset($data['comentario_tecnico'])) {
            echo json_encode(["error" => "comentario_tecnico es requerido"]);
            return;
        }

        $comentario = $data['comentario_tecnico'];

        $resultado = $this->service->actualizarComentarioTecnico($id_cita, $comentario);

        echo json_encode($resultado);
    }
}
