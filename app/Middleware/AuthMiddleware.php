<?php
/*namespace App\Middleware;

use App\Core\Jwt;

class AuthMiddleware {

    public static function verificar() {
        $headers = getallheaders();

        if (!isset($headers['Authorization'])) {
            http_response_code(401);
            echo json_encode(["error" => "Token no enviado"]);
            exit;
        }

        $token = str_replace("Bearer ", "", $headers['Authorization']);

        $payload = Jwt::verificar($token);

        if (!$payload) {
            http_response_code(401);
            echo json_encode(["error" => "Token inválido o expirado"]);
            exit;
        }

        return $payload;
    }
}*/