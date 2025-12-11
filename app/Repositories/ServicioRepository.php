<?php
namespace App\Repositories;

use App\Core\Database;
use App\Models\Servicio;
use PDO;

class ServicioRepository {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM servicios");
        return $stmt->fetchAll(PDO::FETCH_CLASS, Servicio::class);
    }

    public function getAllInstall() {
        $stmt = $this->db->query("SELECT * FROM servicios WHERE tipo='I'");
        return $stmt->fetchAll(PDO::FETCH_CLASS, Servicio::class);
    }

    public function getAllRepair() {
        $stmt = $this->db->query("SELECT * FROM servicios WHERE tipo='R'");
        return $stmt->fetchAll(PDO::FETCH_CLASS, Servicio::class);
    }

    public function getById($id) {
        $sql="SELECT * FROM  servicios WHERE id_servicio = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetchObject(Servicio::class);
    }
}