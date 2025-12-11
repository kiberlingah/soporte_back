<?php
namespace App\Controllers;

use App\Services\TarifaDomicilioService;


class TarifaDomicilioController {
    private $service;

    public function __construct() {
        $this->service = new TarifaDomicilioService();
    }

    public function listar() {
        echo json_encode($this->service->listar());
    }

    public function listarNombreDistrito() {
        echo json_encode($this->service->listarNombreDistrito());
    }

    public function obtener() {
        if (!isset($_GET['id_tarifadomicilio'])) {
            http_response_code(400);
            echo json_encode(["error" => "Falta el parámetro id_tarifadomicilio"]);
            return;
        }

        $id = (int) $_GET['id_tarifadomicilio'];

        $tarifa = $this->service->obtener($id);

        if (!$tarifa) {
            http_response_code(404);
            echo json_encode(["error" => "Tarifa a Domicilio no encontrado"]);
            return;
        }

        echo json_encode($tarifa);
    }

    public function obtenerNombreDistrito() {
        if (!isset($_GET['id_tarifadomicilio'])) {
            http_response_code(400);
            echo json_encode(["error" => "Falta el parámetro id_tarifadomicilio"]);
            return;
        }

        $id = (int) $_GET['id_tarifadomicilio'];

        $tarifa = $this->service->obtenerNombreDistrito($id);

        if (!$tarifa) {
            http_response_code(404);
            echo json_encode(["error" => "Tarifa a Domicilio no encontrado"]);
            return;
        }

        echo json_encode($tarifa);
    }

    public function obtenerTarifaDistrito() {
        if (!isset($_GET['id_distrito'])) {
            http_response_code(400);
            echo json_encode(["error" => "Falta el parámetro id_distrito"]);
            return;
        }

        $id = (int) $_GET['id_distrito'];

        $tarifa = $this->service->obtenerTarifaDistrito($id);

        if (!$tarifa) {
            http_response_code(404);
            echo json_encode(["error" => "Tarifa a Domicilio no encontrado"]);
            return;
        }

        echo json_encode($tarifa);
    }
}