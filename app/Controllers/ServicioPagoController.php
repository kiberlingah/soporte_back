<?php
namespace App\Controllers;

use App\Services\TransaccionServicioPagoService;
use App\Services\PagoService;
use Exception;

class ServicioPagoController {
    private $service;
    private $pagoService;

    public function __construct() {
        $this->service = new TransaccionServicioPagoService();
        $this->pagoService = new PagoService();
    }

    public function registrarServicioYPago() {
        $data = json_decode(file_get_contents("php://input"), true);

        $servicioData = $data['servicios_tecnicos'];
        $pagoData = $data['pago'];

        $resultado = $this->service->registrarServicioYPago($servicioData, $pagoData);

        echo json_encode($resultado);
    }

    public function registrarServicioSinPago() {
        $data = json_decode(file_get_contents("php://input"), true);

        $servicioData = $data['servicios_tecnicos'];

        $resultado = $this->service->registrarServicioSinPago($servicioData);

        echo json_encode($resultado);
    }

        public function registrarPago()
    {
        $data = json_decode(file_get_contents("php://input"), true);

        $idTipoPago = $data['id_tipopago'];
        $idServicioTecnico = $data['id_servicio_tecnico'] ;
        $montoFinal = $data['monto_final'];

        if (!$idTipoPago ||!$idServicioTecnico || !$montoFinal) {
            http_response_code(400);
            echo json_encode([
                'ok' => false,
                'mensaje' => 'Datos incompletos'
            ]);
            return;
        }

        try {
            $this->pagoService->registrarPago(
                $idTipoPago,
                $idServicioTecnico,
                $montoFinal
            );

            echo json_encode([
                'ok' => true,
                'mensaje' => 'Pago registrado correctamente'
            ]);

        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'ok' => false,
                'mensaje' => 'Error al registrar el pago',
                'error' => $e->getMessage()
            ]);
        }
    }
}
