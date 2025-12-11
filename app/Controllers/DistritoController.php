<?php
namespace App\Controllers;

use App\Services\DistritoService;


class DistritoController {
    private $service;

    public function __construct() {
        $this->service = new DistritoService();
    }

    public function listar() {
        echo json_encode($this->service->listar());
    }

    public function obtener() {
        if (!isset($_GET['id_distrito'])) {
            http_response_code(400);
            echo json_encode(["error" => "Falta el parámetro id_distrito"]);
            return;
        }

        $id = (int) $_GET['id_distrito'];

        $distrito = $this->service->obtener($id);

        if (!$distrito) {
            http_response_code(404);
            echo json_encode(["error" => "Distrito no encontrado"]);
            return;
        }

        echo json_encode($distrito);
    }
}