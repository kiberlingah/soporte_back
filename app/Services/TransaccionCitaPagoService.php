<?php
namespace App\Services;

use App\Core\Database;
use App\Repositories\CitaDiagnosticoRepository;
use App\Repositories\PagoRepository;
use PDO;
use Exception;

class TransaccionCitaPagoService {
    private PDO $db;
    private $citaRepo;
    private $pagoRepo;

    public function __construct() {
        $this->db = Database::getConnection();
        $this->citaRepo = new CitaDiagnosticoRepository();
        $this->pagoRepo = new PagoRepository();
    }

    public function registrarCitaYPago($citaData, $pagoData) {
        try {
            // INICIAR TRANSACCIÓN
            $this->db->beginTransaction();

            // 1. Crear la cita
            $idCita = $this->citaRepo->crearCita($citaData);

            // 2. Asociar pago con la cita
            $pagoData['id_cita'] = $idCita;

            $idPago = $this->pagoRepo->crearPagoCita($pagoData);

            // TODO OK → CONFIRMAR
            $this->db->commit();

            return [
                "cita" => $idCita,
                "pago" => $idPago,
                "mensaje" => "Transacción completada correctamente"
            ];

        } catch (Exception $e) {
            // ALGO FALLÓ → REVERTIR
            $this->db->rollBack();
            http_response_code(500);

            return [
                "error" => "Error en la transacción",
                "detalle" => $e->getMessage()
            ];
        }
    }
}
