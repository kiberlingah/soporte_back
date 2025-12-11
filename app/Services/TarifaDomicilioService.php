<?php
namespace App\Services;

use App\Repositories\TarifaDomicilioRepository;
use App\Models\TarifaDomicilio;

class TarifaDomicilioService {
    private $repo;

    public function __construct() {
        $this->repo = new TarifaDomicilioRepository();
    }

    public function listar() {
        return $this->repo->getAll();
    }
    public function listarNombreDistrito() {
        return $this->repo->getAllNames();
    }

    public function obtener($id) {
        return $this->repo->getById($id);
    }
    public function obtenerNombreDistrito($id) {
        return $this->repo->getByIdName($id);
    }

    public function obtenerTarifaDistrito($id) {
        return $this->repo->getByIdDistrito($id);
    }
}