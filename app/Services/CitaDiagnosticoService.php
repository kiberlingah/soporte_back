<?php

namespace App\Services;

use App\Repositories\CitaDiagnosticoRepository;
use App\Repositories\ServicioTecnicoRepository;
use PDO;
use App\Core\Database;

class CitaDiagnosticoService
{
    private PDO $db;
    private $repo;
    private $repoServicio;

    public function __construct()
    {
        $this->repo = new CitaDiagnosticoRepository();
        $this->repoServicio = new ServicioTecnicoRepository();
        $this->db = Database::getConnection();
    }

    public function obtenerCitaId($id)
    {
        return $this->repo->getById($id);
    }

    public function listarPendientes()
    {
        return $this->repo->getPendientes();
    }

    public function citasPorTecnico($idUsuario)
    {
        return $this->repo->getByTecnico($idUsuario);
    }

    public function asignarTecnico($id_cita, $id_usuario)
    {

        return $this->repo->asignarTecnico($id_cita, $id_usuario);
    }

    public function actualizarComentarioTecnico($id_cita, $comentario)
    {
        return $this->repo->actualizarComentarioTecnico($id_cita, $comentario);
    }

    public function finalizarCitaConServicio($data)
    {
        try {
        $this->db->beginTransaction();

        // ========= DATOS PRINCIPALES =========
        $idCita = (int)$data['id_cita'];
        $idCliente = (int)$data['id_cliente'];
        $observacion = $data['observacion_tecnico'];

        // ========= ACTUALIZAR CITA =========
        $this->repo->actualizarComentarioYEstado(
            $idCita,
            $observacion,
            'Finalizado'
        );

        // ========= DATOS DE SERVICIO =========
        $servicio = $data['servicios_tecnicos'];

        $this->repoServicio->registrar([
            'id_cita' => $idCita,
            'id_cliente' => $idCliente,
            'id_servicio' => $servicio['id_servicio'],
            'id_modalidad' => $servicio['id_modalidad'],
            'estado' => 'PendientePago',
            'id_distrito' => $servicio['id_distrito'],
            'direccion' => $servicio['direccion'],
            'fecha_atencion' => $servicio['fecha_atencion'],
            'id_horario' => $servicio['id_horario'],
            'id_tarifadomicilio' => $servicio['id_tarifadomicilio'],
            'documento' => $servicio['documento'],
            'precio_serviciot' => $servicio['precio_serviciot'],
            'precio_domicilio' => $servicio['precio_domicilio'],
            'tipo' => 'Normal'
        ]);

        $this->db->commit();

    } catch (\Throwable $e) {
        $this->db->rollBack();
        throw $e; // correcto 👍
    }
    }
}
