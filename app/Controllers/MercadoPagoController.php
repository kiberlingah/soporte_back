<?php

namespace App\Controllers;

use MercadoPago\MercadoPagoConfig;
use MercadoPago\Client\Payment\PaymentClient;
use MercadoPago\Client\Common\RequestOptions;
use MercadoPago\Exceptions\MPApiException;
use Ramsey\Uuid\Uuid;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;


class MercadoPagoController
{
    public function __construct()
    {
        MercadoPagoConfig::setAccessToken("TEST-6708081632131472-120619-9c23e40beb29e17acc87b47eec2be3bb-2212574750");
        MercadoPagoConfig::setRuntimeEnviroment(MercadoPagoConfig::LOCAL);
    }

    public function procesarPago()
    {

        // Agrega credenciales
        $data = json_decode(file_get_contents("php://input"), true);

        $uuid = Uuid::uuid4()->toString();
        $client = new PaymentClient();
        $request_options = new RequestOptions();
        $request_options->setCustomHeaders(["X-Idempotency-Key: $uuid"]);

        $data = [
            "token" => $data['token'],
            "issuer_id" => $data['issuer_id'],
            "payment_method_id" => $data['payment_method_id'],
            "transaction_amount" => (float) $data['transaction_amount'],
            "installments" => $data['installments'],
            "payer" => [
                "email" => $data['payer']['email'],
                "identification" => [
                    "type" => $data['payer']['identification']['type'],
                    "number" => $data['payer']['identification']['number']
                ]
            ]
        ];

        $payment = $client->create($data, $request_options);


        $mail = new PHPMailer(true);

        try {
            // Configuración del servidor SMTP
            $mail->isSMTP();
            $mail->Host = 'mail.spyrocode.dev';      // Servidor SMTP (cPanel)
            $mail->SMTPAuth = true;
            $mail->Username = 'confirmacion-pago@spyrocode.dev';   // Correo SMTP
            $mail->Password = 'Pascal00.$$';           // Contraseña SMTP
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // TLS
            $mail->Port = 587;                            // Puerto TLS: 587 (recomendado)

            // Remitente
            $mail->setFrom('confirmacion-pago@spyrocode.dev', 'Soporte Tec');

            // Destinatario
            $mail->addAddress($data['payer']['email']);

            $mail->CharSet = 'UTF-8';
            $mail->Encoding = 'base64';
            // Contenido
            $mail->isHTML(true);
            $mail->Subject = 'Confirmación de pago';
            $mail->Body = file_get_contents(getcwd() . '/../app/Templates/mail.html');
            $mail->AltBody = strip_tags($mail->Body);

            // Enviar
            $mail->send();
            echo json_encode([
                "status" => "success",
                "payment_id" => $payment->id,
                "status_detail" => $payment->status_detail
            ]);
        } catch (Exception $e) {
            echo json_encode([
                "status" => "error",
                "payment_id" => $payment->id,
                "status_detail" => $payment->status_detail
            ]);
        }
    }
}
