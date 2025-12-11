<?php
namespace App\Controllers;

use App\Services\HorarioService;


class HorarioController {
    private $service;

    public function __construct() {
        $this->service = new HorarioService();
    }

    public function listar() {
        echo json_encode($this->service->listar());
    }

    public function obtener() {
        if (!isset($_GET['id_horario'])) {
            http_response_code(400);
            echo json_encode(["error" => "Falta el parámetro id_horario"]);
            return;
        }

        $id = (int) $_GET['id_horario'];

        $horario = $this->service->obtener($id);

        if (!$horario) {
            http_response_code(404);
            echo json_encode(["error" => "Horario no encontrado"]);
            return;
        }

        echo json_encode($horario);
    }
}