<?php
namespace App\Controllers;

use App\Services\CitaDiagnosticoService;

class CitaDiagnosticoController {
    private $service;

    public function __construct() {
        $this->service = new CitaDiagnosticoService();
    }

    public function obtenerCitaId() {
        if (!isset($_GET['id_cita'])) {
            http_response_code(400);
            echo json_encode(["error" => "Falta el parámetro id_cita"]);
            return;
        }

        $id = (int) $_GET['id_cita'];

        $cita = $this->service->obtenerCitaId($id);

        if (!$cita) {
            http_response_code(404);
            echo json_encode(["error" => "Cita no encontrada"]);
            return;
        }

        echo json_encode($cita);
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

    public function asignarTecnico() {

        $data = json_decode(file_get_contents("php://input"), true);
        
        if (!isset($data['id_usuario'])) {
            echo json_encode(["error" => "id_usuario es requerido"]);
            return;
        }
        $id_cita = $data['id_cita'];
        $id_usuario = $data['id_usuario'];
        //$estado = $data['estado'];

        $resultado = $this->service->asignarTecnico($id_cita, $id_usuario);

        echo json_encode($resultado);
    }

    public function actualizarComentarioTecnico()
    {
        $data = json_decode(file_get_contents("php://input"), true);

        if (!isset($data['observacion_tecnico'])) {
            echo json_encode(["error" => "observacion_tecnico es requerido"]);
            return;
        }

        $comentario = $data['observacion_tecnico'];
        $id_cita = $data['id_cita'];

        $resultado = $this->service->actualizarComentarioTecnico($id_cita, $comentario);

        echo json_encode($resultado);
    }

    public function finalizarCita()
{
    $data = json_decode(file_get_contents("php://input"), true);

    try {
        $this->service->finalizarCitaConServicio($data);
        echo json_encode(["mensaje" => "Cita finalizada correctamente"]);
    } catch (\Exception $e) {
        http_response_code(400);
        echo json_encode(["error" => $e->getMessage()]);
    }
}


}
