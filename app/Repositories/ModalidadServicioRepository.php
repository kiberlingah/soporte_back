<?php
namespace App\Repositories;

use App\Core\Database;
use App\Models\ModalidadServicio;
use PDO;

class ModalidadServicioRepository {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM modalidad_servicios");
        return $stmt->fetchAll(PDO::FETCH_CLASS, ModalidadServicio::class);
    }

    public function getById($id) {
        $sql="SELECT * FROM  modalidad_servicios WHERE id_modalidad = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetchObject(ModalidadServicio::class);
    }
}