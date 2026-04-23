<?php
include("includes/conexion.php");
$idProducto = $_POST['idProducto'] ?? $_GET['idProducto'] ?? '';
include("includes/navBar2.php");
if ($idProducto) {
    // Usar sentencia preparada para evitar SQL Injection
    $stmt = $conn->prepare("SELECT * FROM producto WHERE idProducto = ?");
    $stmt->bind_param("i", $idProducto);
    $stmt->execute();
    $fila = $stmt->get_result()->fetch_assoc();
}
?>

   <div class="container text-left">
    <form action="editarProducto.php" method="post">
        <legend>Editar Información de Productos</legend>
        <input type="hidden" name="idProducto" value="<?php echo $idProducto; ?>">
              <div class="mb-3">
          <label for="nombre" class="form-label">Nombre</label>
          <input type="text" name="txtNombre" class="form-control" aria.describedby="nameHelp" placeholder="Regular" value= "<?php echo $fila ['nombre'];?>" required>
        </div>
        <div class="mb-3">
          <label for="descripcion" class="form-label">Descripción</label>
          <input type="text" name="txtDescripcion" class="form-control" aria.describedby="descripcionHelp" placeholder="Carne de res, queso americano, cebolla caramelizada, etc." value= "<?php echo $fila ['descripcion'];?>" required>
        </div>
        <div >
                <label for="precio" class="form-label">Precio</label>
        </div>
        <div class="input-group mb-3">
          <span class="input-group-text">$</span>
          <input type="number" name="txtPrecio" class="form-control" aria.describedby="precioHelp" placeholder="95.00"  value= "<?php echo $fila ['precio'];?>" required>
        </div>
        <div class="mb-3">
          <label for="categoria" class="form-label">Categoria</label>
          <select class="form-select form-select-lg mb-3" name="categoriaCombo" aria-label="Default select example">
          <?php
            include_once "includes/conexion.php";
            $sql="SELECT * FROM `categoria` WHERE 1;";
            $stmt=$conn-> query($sql);
            while($categoria=$stmt->fetch_assoc()){
                if($categoria['idCategoria'] == $fila['idCategoria']){
                    echo "<option value='".$categoria['idCategoria']."' selected>".$categoria['nombreC']."</option>";
                } else {
                    echo "<option value='".$categoria['idCategoria']."'>".$categoria['nombreC']."</option>";
                }
            }
          ?>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Guardar</button>
    </form>
</div>
   <?php
  include "includes/footer.php";
  if($_POST){
    $idProducto = $_POST['idProducto'];
    $nombre = $_POST['txtNombre'];
    $descripcion = $_POST['txtDescripcion'];
    $precio = $_POST['txtPrecio'];
    $idCategoria = $_POST['categoriaCombo'];

    $stmt = $conn->prepare("UPDATE producto SET nombre = ?, descripcion = ?, precio = ?, idCategoria = ? WHERE idProducto = ?");
    $stmt->bind_param("ssdii", $nombre, $descripcion, $precio, $idCategoria, $idProducto);

    if ($stmt->execute()) {
                echo "<script>alert ('Producto $nombre actualizada de forma satisfactoria');window.location.assign('consultaProductos.php');</script>";
        exit; // Importante para detener la ejecución después de redirigir
    } else {
        echo "Error al actualizar el registro: " . $conn->error;
    }

    $conn->close();
  }
?>