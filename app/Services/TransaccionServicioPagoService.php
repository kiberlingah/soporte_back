<?php
namespace App\Services;

use App\Core\Database;
use App\Repositories\ServicioTecnicoRepository;
use App\Repositories\PagoRepository;
use PDO;
use Exception;

class TransaccionServicioPagoService {
    private PDO $db;
    private $servicioRepo;
    private $pagoRepo;

    public function __construct() {
        $this->db = Database::getConnection();
        $this->servicioRepo = new ServicioTecnicoRepository();
        $this->pagoRepo = new PagoRepository();
    }

    public function registrarServicioYPago($servicioData, $pagoData) {
        try {
            // INICIAMOS LA TRANSACCIÓN
            $this->db->beginTransaction();

            // 1. Registrar el servicio técnico
            $idServicio = $this->servicioRepo->crearServicioTecnico($servicioData);

            // 2. Asociar el pago al servicio creado
            $pagoData['id_servicio_tecnico'] = $idServicio;

            $idPago = $this->pagoRepo->crearPagoServicio($pagoData);

            // SI TODO VA BIEN → CONFIRMAR
            $this->db->commit();

            return [
                "servicio_tecnico" => $idServicio,
                "pago" => $idPago,
                "mensaje" => "Servicio técnico registrado junto con el pago correctamente"
            ];

        } catch (Exception $e) {
            // SI ALGO FALLA → ROLLBACK
            $this->db->rollBack();
            http_response_code(500);

            return [
                "error" => "Error al registrar el servicio técnico o el pago",
                "detalle" => $e->getMessage()
            ];
        }
    }

    public function registrarServicioSinPago($servicioData) {
        try {
            // INICIAMOS LA TRANSACCIÓN
            $this->db->beginTransaction();

            // 1. Registrar el servicio técnico
            $idServicio = $this->servicioRepo->crearServicioTecnico($servicioData);

            // SI TODO VA BIEN → CONFIRMAR
            $this->db->commit();

            return [
                "servicio_tecnico" => $idServicio,
                "mensaje" => "Servicio técnico registrado correctamente"
            ];

        } catch (Exception $e) {
            // SI ALGO FALLA → ROLLBACK
            $this->db->rollBack();
            http_response_code(500);

            return [
                "error" => "Error al registrar el servicio técnico",
                "detalle" => $e->getMessage()
            ];
        }
    }
    
}
