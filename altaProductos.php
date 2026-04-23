<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Productos</title>
</head>
<body>
    <?php
    include("includes/navBar.php");
    include("includes/conexion.php");
    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $nombre = $_POST['txtNombre'];
        $descripcion = $_POST['txtDescripcion'];
        $precio = $_POST['txtPrecio'];
        $categoria = $_POST['categoriaCombo'];
        $sql = "INSERT INTO producto (nombre, descripcion, precio, idCategoria) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssdi", $nombre, $descripcion, $precio, $categoria);
        if ($stmt->execute()) {
        echo "<script>alert ('Producto $nombre guardado de forma satisfactoria');window.location.assign('altaProductos.php');</script>";
            exit();
        } else {
            echo "Error: " . $stmt->error;
        }
    }
    ?>
  <div class="container text-left">
      <form action="altaProductos.php" method="post">
        <legend>Registrar Productos</legend>
        <div class="mb-3">
          <label for="nombre" class="form-label">Nombre</label>
          <input type="text" name="txtNombre" class="form-control" aria.describedby="nameHelp" placeholder="Regular" required>
        </div>
        <div class="mb-3">
          <label for="descripcion" class="form-label">Descripción</label>
          <input type="text" name="txtDescripcion" class="form-control" aria.describedby="descripcionHelp" placeholder="Carne de res, queso americano, cebolla caramelizada, etc." required>
        </div>
        <div >
                <label for="precio" class="form-label">Precio</label>
        </div>
        <div class="input-group mb-3">
          <span class="input-group-text">$</span>
          <input type="number" name="txtPrecio" class="form-control" aria.describedby="precioHelp" placeholder="95.00" required>
        </div>
        <div class="mb-3">
          <label for="categoria" class="form-label">Categoria</label>
          <select class="form-select form-select-lg mb-3" name="categoriaCombo" aria-label="Default select example">
          <?php 
          include("includes/conexion.php");
          $sql = "SELECT idCategoria, nombreC FROM categoria";
          $result = $conn->query($sql);
          if ($result->num_rows > 0) {
              while($row = $result->fetch_assoc()) {
                  echo '<option value="'.$row['idCategoria'].'">'.$row['nombreC'].'</option>';
              }
          } else {
              echo '<option value="" disabled>No hay categorias disponibles</option>';
          }     
          ?>
          </select>
        </div>
        <button type="submit" class="btn btn-primary">Guardar</button>
    </form>
  </div>  
  <?php
    include("includes/footer.php");
    ?>
</body>
</html>