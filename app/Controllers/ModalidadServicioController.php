<?php
namespace App\Controllers;

use App\Services\ModalidadServicioService;


class ModalidadServicioController {
    private $service;

    public function __construct() {
        $this->service = new ModalidadServicioService();
    }

    public function listar() {
        echo json_encode($this->service->listar());
    }

    public function obtener() {
        if (!isset($_GET['id_modalidad'])) {
            http_response_code(400);
            echo json_encode(["error" => "Falta el parámetro id_modalidad"]);
            return;
        }

        $id = (int) $_GET['id_modalidad'];

        $modalidad_servicio = $this->service->obtener($id);

        if (!$modalidad_servicio) {
            http_response_code(404);
            echo json_encode(["error" => "Modalidad de Servicio no encontrado"]);
            return;
        }

        echo json_encode($modalidad_servicio);
    }
}