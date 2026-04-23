<?php
include("includes/conexion.php");
$idFactura = $_POST['idFactura'] ?? $_GET['idFactura'] ?? '';
if ($idFactura) {
    // Usar sentencia preparada para evitar SQL Injection
    $stmt = $conn->prepare("SELECT * FROM facturacion WHERE idFactura = ?");
    $stmt->bind_param("i", $idFactura);
    $stmt->execute();
    $fila = $stmt->get_result()->fetch_assoc();
}
include("includes/navBar2.php");
?>
   <div class="container text-left">
    <form action="editarFacturaM.php" method="post">
        <legend>Editar datos de Facturación</legend>
          <input type="hidden" name="txtIDFactura" value="<?php echo htmlspecialchars($idFactura); ?>">
        <div class="mb-3">
          <label for="email" class="form-label">Email</label>
          <input type="email" name="txtEmail" class="form-control" aria.describedby="emailHelp" placeholder="joseperez1432@gmail.com" value= "<?php echo $fila ['email'];?>" required>
        </div>
            <div class="mb-3">
          <label for="rfc" class="form-label">RFC</label>
          <input type="text" name="txtRfc" class="form-control" aria.describedby="rfcHelp" placeholder="PECJ561108K23" value= "<?php echo $fila ['rfc'];?>" required>
        </div>
        <div class="mb-3">
           <label for="nombre" class="form-label">idPago</label>
          <input type="number" name="txtIDPago" class="form-control" aria.describedby="nameHelp" placeholder="1" value= "<?php echo $fila ['idPago'];?>">
          </div>
        <button type="submit" class="btn btn-primary">Guardar</button>
    </form>
</div>
   <?php
    include("includes/footer.php");
    if($_POST){
          $idFactura=$_POST['txtIDFactura'];
          $email=$_POST['txtEmail'];
          $rfc=$_POST['txtRfc'];
          $idPago=$_POST['txtIDPago'];
      
          $stmt = $conn->prepare("UPDATE facturacion SET email = ?, rfc = ?, idPago = ? WHERE idFactura = ?");
          $stmt->bind_param("ssii", $email, $rfc, $idPago, $idFactura);
      
          if ($stmt->execute()) {
                      echo "<script>alert ('Factura actualizada de forma satisfactoria');window.location.assign('altaFactura.php');</script>";
              exit; // Importante para detener la ejecución después de redirigir
          } else {
              echo "Error al actualizar el registro: " . $conn->error;
          }
          $conn->close();
    }
?>