<?php
namespace App\Controllers;

use App\Services\TransaccionServicioPagoService;

class ServicioPagoController {
    private $service;

    public function __construct() {
        $this->service = new TransaccionServicioPagoService();
    }

    public function registrarServicioYPago() {
        $data = json_decode(file_get_contents("php://input"), true);

        $servicioData = $data['servicios_tecnicos'];
        $pagoData = $data['pago'];

        $resultado = $this->service->registrarServicioYPago($servicioData, $pagoData);

        echo json_encode($resultado);
    }
}
