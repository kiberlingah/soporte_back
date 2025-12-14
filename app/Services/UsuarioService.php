<?php
namespace App\Services;

use App\Repositories\UsuarioRepository;
use App\Models\Usuario;
use App\Core\Jwt;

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

    public function listarTecnicos() {
        return $this->repo->getListUserTecnicos();
    }

    public function login($correo, $contrasena) {

        $usuario = $this->repo->getByCorreo($correo);

        // Usuario no encontrado
        if (!$usuario) return false;

        // Verificar contraseña
        if (!password_verify($contrasena, $usuario->contrasena)) return false;

        // Generar token con información útil
        return Jwt::generar([
            'id_usuario' => $usuario->id_usuario,
            'correo'     => $usuario->correo,
            'rol'        => $usuario->rol,
            'exp'        => time() + (60 * 60 * 24) // Expira en 24 horas
        ]);
    }
}

