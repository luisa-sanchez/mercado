<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/Exception.php';
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';

require_once("../config/database.php");
$db = new Database();
$con = $db->conectar();
session_start();

if (isset($_POST['enviar'])) {
    $elEmail = $_POST['email'];

    if (empty($elEmail)) {
        echo "<script>alert('El campo correo está vacío');</script>";
        die();
    }

    $Cemail = $con->prepare("SELECT email FROM usuarios WHERE email = :email");
    $Cemail->bindParam(":email", $elEmail);

    $Cemail->execute();
    $Cenviar = $Cemail->fetchColumn();

    
    $user = $con->prepare("SELECT * FROM usuarios WHERE email = :email");
    $user->bindParam(":email", $elEmail);
    $user->execute();
    $usuarios = $user->fetch(PDO::FETCH_ASSOC);

    if ($usuarios) {
        // Generar un código aleatorio
        $numero_aleatorio = rand(1000, 9999);

        $_SESSION['usuarios'] = $usuarios['id'];
        $_SESSION['code'] = $numero_aleatorio;

        if ($Cenviar) {
            // Configuración de PHPMailer
            $mail = new PHPMailer(true);

            try {
                // Server settings
                $mail->isSMTP();
                $mail->Host       = 'smtp.gmail.com';
                $mail->SMTPAuth   = true;
                $mail->Username   = 'luluricosanchez54@gmail.com'; // tu correo
                $mail->Password   = 'tgru vhxc kfja hzfo'; // usa contraseña de aplicación
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port       = 587;

                // Recipientes
                $mail->setFrom('luluricosanchez54@gmail.com', 'luisa');
                $mail->addAddress($Cenviar);

                // Contenido
                $mail->isHTML(true);
                $mail->Subject = 'MERCADO LIBRE - Reestablecer contraseña';
                $mail->Body    = "Su código para restablecer la contraseña es el siguiente: <b>" . $_SESSION['code'] . "</b>";
                $mail->AltBody = "Su código para restablecer la contraseña es: " . $_SESSION['code'];

                $mail->send();

                header("Location: verify_code.php");
                exit();
            } catch (Exception $e) {
                echo "El mensaje no pudo ser enviado. Error: {$mail->ErrorInfo}";
            }
        }
    } else {
        echo "<script>alert('Correo no encontrado');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Recuperar contraseña</title>

  <style>
    body {
      margin: 0;
      font-family: "Poppins", sans-serif;
      background: #f5f5f5;
    }

    header {
      background-color: #ffe600;
      padding: 14px 0;
      display: flex;
      align-items: center;
    }

    header img {
      width: 160px;
      margin-left: 45px;
    }

    .container {
      display: flex;
      justify-content: center;
      align-items: center;
      height: calc(100vh - 80px);
    }

    .card {
      background: #fff;
      width: 420px;
      padding: 35px;
      border-radius: 10px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.12);
      text-align: center;
      animation: fadeIn 0.4s ease;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .card h1 {
      font-size: 22px;
      color: #333;
      margin-bottom: 8px;
      font-weight: 600;
    }

    .card p {
      font-size: 14px;
      color: #555;
      margin-bottom: 25px;
    }

    input {
      width: 100%;
      padding: 12px;
      border-radius: 6px;
      border: 1px solid #ccc;
      margin-bottom: 18px;
      font-size: 15px;
    }

    button {
      width: 100%;
      padding: 12px;
      background: #3483fa;
      border: none;
      border-radius: 6px;
      font-size: 15px;
      color: #fff;
      cursor: pointer;
    }

    button:hover {
      background: #2968c8;
    }

    .volver {
      margin-top: 15px;
      display: inline-block;
      font-size: 14px;
      color: #3483fa;
      text-decoration: none;
    }

    .volver:hover {
      text-decoration: underline;
    }

  </style>
</head>

<body>

<header>
  <img src="../img/logo.webp" alt="Logo">
</header>

<div class="container">
  <div class="card">
    <h1>Restablecer contraseña</h1>
    <p>Ingresa el correo asociado a tu cuenta y te enviaremos un código de verificación.</p>

    <form method="POST">
      <input type="email" name="email" placeholder="Tu correo electrónico" required>
      <button type="submit" name="enviar">Enviar código</button>
    </form>

    <a href="../index.html" class="volver">Volver al inicio</a>
  </div>
</div>

</body>
</html>
