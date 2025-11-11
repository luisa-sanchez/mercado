<?php
require_once("../config/database.php");
$db = new Database();
$con = $db->conectar();
session_start();

if (isset($_POST["enviar"])) {
    $password = $_POST["new_contrasefia"];
    $contrasena_Verify = $_POST["confirmar_con"];

    // Validación de campos vacíos
    if (empty($password) || empty($contrasena_Verify)) {
        echo "<script>alert('DATOS VACÍOS');</script>";
    }
    // Validación de formato (solo letras y números)
    else if (!preg_match("/^[a-zA-Z0-9]+$/", $password)) {
        echo "<script>alert('La contraseña solo puede contener letras y números.');</script>";
    }
    else {
        // Encriptar la contraseña
        $encripted = password_hash($password, PASSWORD_BCRYPT, array("cost" => 12));

        // Verificar que coincidan
      if ($password === $contrasena_Verify) {
    $sql = $con->prepare("UPDATE usuarios SET password = :password WHERE id = :usuarios");
    $sql->bindParam(":password", $encripted, PDO::PARAM_STR);
    $sql->bindParam(":usuarios", $_SESSION['usuarios'], PDO::PARAM_STR);
    $sql->execute();

    header("Location: destruir_contraseña.php");
    exit();
} else {
    echo "<script>alert('CONTRASEÑAS DESIGUALES');</script>";
}

    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cambiar contraseña</title>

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
<header>
  <img src="../img/logo.webp" alt="Logo">
</header>

<div class="container">
  <div class="card">
    <h1>Cambia de contraseña</h1>
    <p>Cambia la contraseña pasada por una que te haga recordar</p>
        <form action="" method="POST" enctype="multipart/form-data" class="formulario">
        
        <h1>CAMBIAR CONTRASEÑA</h1>
        <label for="new_contrasefia">Nueva Contraseña:</label>
        <input type="password" class="datos mb-3" id="new_contrasefia" name="new_contrasefia" required>
        <span></span>

        <label for="confirmar_con">Confirmar Contraseña:</label>
        <input type="password" class="datos mb-3" id="confirmar_con" name="confirmar_con" required>
        <span></span>

        <div class="botones mt-3">
        <button type="submit" class="continuar btn w-100 py-2 text-white" name="enviar">Cambiar</button>
        </div>
    </form>
    </div>
</body>
</html>