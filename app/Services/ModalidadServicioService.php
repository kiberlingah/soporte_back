<?php
namespace App\Services;

use App\Repositories\ModalidadServicioRepository;
use App\Models\ModalidadServicio;

class ModalidadServicioService {
    private $repo;

    public function __construct() {
        $this->repo = new ModalidadServicioRepository();
    }

    public function listar() {
        return $this->repo->getAll();
    }

    public function obtener($id) {
        return $this->repo->getById($id);
    }
}