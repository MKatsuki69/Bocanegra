<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid d-flex align-items-center">
    <img src="img/BocaLog.jpg" alt="Logo Bocanegra" style="height: 40px;" class="me-2" href="inicioAdmin.php">
    <a class="navbar-brand" href="inicioAdmin.php">Bocanegra</a>
    </div>
</nav>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav">
        <li class="drop-down">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Productos
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="altaProductos.php">Registrar Productos</a></li>
            <li><a class="dropdown-item" href="consultaProductos.php">Ver Productos</a></li>
          </ul>
                <li class="nav-item">
          <a class="nav-link" href="consultaPedido.php">Pedidos</a>
        </li>  
        <li class="nav-item">
          <a class="nav-link" href="altaCategoria.php">Categorías</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="altaMesa.php">Mesas</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="altaEmpleados.php">Empleados</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="consultaPagos.php">Pagos</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="corteCaja.php">Corte</a>

      <li class="nav-item">
          <a class="nav-link" href="consultaFactura.php">Facturación</a>
      </ul>
    </div>
  </div>
</nav>
</body>
</html>