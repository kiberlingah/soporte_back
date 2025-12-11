<?php
namespace App\Core;

class Jwt {

    private static string $secret = "CLAVE_SECRETA_SUPER_SEGURA";

    public static function generar(array $payload) {
        $header = base64_encode(json_encode(['alg'=>'HS256','typ'=>'JWT']));
        $payload = base64_encode(json_encode($payload));
        $signature = hash_hmac('sha256', "$header.$payload", self::$secret, true);
        return "$header.$payload.".base64_encode($signature);
    }

    public static function verificar($token) {
        $partes = explode('.', $token);
        if(count($partes) !== 3) return false;

        [$header,$payload,$firma] = $partes;
        $check = base64_encode(hash_hmac('sha256', "$header.$payload", self::$secret, true));

        return hash_equals($check, $firma) ? json_decode(base64_decode($payload), true) : false;
    }
}
