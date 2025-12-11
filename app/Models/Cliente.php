<?php
namespace App\Models;

class Cliente {
    public int $id_cliente;
    public string $nombres;
    public string $apellidos;
    public ?string $telefono;
    public string $correo;
    public string $contrasena;
    public string $estado_cuenta;
    public string $fecha_registro;
    public string $fecha_ultima_actualizacion;
    public ?string $fecha_solicitud_eliminacion;
}