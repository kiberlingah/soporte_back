<?php
namespace App\Services;

use App\Repositories\ClienteRepository;
use App\Core\Jwt;

class ClienteService {
    
    private $repo;

    public function __construct() {
        $this->repo = new ClienteRepository();
    }

    public function registrar($data) {
        return $this->repo->create($data);
    }

    public function login($correo, $contrasena) {
        $cliente = $this->repo->getByCorreo($correo);

        if (!$cliente) return false;
        if (!password_verify($contrasena, $cliente->contrasena)) return false;

        // Si estaba inactivo por eliminación → REACTIVAR
        if ($cliente->estado_cuenta === 'i') {
            $this->repo->reactivar($cliente->id_cliente);
        }

        return Jwt::generar([
            'id_cliente' => $cliente->id_cliente,
            'correo' => $cliente->correo,
            'exp' => time() + (60 * 60 * 24) // 24h
        ]);
    }
    
    public function obtener($id) {
        return $this->repo->getById($id);
    }
    
    public function actualizar($id, $data) {
        $cliente = $this->repo->getById($id);
        
        $dias = (strtotime("now") - strtotime($cliente->fecha_ultima_actualizacion)) / (60*60*24);
        // if ($dias < 30) {
        //     throw new \Exception("Debe esperar 30 días para actualizar datos.");
        // }

        return $this->repo->update($id, $data);
    }

    public function eliminar($id) {
        return $this->repo->marcarInactivo($id);
    }

    public function eliminarDefinitivoSiCorresponde() {
        $clientes = $this->repo->getAll();
        foreach ($clientes as $c) {
            if ($c->estado_cuenta === 'i' && 
                strtotime("now") - strtotime($c->fecha_solicitud_eliminacion) >= 30*24*3600) {
                $this->repo->eliminarDefinitivo($c->id_cliente);
            }
        }
    }

    
}