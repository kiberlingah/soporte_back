<?php
namespace App\Services;

use App\Repositories\UsuarioRepository;
use App\Models\Usuario;

class UsuarioService {
    private $repo;

    public function __construct() {
        $this->repo = new UsuarioRepository();
    }

    public function listar() {
        return $this->repo->getAll();
    }

    public function obtener($id) {
        return $this->repo->getById($id);
    }

    public function crear($data) {
        return $this->repo->create($data);
    }

    public function actualizar($id, $data) {
        return $this->repo->update($id, $data);
    }

    public function eliminar(int $id): bool {
        return $this->repo->delete($id);
    }
}

