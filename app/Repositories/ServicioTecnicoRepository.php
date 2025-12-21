<?php

namespace App\Repositories;

use App\Core\Database;
use PDO;

class ServicioTecnicoRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function registrar($data)
    {
        $sql = "INSERT INTO servicios_tecnicos (
                id_cita,
                id_cliente,
                id_servicio,
                id_modalidad,
                id_tarifadomicilio,
                estado,
                id_distrito,
                direccion,
                fecha_atencion,
                id_horario,
                documento,
                precio_serviciot,
                precio_domicilio,
                tipo
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            $data['id_cita'],
            $data['id_cliente'],
            $data['id_servicio'],
            $data['id_modalidad'],
            $data['id_tarifadomicilio'],
            $data['estado'],
            $data['id_distrito'],
            $data['direccion'],
            $data['fecha_atencion'],
            $data['id_horario'],
            $data['documento'],
            $data['precio_serviciot'],
            $data['precio_domicilio'],
            $data['tipo']

        ]);
    }

    public function crearServicioTecnico($data): int
    {
        $sql = "INSERT INTO servicios_tecnicos 
                (id_cita, id_cliente, id_servicio, id_horario, fecha_atencion,
                 id_modalidad, id_tarifadomicilio, id_distrito, direccion, documento,
                 comentario_cliente, estado, id_usuario, observacion_tecnico,
                 precio_serviciot, precio_domicilio, acepto, tipo)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            $data['id_cita'],
            $data['id_cliente'],
            $data['id_servicio'],
            $data['id_horario'],
            $data['fecha_atencion'],
            $data['id_modalidad'],
            $data['id_tarifadomicilio'],
            $data['id_distrito'],
            $data['direccion'],
            $data['documento'],
            $data['comentario_cliente'],
            $data['estado'],
            $data['id_usuario'],
            $data['observacion_tecnico'],
            $data['precio_serviciot'],
            $data['precio_domicilio'],
            $data['acepto'],
            $data['tipo']
        ]);

        return $this->db->lastInsertId();
    }

    public function obtenerFaltaPago(int $idCliente, int $idCita)
    {

        $sql = "
            SELECT 
                id_servicio_tecnico,
                id_cita,
                id_cliente,
                id_servicio,
                id_modalidad,
                id_distrito,
                direccion,
                fecha_atencion,
                id_horario,
                precio_domicilio,
                precio_serviciot,
                estado
            FROM servicios_tecnicos
            WHERE id_cliente = ?
              AND id_cita = ?
              AND estado = 'PendientePago'
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$idCliente, $idCita]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

         //pagar servicio 3
        public function actualizarEstado($idServicioT, $estado)
    {
        $sql = "
            UPDATE servicios_tecnicos
            SET estado = :estado
            WHERE id_servicio_tecnico = :id_servicio
        ";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':estado' => $estado,
            ':id_servicio' => $idServicioT
        ]);
    }

    //-----------------------------------------------------------------------------
    // Instalación
    //-----------------------------------------------------------------------------

       public function obtenerPorId($idServicioTec)
    {
        $sql = "SELECT * FROM servicios_tecnicos WHERE id_servicio_tecnico = :id_servicio_tecnico";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id_servicio_tecnico' => $idServicioTec]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function listarPendientes()
    {
        $sql = "
            SELECT *
            FROM servicios_tecnicos
            WHERE estado = 'Pendiente'
            ORDER BY fecha_atencion DESC
        ";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function listarPorTecnico( $idUsuario)
    {
        $sql = "
            SELECT *
            FROM servicios_tecnicos
            WHERE id_usuario = :id_usuario AND estado = 'Tecnico'
            ORDER BY fecha_atencion DESC
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id_usuario' => $idUsuario]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function asignarTecnico( $idServicioTec,$idUsuario): bool
    {
        $sql = "
            UPDATE servicios_tecnicos
            SET id_usuario = :id_usuario,
                estado = 'Tecnico'
            WHERE id_servicio_tecnico = :id_servicio_tecnico
        ";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id_usuario' => $idUsuario,
            ':id_servicio_tecnico' => $idServicioTec
        ]);
    }

    public function actualizarComentarioTecnico( $idServicioTec, $observacion_tecnico): bool
    {
        $sql = "
            UPDATE servicios_tecnicos
            SET observacion_tecnico = :observacion_tecnico, estado = 'Finalizado'
            WHERE id_servicio_tecnico = :id_servicio_tecnico
        ";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':observacion_tecnico' => $observacion_tecnico,
            ':id_servicio_tecnico' => $idServicioTec
        ]);
    }
}
