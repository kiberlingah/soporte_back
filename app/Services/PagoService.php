<?php
namespace App\Services;

use App\Repositories\PagoRepository;
use App\Repositories\ServicioTecnicoRepository;
use PDO;
use Exception;
use App\Core\Database;

class PagoService {
    private PDO $db;
    private $servicioRepo;
    private $repo;
    

    public function __construct() {
        $this->repo = new PagoRepository();
        $this->servicioRepo = new ServicioTecnicoRepository();
        $this->db = Database::getConnection();
    }

    public function listarPagosClientes($id_cliente) {
        return $this->repo->obtenerListaPagosClientes($id_cliente);
    }

    public function detallesPagos($id_pago) {
        return $this->repo->detailPagos($id_pago);
    }

    //pagar servicio 3
    public function registrarPago($idTipoPago, $idServicioTecnico, $montoFinal): void
    {
        date_default_timezone_set('America/Lima');

        try {
            $this->db->beginTransaction();
            $this->repo->insertarPago($idTipoPago,$idServicioTecnico, $montoFinal);
            $this->servicioRepo->actualizarEstado($idServicioTecnico, 'Pendiente');
            $this->db->commit();

        } catch (Exception $e) {

            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            throw $e;
        }
    }
}