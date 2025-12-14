<?php

namespace App\Services;

use App\Repositories\ClienteRepository;
use App\Core\Jwt;

class ClienteService
{

    private $repo;

    public function __construct()
    {
        $this->repo = new ClienteRepository();
    }

    public function registrar($data)
    {
        return $this->repo->create($data);
    }

    public function login($correo, $contrasena)
    {
        $cliente = $this->repo->getByCorreo($correo);

          if (!$cliente) {
        throw new \Exception("Credenciales inválidas");
    }

    if (!password_verify($contrasena, $cliente->contrasena)) {
        throw new \Exception("Credenciales inválidas");
    }

    // 🔥 REACTIVAR AUTOMÁTICAMENTE
    if ($cliente->estado_cuenta === 'i') {
        $this->repo->reactivar($cliente->id_cliente);
    }

        return Jwt::generar([
            'id_cliente' => $cliente->id_cliente,
            'correo' => $cliente->correo,
            //'exp' => time() + (60 * 60 * 24) // 24h
        ]);
    }

    public function obtener($id)
    {
        return $this->repo->getById($id);
    }

    public function listar()
    {
        return $this->repo->getAll();
    }

    public function actualizar($id, $data)
    {

        $cliente = $this->repo->getById($id);

        if (!$cliente) {
            throw new \Exception("Cliente no encontrado");
        }

        // 🔐 Verificar contraseña actual
        if (!password_verify($data['contrasenaActual'], $cliente->contrasena)) {
            throw new \Exception("Contraseña actual incorrecta");
        }

        $dias = (strtotime("now") - strtotime($cliente->fecha_ultima_actualizacion)) / (60 * 60 * 24);
        if ($dias < 30) {
            throw new \Exception("Debe esperar 30 días para actualizar datos.");
        }

        return $this->repo->update($id, $data);
    }



    public function eliminarDefinitivoSiCorresponde()
    {
        $clientes = $this->repo->getAll();
        foreach ($clientes as $c) {
            if (
                 $c->estado_cuenta === 'i' &&
                 strtotime("now") - strtotime($c->fecha_solicitud_eliminacion) >= 30 * 24 * 3600
             ) {
                $this->repo->eliminarDefinitivo($c->id_cliente);
            }
        }
    }

    public function marcarInactivo($id)
{
    $cliente = $this->repo->getById($id);

    if (!$cliente) {
        throw new \Exception("Cliente no encontrado");
    }

    if ($cliente->estado_cuenta === 'i') {
        throw new \Exception("La cuenta ya está inactiva");
    }

    return $this->repo->marcarInactivo($id);
}
public function reactivarCuenta($correo, $contrasena)
{
    $cliente = $this->repo->getByCorreo($correo);

    if (!$cliente) {
        throw new \Exception("Credenciales incorrectas");
    }

    if (!password_verify($contrasena, $cliente->contrasena)) {
        throw new \Exception("Credenciales incorrectas");
    }

    if ($cliente->estado_cuenta !== 'i') {
        throw new \Exception("La cuenta no está inactiva");
    }

    return $this->repo->reactivar($cliente->id_cliente);
}
}
