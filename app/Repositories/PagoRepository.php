<?php
namespace App\Repositories;

use App\Core\Database;
use PDO;

class PagoRepository {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function crearPagoCita($data): int {
        $sql = "INSERT INTO pagos (id_tipopago, id_cita, fecha_pago, monto_final)
                VALUES (?, ?, ?, ?)";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            $data['id_tipopago'],
            $data['id_cita'],
            $data['fecha_pago'],
            $data['monto_final']
        ]);

        return $this->db->lastInsertId();
    }

    public function crearPagoServicio($data): int {
        $sql = "INSERT INTO pagos (id_tipopago, id_servicio_tecnico, fecha_pago, monto_final)
                VALUES (?, ?, ?, ?)";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            $data['id_tipopago'],
            $data['id_servicio_tecnico'],
            $data['fecha_pago'],
            $data['monto_final']
        ]);

        return $this->db->lastInsertId();
    }

    public function obtenerListaPagos($id_cliente): array {
        $sql = "SELECT 
    p.id_pago,
    p.monto_final,
    p.fecha_pago,

    st.id_servicio_tecnico,
    st.id_servicio,
    st.fecha_atencion,
	st.precio_serviciot,
	st.precio_domicilio,

    cd.id_cita,
    cd.fecha_atencion,
    cd.precio_diagnostico,
    cd.precio_domicilio
FROM pagos p
LEFT JOIN servicios_tecnicos st 
       ON p.id_servicio_tecnico = st.id_servicio_tecnico
LEFT JOIN citas_diagnostico cd 
       ON p.id_cita = cd.id_cita
INNER JOIN clientes c  
       ON c.id_cliente = COALESCE(st.id_cliente, cd.id_cliente)
WHERE c.id_cliente = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_cliente]);
        return $stmt->fetchAll();
    }

    
}
