<?php

namespace App\Repositories;

use App\Core\Database;
use PDO;

class PagoRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function crearPagoCita($data): int
    {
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

    public function crearPagoServicio($data): int
    {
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

    public function obtenerListaPagosClientes($id_cliente): array
    {
        $sql = "SELECT 
    p.id_pago,
    p.monto_final,
    p.fecha_pago,

    st.id_servicio_tecnico,
    st.id_servicio,
    st.fecha_atencion as fecha_servicio,
	st.precio_serviciot,
	st.precio_domicilio as costo_domicilio_servicio,
    st.id_modalidad as modalidad_servicio,
    st.direccion as direccion_servicio,
    st.id_distrito as distrito_servicio,
    st.id_horario as horario_servicio,
    st.tipo as tipo_servicio,

    cd.id_cita,
    cd.fecha_atencion as fecha_diagnostico,
    cd.precio_diagnostico,
    cd.precio_domicilio as precio_domicilio_diagnostico,
    cd.id_modalidad as modalidad_diagnostico,
    cd.direccion as direccion_diagnostico,
    cd.id_distrito as distrito_diagnostico,
    cd.id_horario as horario_diagnostico,
    cd.tipo as tipo_diagnostico
FROM pagos p
LEFT JOIN servicios_tecnicos st 
       ON p.id_servicio_tecnico = st.id_servicio_tecnico
LEFT JOIN citas_diagnostico cd 
       ON p.id_cita = cd.id_cita
INNER JOIN clientes c  
       ON c.id_cliente = COALESCE(st.id_cliente, cd.id_cliente)
WHERE c.id_cliente = ? ORDER BY p.fecha_pago DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_cliente]);
        return $stmt->fetchAll();
    }

    public function detailPagos($id_pago): array
    {
        $sql = "SELECT 
        p.id_pago,
    p.monto_final,
    p.fecha_pago,

    st.id_servicio_tecnico,
    st.id_servicio,
    st.fecha_atencion as fecha_servicio,
	st.precio_serviciot,
	st.precio_domicilio as costo_domicilio_servicio,
    st.id_modalidad as modalidad_servicio,
    st.direccion as direccion_servicio,
    st.id_distrito as distrito_servicio,
    st.id_horario as horario_servicio,
    st.observacion_tecnico as observacion_servicio,
    st.id_usuario AS tecnico_servicio,
    us1.nombres AS tecnico_servicio_nombre,
us1.apellidos AS tecnico_servicio_apellido,
    st.comentario_cliente as comentario_servicio,

    cd.id_cita,
    cd.fecha_atencion as fecha_diagnostico,
    cd.precio_diagnostico,
    cd.precio_domicilio as precio_domicilio_diagnostico,
    cd.id_modalidad as modalidad_diagnostico,
    cd.direccion as direccion_diagnostico,
    cd.id_distrito as distrito_diagnostico,
    cd.id_horario as horario_diagnostico,
    cd.observacion_tecnico as observacion_diagnostico,
    cd.id_usuario AS tecnico_diagnostico,
    us2.nombres AS tecnico_diagnostico_nombre,
us2.apellidos AS tecnico_diagnostico_apellido,
    cd.comentario_cliente as comentario_diagnostico

FROM pagos p
LEFT JOIN servicios_tecnicos st 
       ON p.id_servicio_tecnico = st.id_servicio_tecnico
LEFT JOIN citas_diagnostico cd 
       ON p.id_cita = cd.id_cita
LEFT JOIN usuarios us1 ON us1.id_usuario = st.id_usuario
LEFT JOIN usuarios us2 ON us2.id_usuario = cd.id_usuario
INNER JOIN clientes c  
       ON c.id_cliente = COALESCE(st.id_cliente, cd.id_cliente)
WHERE p.id_pago = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id_pago]);
        return $stmt->fetchAll();
    }


    //pagar servicio 3
    public function insertarPago($idTipoPago, $idServicioTecnico, $montoFinal): bool
    {
        $sql = "
            INSERT INTO pagos (id_tipopago, id_servicio_tecnico, monto_final, fecha_pago)
            VALUES (:id_tipopago, :id_servicio_tecnico, :monto, NOW())
        ";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id_tipopago' => $idTipoPago,
            ':id_servicio_tecnico' => $idServicioTecnico,
            ':monto' => $montoFinal
        ]);
    }
}
