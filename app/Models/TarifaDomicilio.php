<?php
namespace App\Models;

class TarifaDomicilio {
    public int $id_tarifadomicilio;
    public int $id_distrito;
    public string $nombre_distrito;
    public float $precio;
}