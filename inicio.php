<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Panel de Empleados - Restaurante Bocanegra</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<!-- Barra superior -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Restaurante Bocanegra</a>
  </div>
</nav>

<!-- Contenido principal -->
<div class="container mt-5">
  <div class="row text-center">
    
    <!-- Bloque 1: Visualizar los productos -->
    <!-- <div class="col-md-4 mb-4">
      <div class="card shadow h-100">
        <div class="card-body">
          <h5 class="card-title">➕ Productos</h5>
          <p class="card-text">Consultar los productos existentes.</p>
          <a href="consultaProductosM.php" class="btn btn-primary">Ir</a>
        </div>
      </div>
    </div> -->

    <!-- Bloque 2: Corte de Caja -->
    <div class="col-md-4 mb-4">
      <div class="card shadow h-100">
        <div class="card-body">
          <h5 class="card-title">Corte de Caja</h5>
          <p class="card-text">Dar el corte de la Caja</p>
          <a href="corteCajaM.php" class="btn btn-primary">Ir</a>
        </div>
      </div>
    </div>

    <!-- Bloque 3: Mesas
    <div class="col-md-4 mb-4">
      <div class="card shadow h-100">
        <div class="card-body">
          <h5 class="card-title">📑Mesas</h5>
          <p class="card-text">Consultar las mesas disponibles y su capacidad</p>
          <a href="altaMesaM.php" class="btn btn-primary">Ir</a>
        </div>
      </div>
    </div> -->



<!-- Bloque 5: Pedidos -->
    <div class="col-md-4 mb-4">
      <div class="card shadow h-100">
        <div class="card-body">
          <h5 class="card-title">📝 Pedidos</h5>
          <p class="card-text">Consultar los pedidos existentes</p>
          <a href="consultaPedidoM.php" class="btn btn-primary">Ir</a>
        </div>
      </div>
    </div>


    <!-- Bloque 6: Pagos -->
    <div class="col-md-4 mb-4">
      <div class="card shadow h-100">
        <div class="card-body">
          <h5 class="card-title">📊 Pagos</h5>
          <p class="card-text">Consultar el pago de los clientes.</p>
          <a href="PagosM.php" class="btn btn-primary">Ir</a>
        </div>
      </div>
    </div>

        <!-- Bloque 4: Cerrar Sesión -->
    <div class="col-md-4 mb-4">
      <div class="card shadow h-100">
        <div class="card-body">
          <h5 class="card-title"><-🚪</h5>
          <p class="card-text"></p>
          <a href="index.php" class="btn btn-primary">Cerrar Sesión</a>
        </div>
      </div>
    </div>
  </div>
</div>



<!-- Footer fijo abajo -->
<footer class="bg-dark text-white text-center py-3 fixed-bottom">
  <p>&copy; 2025 Restaurante Bocanegra - Panel de Empleados</p>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


