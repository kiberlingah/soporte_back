<?php
namespace App\Services;

use App\Repositories\CitaDiagnosticoRepository;

class CitaDiagnosticoService {
    private $repo;

    public function __construct() {
        $this->repo = new CitaDiagnosticoRepository();
    }

    public function listarPendientes() {
        return $this->repo->getPendientes();
    }

    public function citasPorTecnico($idUsuario) {
        return $this->repo->getByTecnico($idUsuario);
    }

    public function asignarTecnico($id_cita, $id_usuario) {

        return $this->repository->asignarTecnico($id_cita, $id_usuario);
    }

    public function actualizarComentarioTecnico($id_cita, $comentario)
    {
        return $this->repository->actualizarComentarioTecnico($id_cita, $comentario);
    }
}
