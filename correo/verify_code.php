<?php
session_start();

if (isset($_POST['verificar'])) {
    $codigoIngresado = trim($_POST['codigo']);
    $codigoGuardado = $_SESSION['code'] ?? null;

    if ($codigoIngresado == $codigoGuardado) {
        header("Location: changepass.php");
        exit();
    } else {
        echo "<script>alert('Código incorrecto. Intente de nuevo.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verificar código - Mercado-libre</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bulma@0.9.4/css/bulma.min.css" rel="stylesheet">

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
    <h1>verificacion</h1>
    <p>Ingrese el codigo enviado a su codigo</p>

    <form method="POST">
      <input type="text" class="form-control mb-3" name="codigo" placeholder="Ingrese el codigo" required>
        
            <button type="submit" name="verificar" class="btn btn-mk w-100 py-2 text-primary">Verificar</button>
        </form>
        <div class="acciones mt-3">
            <a href="correo.php" class="d-block">Volver</a>
        </div>
    </div>
</body>
</html>

           
