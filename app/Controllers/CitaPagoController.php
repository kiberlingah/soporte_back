<?php
namespace App\Controllers;

use App\Services\TransaccionCitaPagoService;

class CitaPagoController {
    private $service;

    public function __construct() {
        $this->service = new TransaccionCitaPagoService();
    }

    public function registrarCitaYPago() {
        $data = json_decode(file_get_contents("php://input"), true);

        $citaData = $data['citas_diagnostico'];
        $pagoData = $data['pago'];

        $resultado = $this->service->registrarCitaYPago($citaData, $pagoData);

        echo json_encode($resultado);
    }
}
