<?php
namespace App\Services;

use App\Repositories\ServicioRepository;
use App\Models\Servicio;

class ServicioService {
    private $repo;

    public function __construct() {
        $this->repo = new ServicioRepository();
    }

    public function listar() {
        return $this->repo->getAll();
    }
    
    public function listarInstalacion() {
        return $this->repo->getAllInstall();
    }

    public function listarReparacion() {
        return $this->repo->getAllRepair();
    }

    public function obtener($id) {
        return $this->repo->getById($id);
    }
}