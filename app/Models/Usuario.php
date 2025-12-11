<?php
namespace App\Models;

class Usuario {
    public int $id_usuario;
    public string $nombres;
    public string $apellidos;
    public string $telefono;
    public string $contrasena;
    public string $correo;
    public string $rol;
    
    /*
    public function __construct($data) {
        $this->id_usuario = $data['id_usuario'] ?? null;
        $this->nombres    = $data['nombres'];
        $this->apellidos  = $data['apellidos'];
        $this->telefono   = $data['telefono'];
        $this->correo     = $data['correo'];
        $this->rol        = $data['rol'];
    }*/
    
}
