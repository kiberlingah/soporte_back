<?php
namespace App\Controllers;

use App\Repositories\ServicioTecnicoRepository;
use App\Services\ServicioTecnicoService;
use PDO;

class ServicioTecnicoController {

    private $service;

    public function __construct() {
        $this->service = new ServicioTecnicoService();
    }

    public function obtenerFaltaPago() {

        $idCliente = $_GET['id_cliente'] ?? null;
        $idCita = $_GET['id_cita'] ?? null;

        if (!$idCliente || !$idCita) {
            http_response_code(400);
            echo json_encode([
                'error' => 'id_cliente e id_cita son obligatorios'
            ]);
            return;
        }

        $repo = new ServicioTecnicoRepository();
        $resultado = $repo->obtenerFaltaPago(
            (int)$idCliente,
            (int)$idCita
        );

        echo json_encode($resultado);
    }


    //-----------------------------------------------------------------------------
    // Instalación
    //-----------------------------------------------------------------------------

     // GET /servicios_tecnicos/obtenerId?id=1
    public function obtenerServicioTecnicoId()
    {
        if (!isset($_GET['id_servicio_tecnico'])) {
            http_response_code(400);
            echo json_encode(["error" => "Falta el parámetro id_servicio_tecnico"]);
            return;
        }

        $id = (int) $_GET['id_servicio_tecnico'];

        $cita = $this->service->obtenerServicioTecnicoId($id);

        if (!$cita) {
            http_response_code(404);
            echo json_encode(["error" => "Cita no encontrada"]);
            return;
        }

        echo json_encode($cita);
    }

    // GET /servicios_tecnicos/listapendientes
    public function listarPendientes()
    {
        $resultado = $this->service->listarPendientes();
        echo json_encode($resultado);
    }

    // GET /servicios_tecnicos/listatecnico?id_tecnico=2
    public function listarPorTecnico()
    {
        if (!isset($_GET['id_usuario'])) {
            http_response_code(400);
            echo json_encode(["error" => "Falta el parámetro id_usuario"]);
            return;
        }

        $idUsuario = (int) $_GET['id_usuario'];

        $resultado = $this->service->listarPorTecnico($idUsuario);

        echo json_encode($resultado);
    }

    // PUT /servicios_tecnicos/asignar-tecnico
    public function asignarTecnico()
    {
        $data = json_decode(file_get_contents("php://input"), true);

        if (!isset($data['id_servicio_tecnico'], $data['id_usuario'])) {
            http_response_code(400);
            echo json_encode(['ok' => false, 'mensaje' => 'Datos incompletos']);
            return;
        }

        $this->service->asignarTecnico(
            (int)$data['id_servicio_tecnico'],
            (int)$data['id_usuario']
        );

        echo json_encode(['ok' => true, 'mensaje' => 'Técnico asignado']);
    }

    // PUT /servicios_tecnicos/comentario-tecnico
    public function actualizarComentarioTecnico()
    {
        // $data = json_decode(file_get_contents("php://input"), true);

        // if (!isset($data['id_servicio_tecnico'], $data['observacion_tecnico'])) {
        //     http_response_code(400);
        //     echo json_encode(['ok' => false, 'mensaje' => 'Datos incompletos']);
        //     return;
        // }

        // $this->service->actualizarComentarioTecnico(
        //     (int)$data['id_servicio_tecnico'],
        //     $data['observacion_tecnico']
        // );

        // echo json_encode(['ok' => true, 'mensaje' => 'Comentario actualizado']);
                $data = json_decode(file_get_contents("php://input"), true);

        if (!isset($data['observacion_tecnico'])) {
            echo json_encode(["error" => "observacion_tecnico es requerido"]);
            return;
        }

        $comentario = $data['observacion_tecnico'];
        $id_servicio_tecnico = $data['id_servicio_tecnico'];

        $resultado = $this->service->actualizarComentarioTecnico($id_servicio_tecnico, $comentario);

        echo json_encode($resultado);
    }
}