<?php
namespace App\Repositories;

use App\Core\Database;
use PDO;

class ServicioTecnicoRepository {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function crearServicioTecnico($data): int {
        $sql = "INSERT INTO servicios_tecnicos 
                (id_cita, id_cliente, id_servicio, id_horario, fecha_atencion,
                 id_modalidad, id_tarifadomicilio, id_distrito, direccion, documento,
                 comentario_cliente, estado, id_usuario, observacion_tecnico,
                 precio_serviciot, precio_domicilio, acepto)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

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
            $data['acepto']
        ]);

        return $this->db->lastInsertId();
    }
}
