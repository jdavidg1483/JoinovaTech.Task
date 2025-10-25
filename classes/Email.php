<?php

namespace Classes;

use Exception;
use PHPMailer\PHPMailer\PHPMailer;

class Email {
  protected $email;
  protected $nombre;
  protected $token;

  public function __construct($email, $nombre, $token)
  {
    $this->email = $email;
    $this->nombre = $nombre;
    $this->token = $token;
  }

    public function enviarConfirmacion() {
    // Crear el objeto de PHPMailer
    $mail = new PHPMailer(true);

    try {
      // Configuración del servidor SMTP de Hostinger
      $mail->isSMTP();
      $mail->Host = $_ENV['EMAIL_HOST']; // 🔹 Servidor SMTP de Hostinger
      $mail->SMTPAuth = true;
      $mail->Username = $_ENV['EMAIL_USER']; // 🔹 Tu correo en Hostinger
      $mail->Password = $_ENV['EMAIL_PASS']; // 🔹 La contraseña de tu correo
      $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // o 'tls'
      $mail->Port =$_ENV['EMAIL_PORT'];

      // Configuración del remitente y destinatario
      $mail->setFrom('contacto@joinovadigital.com', 'JoinovaGroup');
      $mail->addAddress($this->email, $this->nombre);

      // Contenido del correo
      $mail->isHTML(true);
      $mail->Subject = 'Confirma tu cuenta';
      $mail->Body    = "
        <h1>Hola {$this->nombre}</h1>
        <p>Has creado tu cuenta en <b>JoinovaTask</b>, solo debes confirmarla presionando el siguiente enlace:</p>
        <p><a href='" .  $_ENV['APP_URL'] . "/confirmar?token={$this->token}'>Confirmar Cuenta</a></p>
        <p>Si no solicitaste esta cuenta, ignora este mensaje.</p>
      ";
      $mail->AltBody = "Hola {$this->nombre}, 
        Has creado tu cuenta en JoinovarTask, confirma en este enlace: 
        " .  "http://localhost:3000" . "/confirmar?token={$this->token}";

      // Enviar
      $mail->send();
      return true;

    } catch (Exception $e) {
      error_log("❌ Error al enviar correo: {$mail->ErrorInfo}");
      return false;
    }
    
  }

    public function enviarInstrucciones() {
    // Crear el objeto de PHPMailer
    $mail = new PHPMailer(true);

    try {
      // Configuración del servidor SMTP de Hostinger
      $mail->isSMTP();
      $mail->Host = $_ENV['EMAIL_HOST']; // 🔹 Servidor SMTP de Hostinger
      $mail->SMTPAuth = true;
      $mail->Username = $_ENV['EMAIL_USER'];; // 🔹 Tu correo en Hostinger
      $mail->Password = $_ENV['EMAIL_PASS'];; // 🔹 La contraseña de tu correo
      $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // o 'tls'
      $mail->Port =$_ENV['EMAIL_PORT'];

      // Configuración del remitente y destinatario
      $mail->setFrom('contacto@joinovadigital.com', 'JoinovaGroup');
      $mail->addAddress($this->email, $this->nombre);

      // Contenido del correo
      $mail->isHTML(true);
      $mail->Subject = 'Restablece tu Password';
      $mail->Body    = "
        <h1>Hola {$this->nombre}</h1>
        <p>Has Has solicitado restablecer tu password en <b>JoinovaTask</b>, solo debes presionar el siguiente enlace:</p>
        <p><a href='" .  $_ENV['APP_URL'] . "/restablecer?token={$this->token}'>Restablecer Password</a></p>
        <p>Si no solicitaste esta cuenta, ignora este mensaje.</p>
      ";
      $mail->AltBody = "Hola {$this->nombre}, 
        Has Solicitado restablecer tu password en  JoinovarTask, presiona en este enlace: 
        " .  $_ENV['APP_URL'] . "/restablecer?token={$this->token}";

      // Enviar
      $mail->send();
      return true;

    } catch (Exception $e) {
      error_log("❌ Error al enviar correo: {$mail->ErrorInfo}");
      return false;
    }
    
  }
}