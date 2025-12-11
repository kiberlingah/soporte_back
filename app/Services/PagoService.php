<?php
namespace App\Services;

use App\Repositories\PagoRepository;

class PagoService {
    private $repo;

    public function __construct() {
        $this->repo = new PagoRepository();
    }

    public function listarPagosClientes($id_pago) {
        return $this->repo->obtenerListaPagos($id_pago);
    }
}