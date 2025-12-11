<?php
namespace App\Controllers;

use App\Services\ServicioService;


class ServicioController {
    private $service;

    public function __construct() {
        $this->service = new ServicioService();
    }

    public function listar() {
        echo json_encode($this->service->listar());
    }

    public function listarInstalacion() {
        echo json_encode($this->service->listarInstalacion());
    }

    public function listarReparacion() {
        echo json_encode($this->service->listarReparacion());
    }

    public function obtener() {
        if (!isset($_GET['id_servicio'])) {
            http_response_code(400);
            echo json_encode(["error" => "Falta el parámetro id_servicio"]);
            return;
        }

        $id = (int) $_GET['id_servicio'];

        $servicio = $this->service->obtener($id);

        if (!$servicio) {
            http_response_code(404);
            echo json_encode(["error" => "Servicio no encontrado"]);
            return;
        }

        echo json_encode($servicio);
    }
}