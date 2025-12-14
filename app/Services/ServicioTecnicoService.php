<?php
namespace App\Services;

use App\Repositories\ServicioTecnicoRepository;
use App\Models\Servicio;
use PDO;

class ServicioTecnicoService
{
    private ServicioTecnicoRepository $repo;

    public function __construct()
    {
        $this->repo = new ServicioTecnicoRepository();
    }

    public function obtenerServicioTecnicoId( $idServicioTec)
    {
        return $this->repo->obtenerPorId($idServicioTec);
    }

    public function listarPendientes()
    {
        return $this->repo->listarPendientes();
    }

    public function listarPorTecnico( $idUsuario)
    {
        return $this->repo->listarPorTecnico($idUsuario);
    }

    public function asignarTecnico($idServicioTec,  $idUsuario)
    {
        return $this->repo->asignarTecnico($idServicioTec, $idUsuario);
    }

    public function actualizarComentarioTecnico( $idServicioTec, $comentario)
    {
        return $this->repo->actualizarComentarioTecnico($idServicioTec, $comentario);
    }
}