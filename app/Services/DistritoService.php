<?php
namespace App\Services;

use App\Repositories\DistritoRepository;
use App\Models\Distrito;

class DistritoService {
    private $repo;

    public function __construct() {
        $this->repo = new DistritoRepository();
    }

    public function listar() {
        return $this->repo->getAll();
    }

    public function obtener($id) {
        return $this->repo->getById($id);
    }
}