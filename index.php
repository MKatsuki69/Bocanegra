<?php
// login.php
session_start();

// Conexión a la base de datos
$host = "localhost";
$user = "root"; 
$pass = "";     
$db   = "Bocanegra"; 

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$message = "";

// Procesar formulario
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombreE = $_POST["nombreE"];
    $puesto  = $_POST["puesto"];

    // Consulta preparada
    $stmt = $conn->prepare("SELECT * FROM empleados WHERE nombreE = ? AND puesto = ? LIMIT 1");
    $stmt->bind_param("ss", $nombreE, $puesto);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();

        $_SESSION["nombreE"] = $row["nombreE"];
        $_SESSION["puesto"]  = $row["puesto"];

        // Redirigir solo si es mesero o admin
        if (strtolower($row["puesto"]) === "mesero" || strtolower($row["puesto"]) === "cajero") {
            header("Location: inicio.php");
        } elseif (strtolower($row["puesto"]) === "administrador") {
            header("Location: inicioAdmin.php");
        } else {
            $message = "Este puesto no tiene interfaz asignada.";
        }
        exit();
    } else {
        $message = "Credenciales incorrectas. Verifica tu nombre y puesto.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Login de Empleados</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-5">
      <div class="card shadow-lg">
        
  <div class="card-header bg-black text-white text-center">
    <img src="img/BocaNgLOG.jpg" alt="Logo Bocanegra" style="height: 90px;" class="me-2" href="inicioAdmin.php">
    </div>

        
        <div class="card-body">
          <form method="POST" action="">
            <div class="mb-3">
              <label for="nombreE" class="form-label">Nombre</label>
              <input type="text" class="form-control" id="nombreE" name="nombreE" required>
            </div>
            <div class="mb-3">
              <label for="puesto" class="form-label">Puesto</label>
              <select class="form-select" id="puesto" name="puesto" required>
                <option value="">Selecciona tu puesto</option>
                <option value="mesero">Mesero</option>
                <option value="cajero">Cajero</option>
                <option value="Administrador">Administrador</option>
              </select>
            </div>
            <div class="d-grid">
              <button type="submit" class="btn btn-success btn-lg">Iniciar Sesión</button>
            </div>
          </form>
          <?php if (!empty($message)) { ?>
            <div class="alert alert-danger mt-3" role="alert">
              <?php echo $message; ?>
            </div>
          <?php } ?>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
