<?php
namespace App\Repositories;

use App\Core\Database;
use App\Models\CitaDiagnostico;
use PDO;

class CitaDiagnosticoRepository {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function crearCita($data): int {
        $sql = "INSERT INTO citas_diagnostico 
                (id_cliente, id_horario, fecha_atencion, estado, id_modalidad,
                 id_tarifadomicilio, id_distrito, direccion, comentario_cliente,
                 documento, id_usuario, observacion_tecnico, precio_diagnostico,
                 precio_domicilio,acepto, tipo)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            $data['id_cliente'],
            $data['id_horario'],
            $data['fecha_atencion'],
            $data['estado'],
            $data['id_modalidad'],
            $data['id_tarifadomicilio'],
            $data['id_distrito'],
            $data['direccion'],
            $data['comentario_cliente'],
            $data['documento'],
            $data['id_usuario'],
            $data['observacion_tecnico'],
            $data['precio_diagnostico'],
            $data['precio_domicilio'],
            $data['acepto'],
            $data['tipo']
        ]);

        return $this->db->lastInsertId();
    }

    public function getById($id) {
        $sql="SELECT * FROM  citas_diagnostico WHERE id_cita = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetchObject(CitaDiagnostico::class);
    }

    public function getPendientes() {
        $sql = "SELECT 
                    id_cita,
                    id_cliente,
                    id_horario,
                    fecha_atencion,
                    estado,
                    id_modalidad,
                    id_tarifadomicilio,
                    id_distrito,
                    direccion,
                    comentario_cliente,
                    documento,
                    id_usuario,
                    observacion_tecnico,
                    precio_diagnostico,
                    precio_domicilio
                FROM citas_diagnostico
                WHERE estado = 'Pendiente'
                ORDER BY fecha_atencion ASC";

        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getByTecnico($idUsuario) {
        $sql = "SELECT 
                    id_cita,
                    id_cliente,
                    id_horario,
                    fecha_atencion,
                    estado,
                    id_modalidad,
                    id_tarifadomicilio,
                    id_distrito,
                    direccion,
                    comentario_cliente,
                    documento,
                    id_usuario,
                    observacion_tecnico,
                    precio_diagnostico,
                    precio_domicilio
                FROM citas_diagnostico
                WHERE estado = 'Tecnico' 
                AND id_usuario = ?
                ORDER BY fecha_atencion ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$idUsuario]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function asignarTecnico($id_cita, $id_usuario) {

        $sql = "UPDATE citas_diagnostico 
                SET id_usuario = ?, estado = 'Tecnico'
                WHERE id_cita = ?";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_usuario, $id_cita]);

        if ($stmt->rowCount() > 0) {
            return ["mensaje" => "Técnico asignado correctamente"];
        } else {
            return ["mensaje" => "No se pudo asignar. Verifique si la cita existe o no está pendiente"];
        }
    }

    public function actualizarComentarioTecnico($id_cita, $comentario)
    {
        $sql = "UPDATE citas_diagnostico 
                SET observacion_tecnico = ?,
                estado = 'Faltapago'
                WHERE id_cita = ?";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$comentario, $id_cita]);

        if ($stmt->rowCount() > 0) {
            return ["mensaje" => "Comentario del técnico actualizado correctamente"];
        } else {
            return ["mensaje" => "No se pudo actualizar. Verifique si la cita existe"];
        }
    }

    public function actualizarComentarioYEstado($id_cita, $observacion_tecnico, $estado)
{
    $sql = "UPDATE citas_diagnostico
            SET observacion_tecnico = ?, estado = ?
            WHERE id_cita = ?";

    $stmt = $this->db->prepare($sql);
    $stmt->execute([$observacion_tecnico, $estado, $id_cita]);

    // if ($stmt->rowCount() === 0) {
    //     throw new \Exception("No se actualizó la cita");
    // }
}
}
