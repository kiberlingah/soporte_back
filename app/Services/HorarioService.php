<?php
namespace App\Services;

use App\Repositories\HorarioRepository;
use App\Models\Horario;

class HorarioService {
    private $repo;

    public function __construct() {
        $this->repo = new HorarioRepository();
    }

    public function listar() {
        return $this->repo->getAll();
    }

    public function obtener($id) {
        return $this->repo->getById($id);
    }
}