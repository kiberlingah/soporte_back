<?php
namespace App\Repositories;

use App\Core\Database;
use App\Models\Horario;
use PDO;

class HorarioRepository {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM horarios");
        return $stmt->fetchAll(PDO::FETCH_CLASS, Horario::class);
    }

    public function getById($id) {
        $sql="SELECT * FROM  horarios WHERE id_horario = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetchObject(Horario::class);
    }
}