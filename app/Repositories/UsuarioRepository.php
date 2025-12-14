<?php
namespace App\Repositories;

use App\Core\Database;
use App\Models\Usuario;
use PDO;

class UsuarioRepository {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function getByCorreo($correo) {
        $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE correo = ?");
        $stmt->execute([$correo]);
        return $stmt->fetchObject(Usuario::class);
    }

    public function getAll() {
        $stmt = $this->db->query("SELECT id_usuario, nombres, apellidos, telefono, contrasena, correo, rol FROM usuarios");
        return $stmt->fetchAll(PDO::FETCH_CLASS, Usuario::class);
    }

    public function getById($id) {
        $sql="SELECT id_usuario, nombres, apellidos, telefono, correo, contrasena, rol FROM  usuarios WHERE id_usuario = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetchObject(Usuario::class);
    }

    public function create($data) {
        $sql="INSERT INTO usuarios (nombres, apellidos, telefono, correo, contrasena, rol)
            VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            $data['nombres'],
            $data['apellidos'],
            $data['telefono'],
            $data['correo'],
            password_hash($data['contrasena'], PASSWORD_BCRYPT),
            $data['rol']
        ]);

        //return $this->getById($this->db->lastInsertId());
    }

    public function update($id, $data) {
        $sql = "UPDATE usuarios SET
                nombres=?, apellidos=?, telefono=?,  contrasena=?, rol=?
                WHERE id_usuario=?";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            $data['nombres'],
            $data['apellidos'],
            $data['telefono'],
            password_hash($data['contrasena'], PASSWORD_BCRYPT),
            $data['rol'],
            $id
        ]);
    }

    public function delete($id) {
        $sql="DELETE FROM usuarios WHERE id_usuario=?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id]);
    }

    public function getListUserTecnicos() {
         $stmt = $this->db->query("SELECT id_usuario, nombres, apellidos, telefono, correo, rol FROM usuarios where rol='tecnico'");
        return $stmt->fetchAll(PDO::FETCH_CLASS, Usuario::class);
    }

}