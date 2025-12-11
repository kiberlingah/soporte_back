<?php
namespace App\Repositories;

use App\Core\Database;
use App\Models\Distrito;
use PDO;

class DistritoRepository {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM distritos");
        return $stmt->fetchAll(PDO::FETCH_CLASS, Distrito::class);
    }

    public function getById($id) {
        $sql="SELECT * FROM  distritos WHERE id_distrito = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetchObject(Distrito::class);
    }
}