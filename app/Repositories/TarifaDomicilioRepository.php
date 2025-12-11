<?php
namespace App\Repositories;

use App\Core\Database;
use App\Models\TarifaDomicilio;
use PDO;

class TarifaDomicilioRepository {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM tarifas_domicilio");
        return $stmt->fetchAll(PDO::FETCH_CLASS, TarifaDomicilio::class);
    }

    public function getAllNames() {
        $stmt = $this->db->query(
            "SELECT 
                tarifa.id_tarifadomicilio, 
                distrito.nombre_distrito, 
                tarifa.precio 
            FROM  tarifas_domicilio tarifa 
            INNER JOIN distritos distrito 
            ON tarifa.id_distrito=distrito.id_distrito;"
        );
        return $stmt->fetchAll(PDO::FETCH_CLASS, TarifaDomicilio::class);
    }

    public function getById($id) {
        $sql="SELECT * FROM  tarifas_domicilio WHERE id_tarifadomicilio = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetchObject(TarifaDomicilio::class);
    }

    public function getByIdName($id) {
        $sql="SELECT 
                tarifa.id_tarifadomicilio, 
                distrito.nombre_distrito, 
                tarifa.precio 
            FROM  tarifas_domicilio tarifa 
            INNER JOIN distritos distrito 
            ON tarifa.id_distrito=distrito.id_distrito
            WHERE id_tarifadomicilio= ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetchObject(TarifaDomicilio::class);
    }

    public function getByIdDistrito($id) {
        $sql="SELECT precio FROM  tarifas_domicilio WHERE id_distrito = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetchObject(TarifaDomicilio::class);
    }
}