<?php

namespace App\Repositories;

use PDO;
use App\Core\Database;
use App\Models\Cliente;

class ClienteRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function getAll()
    {
        $stmt = $this->db->query("SELECT id_cliente, nombres, apellidos, telefono, correo, estado_cuenta, fecha_ultima_actualizacion, fecha_solicitud_eliminacion FROM clientes");
        return $stmt->fetchAll(PDO::FETCH_CLASS, Cliente::class);
    }

    public function getById($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM clientes WHERE id_cliente = ?");
        $stmt->execute([$id]);
        return $stmt->fetchObject(Cliente::class);
    }


    public function create($data)
    {
        $sql = "INSERT INTO clientes (nombres, apellidos, telefono, correo, contrasena)
        VALUES (?, ?, ?, ?, ?)";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            $data['nombres'],
            $data['apellidos'],
            $data['telefono'],
            $data['correo'],
            password_hash($data['contrasena'], PASSWORD_BCRYPT)
        ]);

        return $this->getById($this->db->lastInsertId());
    }

    public function getByCorreo($correo)
    {
        $stmt = $this->db->prepare("SELECT * FROM clientes WHERE correo = ?");
        $stmt->execute([$correo]);
        return $stmt->fetchObject(Cliente::class);
    }



    public function update($id, $data)
    {
    $sql = "UPDATE clientes 
            SET nombres = ?, 
                apellidos = ?, 
                telefono = ?, 
                fecha_ultima_actualizacion = NOW()
            WHERE id_cliente = ?";

    $stmt = $this->db->prepare($sql);

    return $stmt->execute([
        $data['nombres'],
        $data['apellidos'],
        $data['telefono'],
        $id
    ]);
    }

    public function marcarInactivo($id)
    {
        $sql = "UPDATE clientes 
                SET estado_cuenta='i', fecha_solicitud_eliminacion=NOW() 
                WHERE id_cliente=?";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id]);
    }

    public function reactivar($id)
    {
        $sql = "UPDATE clientes 
                SET estado_cuenta='a', fecha_solicitud_eliminacion=NULL
                WHERE id_cliente=?";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id]);
    }

    public function eliminarDefinitivo($id)
    {
        $sql = "DELETE FROM clientes WHERE id_cliente=?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id]);
    }
}
